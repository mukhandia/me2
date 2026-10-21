<?php

namespace App\Resources\Http\Controllers;

use App\Enums\UserRole;
use App\Geography\Models\Hub;
use App\Geography\Support\StructureNav;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Resources\Access\LibraryAccess;
use App\Resources\Http\Requests\StoreLibraryCategoryRequest;
use App\Resources\Http\Requests\StoreLibraryGrantRequest;
use App\Resources\Http\Requests\StoreLibraryResourceRequest;
use App\Resources\Http\Requests\UpdateLibraryResourceRequest;
use App\Resources\Models\LibraryCategory;
use App\Resources\Models\LibraryResource;
use App\Resources\Models\LibraryTag;
use App\Resources\Support\Slugs;
use App\Security\SecureDownload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LibraryController extends Controller
{
    public function index(Request $request, LibraryAccess $access): View
    {
        $user = $this->authenticatedUser();
        $term = $request->string('q')->trim()->toString();
        $categoryId = $request->integer('category') ?: null;
        $type = $request->string('type')->toString() ?: null;
        $tag = $request->string('tag')->trim()->toString() ?: null;

        $resources = LibraryResource::query()
            ->with(['category', 'tags'])
            ->visibleTo($user)
            ->matching($term !== '' ? $term : null, $categoryId, $type, $tag)
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('resources.index', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'resources'),
            'resources' => $resources,
            'categories' => LibraryCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'types' => config('resources.types'),
            'canManage' => $access->manage($user),
            'filters' => [
                'q' => $term,
                'category' => $categoryId,
                'type' => $type,
                'tag' => $tag,
            ],
        ]);
    }

    public function show(LibraryResource $resource, LibraryAccess $access): View
    {
        $user = $this->authenticatedUser();

        if (! $access->view($user, $resource)) {
            abort(404);
        }

        $resource->load(['category', 'tags', 'accessGrants.hub', 'accessGrants.church', 'hubs']);

        return view('resources.show', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'resources'),
            'resource' => $resource,
            'canManage' => $access->manage($user),
            'categories' => $access->manage($user)
                ? LibraryCategory::query()->orderBy('name')->get()
                : collect(),
            'types' => config('resources.types'),
            'hubs' => $access->manage($user) ? Hub::query()->orderBy('name')->get() : collect(),
            'churches' => $access->manage($user) ? Church::query()->orderBy('name')->get() : collect(),
            'roles' => UserRole::ordered(),
        ]);
    }

    public function download(LibraryResource $resource, LibraryAccess $access, SecureDownload $downloads): StreamedResponse|RedirectResponse
    {
        $user = $this->authenticatedUser();

        if (! $access->view($user, $resource)) {
            abort(404);
        }

        if ($resource->type === 'external_link' && $resource->external_url) {
            return redirect()->away($resource->external_url);
        }

        if (! $resource->file_path || ! Storage::disk('local')->exists($resource->file_path)) {
            abort(404);
        }

        $downloads->assertSafePath($resource->file_path);

        return Storage::disk('local')->download(
            $resource->file_path,
            $resource->slug,
            $downloads->headers(),
        );
    }

    public function store(StoreLibraryResourceRequest $request): RedirectResponse
    {
        $title = $request->string('title')->toString();
        $path = $request->file('file')?->store('library', 'local');

        $resource = LibraryResource::query()->create([
            'library_category_id' => $request->integer('library_category_id'),
            'created_by' => $request->user()?->id,
            'title' => $title,
            'slug' => Slugs::unique(LibraryResource::class, $title),
            'summary' => $request->input('summary'),
            'body' => $request->input('body'),
            'type' => $request->string('type')->toString(),
            'file_path' => $path,
            'external_url' => $request->input('external_url'),
            'is_published' => $request->boolean('is_published'),
            'access_mode' => $request->string('access_mode')->toString(),
        ]);

        $this->syncTags($resource, $request->input('tags'));

        return redirect()->route('resources.show', $resource)->with('status', 'Resource saved.');
    }

    public function update(UpdateLibraryResourceRequest $request, LibraryResource $resource): RedirectResponse
    {
        $path = $resource->file_path;

        if ($request->hasFile('file')) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            $path = $request->file('file')->store('library', 'local');
        }

        $resource->update([
            'library_category_id' => $request->integer('library_category_id'),
            'title' => $request->string('title')->toString(),
            'summary' => $request->input('summary'),
            'body' => $request->input('body'),
            'type' => $request->string('type')->toString(),
            'file_path' => $path,
            'external_url' => $request->input('external_url'),
            'is_published' => $request->boolean('is_published'),
            'access_mode' => $request->string('access_mode')->toString(),
        ]);

        $this->syncTags($resource, $request->input('tags'));

        return back()->with('status', 'Resource updated.');
    }

    public function storeCategory(StoreLibraryCategoryRequest $request): RedirectResponse
    {
        LibraryCategory::query()->create([
            'name' => $request->string('name')->toString(),
            'slug' => Slugs::unique(LibraryCategory::class, $request->string('name')->toString()),
            'description' => $request->input('description'),
            'is_active' => true,
        ]);

        return back()->with('status', 'Category saved.');
    }

    public function storeGrant(StoreLibraryGrantRequest $request, LibraryResource $resource): RedirectResponse
    {
        $resource->accessGrants()->create([
            'grant_type' => $request->string('grant_type')->toString(),
            'role' => $request->input('role'),
            'hub_id' => $request->input('hub_id'),
            'church_id' => $request->input('church_id'),
        ]);

        if ($resource->access_mode !== 'restricted') {
            $resource->update(['access_mode' => 'restricted']);
        }

        return back()->with('status', 'Access grant saved.');
    }

    public function destroyGrant(LibraryResource $resource, int $grant, LibraryAccess $access): RedirectResponse
    {
        if (! $access->manage($this->authenticatedUser())) {
            abort(404);
        }

        $resource->accessGrants()->whereKey($grant)->delete();

        return back()->with('status', 'Access grant removed.');
    }

    public function storeHubLink(Request $request, Hub $hub, LibraryAccess $access): RedirectResponse
    {
        if (! $access->manage($this->authenticatedUser())) {
            abort(404);
        }

        $data = $request->validate([
            'library_resource_id' => ['required', 'integer', 'exists:library_resources,id'],
        ]);

        $hub->libraryResources()->syncWithoutDetaching([$data['library_resource_id']]);

        return back()->with('status', 'Resource linked to the hub.');
    }

    private function syncTags(LibraryResource $resource, mixed $tags): void
    {
        $names = collect(preg_split('/,/', (string) $tags) ?: [])
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        $ids = $names->map(function (string $name) {
            $tag = LibraryTag::query()->where('name', $name)->first();

            if ($tag) {
                return $tag->id;
            }

            return LibraryTag::query()->create([
                'name' => $name,
                'slug' => Slugs::unique(LibraryTag::class, $name),
            ])->id;
        });

        $resource->tags()->sync($ids->all());
    }
}
