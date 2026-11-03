<?php

namespace Database\Seeders;

use App\Models\Communication\CommunicationProjectTemplate;
use Illuminate\Database\Seeder;

class CommunicationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->templates() as $template) {
            CommunicationProjectTemplate::query()->updateOrCreate(
                ['slug' => $template['slug']],
                $template,
            );
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function templates(): array
    {
        return [
            [
                'slug' => 'easter-campaign',
                'name' => 'Easter Campaign',
                'description' => 'Invite the church and the surrounding community to Easter services.',
                'campaign_objective' => 'Invite members and neighbours to Easter services and share the resurrection message.',
                'target_audience' => 'Congregation, families, and the surrounding community.',
                'key_message' => 'Christ is risen. Come and celebrate with us.',
                'communication_channels' => ['Sunday service', 'WhatsApp', 'Facebook', 'Notice board'],
                'content_plan' => "Week 1: teaser and service times.\nWeek 2: invitation stories.\nHoly Week: daily reminders.\nEaster Sunday: welcome and thank-you.",
                'responsible_team' => 'Communication team with the worship lead',
                'timeline_notes' => 'Begin four weeks before Easter Sunday and close the week after.',
                'budget_notes' => 'Printing, data bundles, and a simple community invitation.',
                'performance_indicators' => ['Service attendance', 'Invitation reach', 'New visitors welcomed'],
            ],
            [
                'slug' => 'youth-week',
                'name' => 'Youth Week',
                'description' => 'A week of youth gatherings, testimonies, and invitations.',
                'campaign_objective' => 'Help young people invite their friends and take part in Youth Week.',
                'target_audience' => 'Teenagers, young adults, parents, and youth leaders.',
                'key_message' => 'You belong here. Bring a friend to Youth Week.',
                'communication_channels' => ['WhatsApp', 'Instagram', 'Youth meeting', 'Sunday service'],
                'content_plan' => "Announce the theme.\nShare daily session times.\nPost short testimonies.\nInvite parents to the closing service.",
                'responsible_team' => 'Youth leaders and the communication team',
                'timeline_notes' => 'Promote for two weeks, then report the week after Youth Week.',
                'budget_notes' => 'Posters, refreshments notice, and airtime for leaders.',
                'performance_indicators' => ['Young people attending', 'Friends invited', 'Follow-up conversations'],
            ],
            [
                'slug' => 'christmas-campaign',
                'name' => 'Christmas Campaign',
                'description' => 'Share Christmas services, outreach, and giving opportunities.',
                'campaign_objective' => 'Welcome the community to Christmas services and explain how the church will serve neighbours.',
                'target_audience' => 'Congregation, families, and neighbours who do not usually attend.',
                'key_message' => 'Christmas is a welcome. Join us and serve with us.',
                'communication_channels' => ['Sunday service', 'WhatsApp', 'Facebook', 'Email', 'Notice board'],
                'content_plan' => "Save-the-date.\nService and outreach schedule.\nStories of serving neighbours.\nChristmas Day welcome.\nThank-you and results.",
                'responsible_team' => 'Communication team with outreach leads',
                'timeline_notes' => 'Start in late November and review results in the first week of January.',
                'budget_notes' => 'Printing, hospitality, and community invitations.',
                'performance_indicators' => ['Attendance at Christmas services', 'Outreach packs shared', 'New contacts who asked for follow-up'],
            ],
            [
                'slug' => 'community-outreach',
                'name' => 'Community Outreach',
                'description' => 'Tell the community about a practical outreach and invite volunteers.',
                'campaign_objective' => 'Mobilise volunteers and tell neighbours how the church will show up in the community.',
                'target_audience' => 'Neighbours, local partners, and church volunteers.',
                'key_message' => 'We are coming to serve. Join in or tell us what would help.',
                'communication_channels' => ['WhatsApp', 'Community meeting', 'Notice board', 'SMS'],
                'content_plan' => "Explain the outreach.\nCall for volunteers.\nShare the date, place, and what to bring.\nReport what happened.",
                'responsible_team' => 'Outreach team and communication team',
                'timeline_notes' => 'Three weeks of promotion and a results note within one week after the outreach.',
                'budget_notes' => 'Transport, printed invitations, and volunteer refreshments.',
                'performance_indicators' => ['Volunteers signed up', 'Households reached', 'Follow-up requests'],
            ],
            [
                'slug' => 'fundraising-campaign',
                'name' => 'Fundraising Campaign',
                'description' => 'Explain a giving goal, the need, and how gifts will be used.',
                'campaign_objective' => 'Raise a stated amount for a named church or community need and report how it was used.',
                'target_audience' => 'Members, partners, and friends of the church.',
                'key_message' => 'This gift meets a real need. Here is the goal, and here is how we will report it.',
                'communication_channels' => ['Sunday service', 'WhatsApp', 'Email', 'SMS'],
                'content_plan' => "Name the need and the goal.\nShare one story a week.\nGive a simple way to contribute.\nPublish the result against the goal.",
                'responsible_team' => 'Church administrator and communication team',
                'timeline_notes' => 'Run for four to six weeks with a public result at the end.',
                'budget_notes' => 'Keep campaign costs small and separate from the funds being raised.',
                'performance_indicators' => ['Amount given', 'Number of givers', 'Goal reached', 'Result shared back'],
            ],
            [
                'slug' => 'crisis-response',
                'name' => 'Crisis Response',
                'description' => 'A project shell for public updates during a crisis. Sensitive plans stay in the crisis module.',
                'campaign_objective' => 'Share only approved public updates, care for people affected, and point them to the right help.',
                'target_audience' => 'Congregation, families directly affected, and the wider public.',
                'key_message' => 'We are responding with care. Here is what we can confirm, and here is where to get help.',
                'communication_channels' => ['WhatsApp', 'Sunday service', 'SMS', 'Website'],
                'content_plan' => "Approved holding statement.\nPractical help and contacts.\nUpdates only after the approval hierarchy signs them off.\nA short public note when the immediate crisis has passed.",
                'responsible_team' => 'Church administrator and the designated crisis team',
                'timeline_notes' => 'Open when an incident is declared and close after the post-crisis review.',
                'budget_notes' => 'Emergency communication costs such as airtime and urgent printing.',
                'performance_indicators' => ['Approved updates issued', 'People reached with practical help', 'Post-crisis review completed'],
            ],
        ];
    }
}
