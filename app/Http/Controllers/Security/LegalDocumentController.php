<?php

namespace App\Http\Controllers\Security;

use App\Comic\Access\ComicPermission;
use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LegalDocumentController extends Controller
{
    public function show(string $slug): View
    {
        $document = $this->document($slug);

        return view('pages.legal.show', [
            'document' => $document,
            'body' => Str::markdown($document->body),
        ]);
    }

    public function edit(string $slug): View
    {
        $this->ensureEditor($this->authenticatedUser());

        return view('pages.legal.edit', [
            'document' => $this->document($slug),
        ]);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $editor = $this->authenticatedUser();
        $this->ensureEditor($editor);
        $document = $this->document($slug);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'version' => ['required', 'string', 'max:40'],
            'body' => ['required', 'string', 'max:60000'],
            'pending_legal_review' => ['nullable', 'boolean'],
        ]);

        $document->fill([
            'title' => $data['title'],
            'version' => $data['version'],
            'body' => $data['body'],
            'pending_legal_review' => $request->boolean('pending_legal_review'),
            'updated_by' => $editor->id,
        ])->save();

        return redirect()
            ->route('legal.show', $document->slug)
            ->with('status', __('security.legal_saved'));
    }

    private function document(string $slug): LegalDocument
    {
        abort_unless(in_array($slug, [LegalDocument::PRIVACY, LegalDocument::RETENTION], true), 404);

        return LegalDocument::findBySlug($slug) ?? abort(404);
    }

    private function ensureEditor(User $user): void
    {
        abort_unless(
            $user->isAdmin()
                || $user->can(ComicPermission::PLATFORM_MANAGE)
                || $user->can(ComicPermission::USERS_MANAGE),
            404,
        );
    }
}
