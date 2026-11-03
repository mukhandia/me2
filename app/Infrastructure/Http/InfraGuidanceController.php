<?php

namespace App\Infrastructure\Http;

use App\Comic\ComicProgrammeAccess;
use App\Http\Controllers\Controller;
use App\Infrastructure\InfraGuidance;
use App\Infrastructure\InfraGuidePartner;
use App\Mentorship\Models\ExpertProfile;
use App\Models\ComicInfraArea;
use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnershipStatus;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InfraGuidanceController extends Controller
{
    public function __construct(private ComicProgrammeAccess $access) {}

    public function index(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.infrastructure-guidance', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
            'areas' => ComicInfraArea::query()->with('guidance.partners.partnership', 'guidance.partners.expert.user')->orderBy('sort_order')->orderBy('id')->get(),
            'partnerships' => PartnershipApplication::query()->where('status', PartnershipStatus::Approved)->orderBy('organization_name')->get(),
            'experts' => ExpertProfile::query()->approvedSupport()->with('user:id,name')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, InfraGuidance $guidance): RedirectResponse
    {
        $this->ensureCatalogue();

        $data = $request->validate([
            'purpose' => ['required', 'string', 'max:2000'],
            'checklist' => ['required', 'string', 'max:5000'],
            'use_cases' => ['required', 'string', 'max:5000'],
            'equipment' => ['required', 'string', 'max:5000'],
            'skills' => ['required', 'string', 'max:5000'],
            'pathway' => ['required', 'string', 'max:5000'],
            'match_slugs' => ['nullable', 'string', 'max:1000'],
        ]);

        $guidance->update([
            'purpose' => trim($data['purpose']),
            'checklist' => $this->lines($data['checklist'], 'checklist'),
            'use_cases' => $this->lines($data['use_cases'], 'use_cases'),
            'equipment' => $this->lines($data['equipment'], 'equipment'),
            'skills' => $this->lines($data['skills'], 'skills'),
            'pathway' => $this->lines($data['pathway'], 'pathway'),
            'match_slugs' => $this->slugs($data['match_slugs'] ?? ''),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', __('Guidance saved.'));
    }

    public function storePartner(Request $request, InfraGuidance $guidance): RedirectResponse
    {
        $this->ensureCatalogue();

        $data = $request->validate([
            'partnership_application_id' => ['nullable', 'integer', 'exists:partnership_applications,id'],
            'expert_profile_id' => ['nullable', 'integer', 'exists:expert_profiles,id'],
        ]);

        $partnershipId = $data['partnership_application_id'] ?? null;
        $expertId = $data['expert_profile_id'] ?? null;

        if (($partnershipId === null) === ($expertId === null)) {
            throw ValidationException::withMessages([
                'partnership_application_id' => __('Choose an approved partnership or an approved expert.'),
            ]);
        }

        if ($partnershipId !== null) {
            $partnership = PartnershipApplication::query()->findOrFail($partnershipId);

            if ($partnership->status !== PartnershipStatus::Approved) {
                throw ValidationException::withMessages([
                    'partnership_application_id' => __('Choose an approved partnership or an approved expert.'),
                ]);
            }

            InfraGuidePartner::query()->firstOrCreate(
                [
                    'infra_guidance_id' => $guidance->id,
                    'partnership_application_id' => $partnership->id,
                ],
                ['is_approved' => false],
            );
        }

        if ($expertId !== null) {
            $expert = ExpertProfile::query()->findOrFail($expertId);

            if (! $expert->is_approved) {
                throw ValidationException::withMessages([
                    'expert_profile_id' => __('Choose an approved partnership or an approved expert.'),
                ]);
            }

            InfraGuidePartner::query()->firstOrCreate(
                [
                    'infra_guidance_id' => $guidance->id,
                    'expert_profile_id' => $expert->id,
                ],
                ['is_approved' => false],
            );
        }

        return back()->with('status', __('The partner link is saved. Churches see it only after you approve it.'));
    }

    public function approvePartner(InfraGuidePartner $partner): RedirectResponse
    {
        $this->ensureCatalogue();

        $partner->update([
            'is_approved' => true,
            'approved_by' => $this->authenticatedUser()->id,
            'approved_at' => now(),
        ]);

        return back()->with('status', __('Partner link approved.'));
    }

    public function destroyPartner(InfraGuidePartner $partner): RedirectResponse
    {
        $this->ensureCatalogue();
        $partner->delete();

        return back()->with('status', __('Partner link removed.'));
    }

    private function ensureCatalogue(): void
    {
        abort_unless($this->access->configureCatalogue($this->authenticatedUser()), 404);
    }

    /**
     * @return list<string>
     */
    private function lines(string $value, string $field): array
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: [])));

        if ($lines === []) {
            throw ValidationException::withMessages([
                $field => __('Add at least one line.'),
            ]);
        }

        return $lines;
    }

    /**
     * @return list<string>
     */
    private function slugs(string $value): array
    {
        $parts = preg_split('/[\s,]+/', $value) ?: [];

        return array_values(array_unique(array_filter(array_map(
            fn (string $slug) => trim($slug),
            $parts,
        ))));
    }
}
