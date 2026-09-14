<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Http\Controllers\Controller;
use App\Support\Admin\AdminRelationOptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class AdminOptionsController extends Controller
{
    public function __construct(private readonly AdminRelationOptions $options) {}

    public function users(Request $request): JsonResponse
    {
        $unassigned = $request->query('unassigned');
        $unassigned = is_string($unassigned) && $unassigned !== '' ? $unassigned : null;
        $include = $request->integer('include') ?: null;
        $search = trim((string) $request->string('q'));

        try {
            $roles = AdminRelationOptions::parseRoles($request->query('role'));

            $data = $this->options->users(
                search: $search !== '' ? $search : null,
                roles: $roles !== [] ? $roles : null,
                unassigned: $unassigned,
                includeId: $include,
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'data' => $data,
            'meta' => [
                'empty_message' => $this->emptyMessage($roles, $unassigned),
            ],
        ]);
    }

    public function children(Request $request): JsonResponse
    {
        $search = trim((string) $request->string('q'));
        $include = $request->integer('include') ?: null;

        return response()->json([
            'data' => $this->options->children(
                search: $search !== '' ? $search : null,
                includeId: $include,
            ),
            'meta' => [
                'empty_message' => 'No children found. Add a child profile first.',
            ],
        ]);
    }

    /**
     * @param  list<string>  $roles
     */
    private function emptyMessage(array $roles, ?string $unassigned): string
    {
        if ($roles === []) {
            return 'No users found.';
        }

        if (count($roles) === 1 && $roles[0] === 'donor' && $unassigned) {
            return 'No available donors';
        }

        $labels = collect($roles)
            ->map(fn (string $role) => str_replace('_', ' ', $role))
            ->implode(' / ');

        if ($unassigned) {
            return "No available {$labels} users. Create a matching user first, or unlink an existing profile.";
        }

        return "No {$labels} users found. Create a user with that role first.";
    }
}
