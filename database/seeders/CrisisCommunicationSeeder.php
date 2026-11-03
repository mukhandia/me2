<?php

namespace Database\Seeders;

use App\Crisis\GuidelineKind;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\CommunicationProjectTemplate;
use App\Models\Communication\ContentItem;
use App\Models\Crisis\CrisisApprovalStep;
use App\Models\Crisis\CrisisEmergencyContact;
use App\Models\Crisis\CrisisGuideline;
use App\Models\Crisis\CrisisPlan;
use App\Models\Crisis\CrisisResponseTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;

class CrisisCommunicationSeeder extends Seeder
{
    public function run(): void
    {
        $churchUser = User::query()->where('email', 'church@me2foundation.org')->first();
        $church = $churchUser?->churchProfile;

        if ($churchUser === null || $church === null) {
            return;
        }

        $template = CommunicationProjectTemplate::query()->where('slug', 'easter-campaign')->first();

        if ($template !== null) {
            $project = CommunicationProject::query()->updateOrCreate(
                [
                    'church_id' => $church->id,
                    'name' => 'Easter Campaign',
                ],
                [
                    'hub_id' => null,
                    'template_id' => $template->id,
                    'created_by' => $churchUser->id,
                    'status' => 'planning',
                    'campaign_objective' => $template->campaign_objective,
                    'target_audience' => $template->target_audience,
                    'key_message' => $template->key_message,
                    'communication_channels' => $template->communication_channels,
                    'content_plan' => $template->content_plan,
                    'responsible_team' => $template->responsible_team ?: 'Communication team',
                    'timeline_notes' => $template->timeline_notes,
                    'budget_notes' => $template->budget_notes,
                    'budget_currency' => 'KES',
                    'performance_indicators' => $template->performance_indicators,
                ],
            );

            ContentItem::query()->updateOrCreate(
                [
                    'church_id' => $church->id,
                    'title' => 'Easter invitation',
                ],
                [
                    'communication_project_id' => $project->id,
                    'created_by' => $churchUser->id,
                    'updated_by' => $churchUser->id,
                    'channel' => 'WhatsApp',
                    'audience' => 'Congregation and neighbours',
                    'summary' => 'A short invitation with service times.',
                    'body' => 'Christ is risen. Join us for Easter Sunday and bring someone with you.',
                    'status' => 'idea',
                ],
            );
        }

        $plan = CrisisPlan::query()->updateOrCreate(
            [
                'church_id' => $church->id,
                'title' => 'Grace Chapel crisis communication plan',
            ],
            [
                'created_by' => $churchUser->id,
                'status' => 'active',
                'purpose' => 'Protect people, share only confirmed information, and show practical care.',
                'spokesperson' => 'Church administrator',
                'holding_statement' => 'We are aware of the situation and are caring for the people affected. We will share confirmed information when it has been approved.',
                'internal_alert_process' => 'The crisis team lead alerts the church administrator, then the designated crisis team, before any public message.',
                'audience_notes' => 'Congregation first, then families directly affected, then a short public note if needed.',
            ],
        );

        $plan->seedDefaultChecklist();

        CrisisEmergencyContact::query()->updateOrCreate(
            ['church_id' => $church->id, 'name' => 'Church administrator'],
            [
                'crisis_plan_id' => $plan->id,
                'role' => 'Final approver for public statements',
                'phone' => '+254711000020',
                'email' => 'church@me2foundation.org',
                'priority' => 1,
            ],
        );

        CrisisEmergencyContact::query()->updateOrCreate(
            ['church_id' => $church->id, 'name' => 'Safeguarding lead'],
            [
                'crisis_plan_id' => $plan->id,
                'role' => 'Safeguarding and pastoral care',
                'phone' => '+254711000021',
                'priority' => 2,
            ],
        );

        CrisisApprovalStep::query()->updateOrCreate(
            ['church_id' => $church->id, 'level' => 1],
            [
                'crisis_plan_id' => $plan->id,
                'title' => 'Crisis team lead',
                'user_id' => User::query()->where('email', 'crisis.team@me2foundation.org')->value('id'),
                'responsibility' => 'Gather facts and draft the first internal note.',
            ],
        );

        CrisisApprovalStep::query()->updateOrCreate(
            ['church_id' => $church->id, 'level' => 2],
            [
                'crisis_plan_id' => $plan->id,
                'title' => 'Church administrator',
                'user_id' => $churchUser->id,
                'responsibility' => 'Approve any message that leaves the crisis team.',
            ],
        );

        CrisisResponseTemplate::query()->updateOrCreate(
            ['church_id' => $church->id, 'title' => 'Holding statement'],
            [
                'channel' => 'WhatsApp',
                'scenario' => 'Facts are still being confirmed',
                'body' => 'We are aware of what has happened and are with the people affected. Please do not share unverified details. We will send an approved update.',
            ],
        );

        CrisisGuideline::query()->updateOrCreate(
            ['church_id' => $church->id, 'kind' => GuidelineKind::MediaResponse],
            [
                'title' => 'Media response guidelines',
                'body' => 'Only the spokesperson speaks to journalists. Do not speculate. Offer the approved holding statement and ask for questions in writing. Never share names of children or people affected without consent.',
            ],
        );

        CrisisGuideline::query()->updateOrCreate(
            ['church_id' => $church->id, 'kind' => GuidelineKind::SocialMedia],
            [
                'title' => 'Social media response guidance',
                'body' => 'Pause scheduled posts. Do not debate in comments. Direct people to the approved statement. Hide abusive comments and pass safeguarding concerns to the safeguarding lead.',
            ],
        );
    }
}
