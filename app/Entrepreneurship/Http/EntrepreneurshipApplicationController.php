<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use App\Entrepreneurship\Enums\ApplicationStage;
use App\Entrepreneurship\Enums\ApplicationStatus;
use App\Entrepreneurship\Http\Requests\StoreEntrepreneurshipApplicationRequest;
use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use App\Entrepreneurship\Models\EntrepreneurshipWorkflowEvent;
use App\Entrepreneurship\Notifications\ApplicationReceiptNotification;
use App\Entrepreneurship\Support\AccessAuditor;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EntrepreneurshipApplicationController extends Controller
{
    public function create(): View
    {
        $settings = EntrepreneurshipApplicationSetting::current();

        return view('entrepreneurship.apply', [
            'settings' => $settings,
            'fields' => ApplicationFieldCatalog::fields(),
            'stages' => ApplicationFieldCatalog::enterpriseStages(),
            'supportOptions' => $settings['support_type_options'] ?? ApplicationFieldCatalog::defaultSupportTypeOptions(),
        ]);
    }

    public function store(StoreEntrepreneurshipApplicationRequest $request): RedirectResponse
    {
        $settings = EntrepreneurshipApplicationSetting::current();
        $validated = $request->validated();
        $amountEnabled = (bool) ($settings['amount_field_enabled'] ?? false);

        $application = DB::transaction(function () use ($request, $validated, $amountEnabled) {
            $reference = $this->uniqueReference();

            $application = EntrepreneurshipApplication::query()->create([
                'reference' => $reference,
                'user_id' => auth()->id(),
                'status' => ApplicationStatus::Submitted,
                'stage' => ApplicationStage::Completeness,
                'full_name' => $validated['full_name'],
                'telephone' => $validated['telephone'],
                'email' => $validated['email'],
                'age_range' => $validated['age_range'] ?? null,
                'country' => $validated['country'],
                'county_region' => $validated['county_region'],
                'town_community' => $validated['town_community'],
                'skills_experience' => $validated['skills_experience'] ?? null,
                'motivation_readiness' => $validated['motivation_readiness'] ?? null,
                'enterprise_name' => $validated['enterprise_name'] ?? null,
                'problem_need' => $validated['problem_need'] ?? null,
                'proposed_solution' => $validated['proposed_solution'] ?? null,
                'target_customers' => $validated['target_customers'] ?? null,
                'market_evidence' => $validated['market_evidence'] ?? null,
                'current_stage' => $validated['current_stage'] ?? null,
                'business_model' => $validated['business_model'] ?? null,
                'competitors' => $validated['competitors'] ?? null,
                'operational_prospects' => $validated['operational_prospects'] ?? null,
                'skills_needed' => $validated['skills_needed'] ?? null,
                'equipment_needed' => $validated['equipment_needed'] ?? null,
                'estimated_startup_costs' => $validated['estimated_startup_costs'] ?? null,
                'estimated_operating_costs' => $validated['estimated_operating_costs'] ?? null,
                'support_types' => $validated['support_types'] ?? [],
                'amount_requested' => $amountEnabled ? ($validated['amount_requested'] ?? null) : null,
                'support_justification' => $validated['support_justification'] ?? null,
                'known_risks' => $validated['known_risks'] ?? null,
                'legal_requirements' => $validated['legal_requirements'] ?? null,
                'implementation_barriers' => $validated['implementation_barriers'] ?? null,
                'privacy_accepted_at' => now(),
                'declaration_accepted_at' => now(),
                'submitted_at' => now(),
            ]);

            EntrepreneurshipWorkflowEvent::query()->create([
                'application_id' => $application->id,
                'from_stage' => ApplicationStage::Submission->value,
                'to_stage' => ApplicationStage::Completeness->value,
                'actor_id' => auth()->id(),
                'note' => 'Application submitted',
                'created_at' => now(),
            ]);

            foreach ($request->file('attachments', []) as $file) {
                $path = $file->store('entrepreneurship/applications/'.$application->id, 'local');

                $application->attachments()->create([
                    'disk' => 'local',
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize() ?: 0,
                ]);
            }

            AccessAuditor::log($application, 'submitted');

            return $application;
        });

        Notification::route('mail', $application->email)
            ->notify(new ApplicationReceiptNotification($application));

        return redirect()
            ->route('entrepreneurship.apply.received', $application)
            ->with('status', __('Submission received. Reference :ref. This is not approval or a funding promise.', [
                'ref' => $application->reference,
            ]));
    }

    public function received(EntrepreneurshipApplication $application): View
    {
        abort_unless(
            session('status') || (auth()->check() && (int) auth()->id() === (int) $application->user_id),
            404,
        );

        return view('entrepreneurship.apply-received', [
            'application' => $application,
        ]);
    }

    private function uniqueReference(): string
    {
        do {
            $reference = 'ENT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (EntrepreneurshipApplication::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
