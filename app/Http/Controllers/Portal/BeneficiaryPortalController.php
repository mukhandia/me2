<?php

namespace App\Http\Controllers\Portal;

use App\Enums\ChildStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreBeneficiaryApplicationRequest;
use App\Http\Requests\Portal\UpdateBeneficiaryProfileRequest;
use App\Http\Requests\Portal\UploadBeneficiaryDocumentRequest;
use App\Models\Document;
use App\Services\Intake\IntakeWorkflow;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BeneficiaryPortalController extends Controller
{
    public function home(): View
    {
        $user = $this->authenticatedUser();
        $child = $user->beneficiaryChild;
        $child?->load([
            'educationSupports',
            'termlyEvaluations',
            'documents',
            'activeSponsorship.sponsor',
            'openSponsorships',
        ]);

        return view('pages.portal.beneficiary', [
            'user' => $user,
            'child' => $child,
            'sponsorship' => $child?->activeSponsorship ?? $child?->openSponsorships->first(),
            'notifications' => $user->notifications()->limit(5)->get(),
            'unreadCount' => $user->unreadNotifications()->count(),
            'groups' => self::navGroups('home'),
        ]);
    }

    public function applications(): View
    {
        $user = $this->authenticatedUser();
        $child = $user->beneficiaryChild;
        $status = $child ? ChildStatus::from($child->status)->normalize() : null;
        $canApply = $child === null
            || ! in_array($status, [ChildStatus::Approved, ChildStatus::Matched], true);

        return view('pages.portal.beneficiary-applications', [
            'user' => $user,
            'child' => $child,
            'canApply' => $canApply,
            'groups' => self::navGroups('applications'),
        ]);
    }

    public function storeApplication(
        StoreBeneficiaryApplicationRequest $request,
        IntakeWorkflow $workflow,
        RecordsAuditLog $auditLog,
    ): RedirectResponse {
        $user = $this->authenticatedUser();
        $validated = $request->safe()->except(['document']);

        $child = $workflow->applyFromBeneficiary($user, $validated);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $path = $file->store('beneficiaries/'.$child->id, 'private');

            $document = Document::query()->create([
                'uploaded_by' => $user->id,
                'documentable_type' => $child::class,
                'documentable_id' => $child->id,
                'disk' => 'private',
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'size' => $file->getSize() ?: 0,
                'category' => 'intake_application',
                'visibility' => 'private',
                'description' => 'Attached to beneficiary intake application',
            ]);

            $auditLog->record($user, "Uploaded application document {$document->uuid}");
        }

        return redirect()
            ->route('portal.beneficiary.applications')
            ->with('status', 'Application submitted for staff review. It will not be approved until a case worker reviews it.');
    }

    public function notifications(): View
    {
        $user = $this->authenticatedUser();

        return view('pages.portal.beneficiary-notifications', [
            'user' => $user,
            'notifications' => $user->notifications()->paginate(20),
            'groups' => self::navGroups('notifications'),
        ]);
    }

    public function markNotificationRead(string $id): RedirectResponse
    {
        $notification = $this->authenticatedUser()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back();
    }

    public function updateProfile(UpdateBeneficiaryProfileRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $child = $user->beneficiaryChild;
        abort_unless($child, 404);
        $this->authorize('update', $child);

        $child->update($request->validated());
        $auditLog->record($user, "Updated beneficiary profile #{$child->id}");

        return back()->with('status', 'Profile updated.');
    }

    public function uploadDocument(UploadBeneficiaryDocumentRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $child = $user->beneficiaryChild;
        abort_unless($child, 404);
        $this->authorize('update', $child);

        $file = $request->file('document');
        $path = $file->store('beneficiaries/'.$child->id, 'private');

        $document = Document::query()->create([
            'uploaded_by' => $user->id,
            'documentable_type' => $child::class,
            'documentable_id' => $child->id,
            'disk' => 'private',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize() ?: 0,
            'category' => $request->string('category')->toString() ?: 'supporting',
            'visibility' => 'private',
            'description' => $request->input('description'),
        ]);

        $auditLog->record($user, "Uploaded document {$document->uuid}");

        return back()->with('status', 'Supporting document uploaded.');
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function navGroups(string $active): array
    {
        return [[
            'label' => 'Beneficiary',
            'items' => [
                ['label' => 'Home', 'icon' => 'layout-dashboard', 'href' => route('portal.beneficiary'), 'active' => $active === 'home'],
                ['label' => 'Applications', 'icon' => 'clipboard-list', 'href' => route('portal.beneficiary.applications'), 'active' => $active === 'applications'],
                ['label' => 'Notifications', 'icon' => 'bell', 'href' => route('portal.beneficiary.notifications'), 'active' => $active === 'notifications'],
            ],
        ]];
    }
}
