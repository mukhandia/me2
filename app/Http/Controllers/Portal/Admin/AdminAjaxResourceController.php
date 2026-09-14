<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\Admin\AdminAjaxResourceRequest;
use App\Models\Child;
use App\Services\Intake\IntakeWorkflow;
use App\Support\Admin\AdminTableDefinition;
use App\Support\Admin\AdminTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AdminAjaxResourceController extends Controller
{
    public function page(string $resource): View
    {
        $table = $this->resolveTable($resource);

        return view('pages.portal.admin-ajax-table', [
            'table' => $table,
            'tableConfig' => $table->toClientConfig(),
            'groups' => AdminTables::navGroups($table->key),
            'user' => $this->authenticatedUser(),
        ]);
    }

    public function index(Request $request, string $resource): JsonResponse
    {
        $table = $this->resolveTable($resource);
        $perPage = min(100, max(5, (int) $request->integer('per_page', $table->perPage)));
        $sort = (string) $request->string('sort', $table->defaultSort);
        $direction = strtolower((string) $request->string('direction', $table->defaultDirection)) === 'desc' ? 'desc' : 'asc';

        if (! in_array($sort, $table->sortable, true)) {
            $sort = $table->defaultSort;
        }

        /** @var Builder $query */
        $query = $table->model::query();

        if ($table->with !== []) {
            $query->with($table->with);
        }

        if ($table->query) {
            ($table->query)($query);
        }

        $search = trim((string) $request->string('search'));
        if ($search !== '' && $table->searchable !== []) {
            $query->where(function (Builder $builder) use ($table, $search): void {
                foreach ($table->searchable as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $paginator = $query->orderBy($sort, $direction)->paginate($perPage)->withQueryString();

        $data = $paginator->getCollection()->map(function (Model $model) use ($table): array {
            return $this->mapRow($table, $model);
        })->values();

        return response()->json([
            'data' => $data,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'sort' => $sort,
                'direction' => $direction,
                'search' => $search,
            ],
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url(max($paginator->lastPage(), 1)),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
        ]);
    }

    public function show(string $resource, string|int $id): JsonResponse
    {
        $table = $this->resolveTable($resource);
        $model = $this->findModel($table, $id);

        return response()->json([
            'data' => $this->mapRow($table, $model),
        ]);
    }

    public function store(AdminAjaxResourceRequest $request, string $resource): JsonResponse
    {
        $table = $this->resolveTable($resource);
        abort_if($table->readOnly || ! $table->canCreate, 405, 'Create is not allowed for this resource.');

        $payload = $this->preparePayload($table, $request->validated(), 'store');

        if ($table->key === 'children') {
            unset($payload['status'], $payload['scouted_at']);
            /** @var Child $model */
            $model = app(IntakeWorkflow::class)->scout($payload, $this->authenticatedUser());
        } else {
            /** @var Model $model */
            $model = $table->model::query()->create($payload);
        }

        if ($table->with !== []) {
            $model->load($table->with);
        }

        return response()->json([
            'message' => "{$table->singularLabel()} created.",
            'data' => $this->mapRow($table, $model),
        ], 201);
    }

    public function update(AdminAjaxResourceRequest $request, string $resource, string|int $id): JsonResponse
    {
        $table = $this->resolveTable($resource);
        abort_if($table->readOnly || ! $table->canUpdate, 405, 'Update is not allowed for this resource.');

        $model = $this->findModel($table, $id);

        if ($table->key === 'users' && (int) $model->getKey() === (int) $this->authenticatedUser()->id) {
            $role = $request->validated('role');
            if ($role !== null && $role !== 'admin' && $role !== $this->authenticatedUser()->role?->value) {
                return response()->json([
                    'message' => 'You cannot remove your own admin role.',
                ], 422);
            }
        }

        $payload = $this->preparePayload($table, $request->validated(), 'update');
        $model->update($payload);
        $model->refresh();

        if ($table->with !== []) {
            $model->load($table->with);
        }

        return response()->json([
            'message' => "{$table->singularLabel()} updated.",
            'data' => $this->mapRow($table, $model),
        ]);
    }

    public function destroy(string $resource, string|int $id): JsonResponse
    {
        $table = $this->resolveTable($resource);
        abort_if($table->readOnly || ! $table->canDelete, 405, 'Delete is not allowed for this resource.');

        $model = $this->findModel($table, $id);

        if ($table->key === 'users' && (int) $model->getKey() === (int) $this->authenticatedUser()->id) {
            return response()->json([
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        $model->delete();

        return response()->json([
            'message' => "{$table->singularLabel()} deleted.",
        ]);
    }

    private function resolveTable(string $resource): AdminTableDefinition
    {
        if (! AdminTables::has($resource)) {
            throw new NotFoundHttpException;
        }

        return AdminTables::get($resource);
    }

    private function findModel(AdminTableDefinition $table, string|int $id): Model
    {
        /** @var Builder $query */
        $query = $table->model::query();

        if ($table->with !== []) {
            $query->with($table->with);
        }

        if ($table->key === 'documents') {
            return $query->where(function (Builder $builder) use ($id): void {
                $builder->where('id', $id)->orWhere('uuid', $id);
            })->firstOrFail();
        }

        return $query->findOrFail($id);
    }

    /**
     * @return array<string, mixed>
     */
    private function mapRow(AdminTableDefinition $table, Model $model): array
    {
        if ($table->map) {
            return ($table->map)($model);
        }

        $row = $model->toArray();

        foreach ($table->hidden as $hidden) {
            unset($row[$hidden]);
        }

        return $row;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function preparePayload(AdminTableDefinition $table, array $payload, string $action): array
    {
        if ($table->prepare) {
            return ($table->prepare)($payload, $action);
        }

        return $payload;
    }
}
