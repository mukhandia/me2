<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreChildPhotoRequest;
use App\Http\Requests\Portal\StoreChildUpdateRequest;
use App\Models\Child;
use App\Services\Sponsorship\ChildProgressService;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;

class ChildProgressController extends Controller
{
    public function storePhoto(
        StoreChildPhotoRequest $request,
        ChildProgressService $progress,
        RecordsAuditLog $auditLog,
    ): RedirectResponse {
        $child = Child::query()->findOrFail($request->integer('child_id'));

        $photo = $progress->storePhoto(
            $child,
            $request->file('photo'),
            $this->authenticatedUser(),
            $request->input('caption'),
            $request->input('taken_on'),
            $request->boolean('visible_to_sponsors', true),
        );

        $auditLog->record($this->user(), "Uploaded progress photo {$photo->uuid} for child #{$child->id}");

        return back()->with('status', 'Progress photo uploaded.');
    }

    public function storeUpdate(
        StoreChildUpdateRequest $request,
        ChildProgressService $progress,
        RecordsAuditLog $auditLog,
    ): RedirectResponse {
        $child = Child::query()->findOrFail($request->integer('child_id'));

        $update = $progress->publishUpdate(
            $child,
            $this->authenticatedUser(),
            [
                ...$request->safe()->only(['title', 'body', 'published_at', 'child_photo_id']),
                'notify_sponsors' => $request->boolean('notify_sponsors'),
            ],
        );

        $auditLog->record($this->user(), "Published child update #{$update->id} for child #{$child->id}");

        return back()->with('status', 'Progress update published.');
    }
}
