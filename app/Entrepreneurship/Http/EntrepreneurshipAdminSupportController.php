<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use App\Entrepreneurship\Enums\ApplicationStage;
use App\Entrepreneurship\Http\Requests\StoreEdpCheckinRequest;
use App\Entrepreneurship\Http\Requests\UpdateSupportRecordRequest;
use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use App\Entrepreneurship\Models\EntrepreneurshipEdpCheckin;
use App\Entrepreneurship\Models\EntrepreneurshipEnterpriseDevelopmentPlan;
use App\Entrepreneurship\Models\EntrepreneurshipSupportRecord;
use App\Entrepreneurship\Models\EntrepreneurshipWorkflowEvent;
use App\Entrepreneurship\Support\AccessAuditor;
use App\Entrepreneurship\Support\EntrepreneurshipAdminNavigation;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EntrepreneurshipAdminSupportController extends Controller
{
    public function edit(EntrepreneurshipApplication $application): View
    {
        $application->load(['supportRecords', 'developmentPlan.checkins']);

        $record = $application->supportRecords->sortByDesc('id')->first();
        $settings = EntrepreneurshipApplicationSetting::current();
        $edp = $application->developmentPlan;

        return view('entrepreneurship.admin.support', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('support'),
            'application' => $application,
            'record' => $record,
            'supportOptions' => $settings['support_type_options'] ?? ApplicationFieldCatalog::defaultSupportTypeOptions(),
            'edp' => $edp,
            'overdueReviewDates' => $this->overdueReviewDates($edp),
        ]);
    }

    public function update(
        UpdateSupportRecordRequest $request,
        EntrepreneurshipApplication $application,
    ): RedirectResponse {
        $validated = $request->validated();
        $record = $application->supportRecords()->latest('id')->first()
            ?? new EntrepreneurshipSupportRecord(['application_id' => $application->id]);

        $previousStatus = $record->exists ? $record->status : null;
        $changeLog = is_array($record->change_log) ? $record->change_log : [];

        if ($request->hasFile('agreement')) {
            if (filled($record->agreement_path)) {
                Storage::disk('local')->delete($record->agreement_path);
            }

            $validated['agreement_path'] = $request->file('agreement')
                ->store('entrepreneurship/support/'.$application->id, 'local');
        }

        unset($validated['agreement'], $validated['change_note'], $validated['disbursement_method'], $validated['disbursement_schedule']);

        $validated['disbursement'] = array_filter([
            'method' => $request->input('disbursement_method'),
            'schedule' => $request->input('disbursement_schedule'),
        ], fn ($value) => filled($value));

        if ($validated['disbursement'] === []) {
            $validated['disbursement'] = null;
        }

        if (array_key_exists('milestones', $validated) && is_string($validated['milestones'])) {
            $validated['milestones'] = $this->linesToArray($validated['milestones']);
        }

        $repayment = $validated['repayment_status'] ?? null;
        $validated['repayment_status'] = filled($repayment) ? $repayment : null;

        $newStatus = $validated['status'] ?? $record->status ?? 'active';
        $changeLog[] = [
            'at' => now()->toIso8601String(),
            'by' => auth()->id(),
            'from_status' => $previousStatus,
            'to_status' => $newStatus,
            'note' => $request->input('change_note'),
        ];
        $validated['change_log'] = $changeLog;
        $validated['status'] = $newStatus;
        $validated['application_id'] = $application->id;

        if ($request->boolean('agreement_accepted')) {
            $validated['agreement_accepted_at'] = $record->agreement_accepted_at ?? now();
        }

        unset($validated['agreement_accepted']);

        $record->fill($validated);
        $record->save();

        AccessAuditor::log($record, $previousStatus === null ? 'support_created' : 'support_updated');

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.support', $application)
            ->with('status', __('Support record saved.'));
    }

    public function storeCheckin(
        StoreEdpCheckinRequest $request,
        EntrepreneurshipApplication $application,
    ): RedirectResponse {
        $edp = $application->developmentPlan;
        abort_unless($edp !== null, 404);

        $checkin = EntrepreneurshipEdpCheckin::query()->create([
            'edp_id' => $edp->id,
            'checked_at' => $request->validated('checked_at'),
            'progress_notes' => $request->validated('progress_notes'),
            'changes' => $request->validated('changes'),
            'intervention_notes' => $request->validated('intervention_notes'),
            'created_by' => auth()->id(),
        ]);

        $fromStage = $application->stage;
        if ($application->stage !== ApplicationStage::Monitor) {
            $application->stage = ApplicationStage::Monitor;
            $application->save();

            EntrepreneurshipWorkflowEvent::query()->create([
                'application_id' => $application->id,
                'from_stage' => $fromStage?->value,
                'to_stage' => ApplicationStage::Monitor->value,
                'actor_id' => auth()->id(),
                'note' => 'Monitoring check-in recorded',
                'created_at' => now(),
            ]);
        }

        AccessAuditor::log($checkin, 'edp_checkin_created');

        return redirect()
            ->route('portal.admin.entrepreneurship.applications.support', $application)
            ->with('status', __('EDP check-in recorded.'));
    }

    /**
     * @return list<string>
     */
    private function overdueReviewDates(?EntrepreneurshipEnterpriseDevelopmentPlan $edp): array
    {
        if ($edp === null) {
            return [];
        }

        $checkins = $edp->checkins ?? collect();

        return collect($edp->review_dates ?? [])
            ->filter(function ($date) use ($checkins) {
                try {
                    $reviewDate = Carbon::parse($date)->startOfDay();
                } catch (\Throwable) {
                    return false;
                }

                if ($reviewDate->isFuture()) {
                    return false;
                }

                return ! $checkins->contains(
                    fn (EntrepreneurshipEdpCheckin $checkin) => $checkin->checked_at !== null
                        && $checkin->checked_at->greaterThanOrEqualTo($reviewDate)
                );
            })
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    private function linesToArray(string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $value) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
