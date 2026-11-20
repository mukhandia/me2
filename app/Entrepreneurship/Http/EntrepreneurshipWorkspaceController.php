<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Enums\ApplicationStatus;
use App\Entrepreneurship\Http\Requests\UpdateWorkspaceApplicationRequest;
use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use App\Entrepreneurship\Models\EntrepreneurshipSupportRecord;
use App\Entrepreneurship\Support\AccessAuditor;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EntrepreneurshipWorkspaceController extends Controller
{
    public function index(): View
    {
        $applications = EntrepreneurshipApplication::query()
            ->where('user_id', auth()->id())
            ->latest('submitted_at')
            ->latest('id')
            ->get();

        return view('entrepreneurship.workspace.index', [
            'applications' => $applications,
        ]);
    }

    public function show(EntrepreneurshipApplication $application): View
    {
        $this->authorizeOwner($application);

        $application->load(['developmentPlan.checkins', 'supportRecords']);

        AccessAuditor::log($application, 'workspace_viewed');

        $settings = EntrepreneurshipApplicationSetting::current();
        $supportRecord = $application->supportRecords->sortByDesc('id')->first();

        return view('entrepreneurship.workspace.show', [
            'application' => $application,
            'settings' => $settings,
            'canReply' => $this->canReply($application, $settings),
            'supportRecord' => $this->disclosableSupportRecord($supportRecord),
            'developmentPlan' => $application->developmentPlan,
        ]);
    }

    public function update(
        UpdateWorkspaceApplicationRequest $request,
        EntrepreneurshipApplication $application,
    ): RedirectResponse {
        $this->authorizeOwner($application);

        $settings = EntrepreneurshipApplicationSetting::current();
        abort_unless($this->canReply($application, $settings), 403);

        $application->fill($request->validated());
        $application->save();

        AccessAuditor::log($application, 'workspace_updated');

        return redirect()
            ->route('entrepreneurship.workspace.show', $application)
            ->with('status', __('Your update has been saved.'));
    }

    private function authorizeOwner(EntrepreneurshipApplication $application): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 404);

        $ownsByUserId = (int) $application->user_id === (int) $user->id;
        $ownsBySessionReference = session('entrepreneurship.workspace.reference') === $application->reference
            && strcasecmp((string) $application->email, (string) $user->email) === 0;

        abort_unless($ownsByUserId || $ownsBySessionReference, 404);

        if (! $ownsByUserId && $ownsBySessionReference && $application->user_id === null) {
            $application->forceFill(['user_id' => $user->id])->save();
        }
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private function canReply(EntrepreneurshipApplication $application, array $settings): bool
    {
        if ($application->status !== ApplicationStatus::InfoRequested) {
            return false;
        }

        $hours = (int) ($settings['edit_window_hours'] ?? 72);
        if ($hours <= 0) {
            return false;
        }

        $windowStart = $application->decided_at ?? $application->updated_at;
        if ($windowStart === null) {
            return false;
        }

        return $windowStart->greaterThan(now()->subHours($hours));
    }

    /**
     * @return array<string, mixed>|null
     */
    private function disclosableSupportRecord(?EntrepreneurshipSupportRecord $record): ?array
    {
        if ($record === null) {
            return null;
        }

        $hasAgreement = filled($record->agreement_path) || $record->agreement_accepted_at !== null;

        if (! $hasAgreement && blank($record->conditions) && empty($record->support_types) && empty($record->milestones)) {
            return null;
        }

        return [
            'support_types' => $record->support_types ?? [],
            'currency' => $record->currency,
            'amount' => $record->amount,
            'conditions' => $record->conditions,
            'milestones' => $record->milestones ?? [],
            'status' => $record->status,
            'agreement_path' => $record->agreement_path,
            'agreement_accepted_at' => $record->agreement_accepted_at,
            'disbursement' => $record->disbursement ?? [],
            'has_agreement' => $hasAgreement,
        ];
    }
}
