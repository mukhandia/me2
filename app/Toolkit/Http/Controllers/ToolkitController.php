<?php

namespace App\Toolkit\Http\Controllers;

use App\Comic\Access\ComicPermission;
use App\Geography\Support\StructureNav;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Security\SecureDownload;
use App\Toolkit\Models\ToolkitItem;
use App\Toolkit\Models\ToolkitSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ToolkitController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('toolkit.index', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'toolkit'),
            'items' => ToolkitItem::query()->where('is_active', true)->orderBy('name')->get(),
            'canManage' => $this->canManage($user),
        ]);
    }

    public function show(ToolkitItem $item): View
    {
        $user = $this->authenticatedUser();
        $church = $user->churchProfile;
        $submission = $church
            ? $item->submissions()->where('church_id', $church->id)->first()
            : null;

        return view('toolkit.show', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'toolkit'),
            'item' => $item,
            'submission' => $submission,
            'canManage' => $this->canManage($user),
            'canSubmit' => $this->canSubmit($user),
        ]);
    }

    public function update(Request $request, ToolkitItem $item): RedirectResponse
    {
        if (! $this->canManage($this->authenticatedUser())) {
            abort(404);
        }

        $data = $request->validate([
            'delivery' => ['required', Rule::in(['download', 'interactive'])],
            'description' => ['nullable', 'string'],
        ]);

        $item->update($data);

        return back()->with('status', 'Toolkit item updated.');
    }

    public function download(ToolkitItem $item, SecureDownload $downloads): StreamedResponse
    {
        $user = $this->authenticatedUser();

        if (! $this->canDownload($user, $item) || ! $item->file_path || ! Storage::disk('local')->exists($item->file_path)) {
            abort(404);
        }

        $downloads->assertSafePath($item->file_path);

        return Storage::disk('local')->download(
            $item->file_path,
            $item->slug.'.txt',
            $downloads->headers(['Content-Type' => 'text/plain']),
        );
    }

    public function storeSubmission(Request $request, ToolkitItem $item): RedirectResponse
    {
        $user = $this->authenticatedUser();

        if (! $this->canSubmit($user) || ! $item->isInteractive()) {
            abort(404);
        }

        $church = $user->churchProfile;

        if ($church === null) {
            abort(404);
        }

        $rules = [];

        foreach ($item->schema['fields'] ?? [] as $field) {
            $key = 'answers.'.$field['key'];

            if (($field['type'] ?? '') === 'checklist') {
                $rules[$key] = ['nullable', 'array'];
                $rules[$key.'.*'] = [Rule::in(array_column($field['options'] ?? [], 'key'))];
            } else {
                $rules[$key] = ['nullable', 'string', 'max:5000'];
            }
        }

        $data = $request->validate($rules);

        ToolkitSubmission::query()->updateOrCreate(
            ['toolkit_item_id' => $item->id, 'church_id' => $church->id],
            [
                'user_id' => $user->id,
                'answers' => $data['answers'] ?? [],
                'status' => 'submitted',
            ],
        );

        return back()->with('status', 'Toolkit response saved.');
    }

    private function canManage(User $user): bool
    {
        return $user->can(ComicPermission::TOOLKIT_MANAGE);
    }

    private function canSubmit(User $user): bool
    {
        return $user->isChurch() || $user->can(ComicPermission::TOOLKIT_VIEW);
    }

    private function canDownload(User $user, ToolkitItem $item): bool
    {
        if (! $item->is_active || $item->isInteractive()) {
            return false;
        }

        return $user->isAdmin()
            || $user->isChurch()
            || $user->can(ComicPermission::TOOLKIT_VIEW)
            || $user->can(ComicPermission::TOOLKIT_MANAGE)
            || $user->can(ComicPermission::RESOURCES_VIEW);
    }
}
