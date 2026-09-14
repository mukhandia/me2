<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\UpdateBeneficiaryProfileRequest;
use App\Http\Requests\Portal\UploadBeneficiaryDocumentRequest;
use App\Models\Document;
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
            'groups' => self::navGroups('home'),
        ]);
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
            ],
        ]];
    }
}
