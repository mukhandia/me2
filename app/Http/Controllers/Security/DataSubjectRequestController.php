<?php

namespace App\Http\Controllers\Security;

use App\Comic\Access\ComicPermission;
use App\Http\Controllers\Controller;
use App\Models\DataSubjectRequest;
use App\Models\User;
use App\Security\DataSubjectEraser;
use App\Security\DataSubjectExporter;
use App\Security\SecureDownload;
use App\Security\SensitiveAudit;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataSubjectRequestController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('pages.security.privacy', [
            'requests' => $user->dataSubjectRequests()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $data = $request->validate([
            'type' => ['required', Rule::in([DataSubjectRequest::TYPE_EXPORT, DataSubjectRequest::TYPE_DELETION])],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $open = $user->dataSubjectRequests()
            ->where('type', $data['type'])
            ->where('status', DataSubjectRequest::STATUS_PENDING)
            ->exists();

        if ($open) {
            return back()->withErrors([
                'type' => __('security.request_already_open'),
            ]);
        }

        $user->dataSubjectRequests()->create([
            'type' => $data['type'],
            'status' => DataSubjectRequest::STATUS_PENDING,
            'note' => $data['note'] ?? null,
        ]);

        return back()->with('status', __('security.request_received'));
    }

    public function download(DataSubjectRequest $dataSubjectRequest, SecureDownload $downloads): StreamedResponse
    {
        $user = $this->authenticatedUser();
        abort_unless($this->canReadExport($user, $dataSubjectRequest), 404);
        abort_unless($dataSubjectRequest->export_path, 404);

        $downloads->assertSafePath($dataSubjectRequest->export_path);
        $diskName = $dataSubjectRequest->export_disk ?: 'private';
        $disk = Storage::disk($diskName);
        abort_unless($disk instanceof FilesystemAdapter && $disk->exists($dataSubjectRequest->export_path), 404);

        return $disk->download(
            $dataSubjectRequest->export_path,
            'me2-data-export-'.$dataSubjectRequest->id.'.json',
            $downloads->headers(['Content-Type' => 'application/json']),
        );
    }

    public function adminIndex(): View
    {
        $this->ensureProcessor($this->authenticatedUser());

        return view('pages.security.requests', [
            'requests' => DataSubjectRequest::query()->with('user')->latest()->paginate(20),
        ]);
    }

    public function completeExport(
        DataSubjectRequest $dataSubjectRequest,
        DataSubjectExporter $exporter,
        SensitiveAudit $audit,
    ): RedirectResponse {
        $admin = $this->authenticatedUser();
        $this->ensureProcessor($admin);
        abort_unless($dataSubjectRequest->isPending() && $dataSubjectRequest->isExport(), 404);

        $path = $exporter->store($dataSubjectRequest);
        $dataSubjectRequest->forceFill([
            'status' => DataSubjectRequest::STATUS_COMPLETED,
            'processed_by' => $admin->id,
            'processed_at' => now(),
            'export_disk' => 'private',
            'export_path' => $path,
        ])->save();

        $audit->record($admin, 'comic.data.exported', 'Completed data export request #'.$dataSubjectRequest->id, $dataSubjectRequest, [
            'subject_user_id' => $dataSubjectRequest->user_id,
        ]);

        return back()->with('status', __('security.export_ready'));
    }

    public function completeDeletion(
        DataSubjectRequest $dataSubjectRequest,
        DataSubjectEraser $eraser,
        SensitiveAudit $audit,
    ): RedirectResponse {
        $admin = $this->authenticatedUser();
        $this->ensureProcessor($admin);
        abort_unless($dataSubjectRequest->isPending() && $dataSubjectRequest->type === DataSubjectRequest::TYPE_DELETION, 404);

        $subject = $dataSubjectRequest->user;
        abort_unless($subject instanceof User, 404);

        $eraser->erase($subject);
        $dataSubjectRequest->forceFill([
            'status' => DataSubjectRequest::STATUS_COMPLETED,
            'processed_by' => $admin->id,
            'processed_at' => now(),
        ])->save();

        $audit->record($admin, 'comic.data.deleted', 'Completed data deletion request #'.$dataSubjectRequest->id, $dataSubjectRequest, [
            'subject_user_id' => $subject->id,
        ]);

        return back()->with('status', __('security.deletion_completed'));
    }

    public function reject(Request $request, DataSubjectRequest $dataSubjectRequest, SensitiveAudit $audit): RedirectResponse
    {
        $admin = $this->authenticatedUser();
        $this->ensureProcessor($admin);
        abort_unless($dataSubjectRequest->isPending(), 404);

        $data = $request->validate([
            'admin_note' => ['required', 'string', 'max:2000'],
        ]);

        $dataSubjectRequest->forceFill([
            'status' => DataSubjectRequest::STATUS_REJECTED,
            'admin_note' => $data['admin_note'],
            'processed_by' => $admin->id,
            'processed_at' => now(),
        ])->save();

        $audit->record($admin, 'comic.data.rejected', 'Rejected data subject request #'.$dataSubjectRequest->id, $dataSubjectRequest);

        return back()->with('status', __('security.request_rejected'));
    }

    private function canReadExport(User $user, DataSubjectRequest $request): bool
    {
        if (! $request->isExport() || $request->status !== DataSubjectRequest::STATUS_COMPLETED) {
            return false;
        }

        return $request->user_id === $user->id || $this->isProcessor($user);
    }

    private function ensureProcessor(User $user): void
    {
        abort_unless($this->isProcessor($user), 404);
    }

    private function isProcessor(User $user): bool
    {
        return $user->isAdmin()
            || $user->can(ComicPermission::USERS_MANAGE)
            || $user->can(ComicPermission::PLATFORM_MANAGE);
    }
}
