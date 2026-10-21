<?php

namespace App\Ai;

use App\Communication\ContentStatus;
use App\Models\AiUsageLog;
use App\Models\Church;
use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentMetric;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AiAssistant
{
    public function __construct(private AiManager $manager) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function draft(User $user, AiTask $task, string $input, ?Church $church, ?string $language = null, array $attributes = []): ContentItem
    {
        $provider = $this->manager->provider();

        if (! $provider->enabled()) {
            throw new AiUnavailable(__('AI is turned off. No request was sent.'));
        }

        $result = $provider->complete($this->prompt($task, $input, $church, $language));
        $label = (string) config('ai.label', 'AI-generated');
        $body = $label."\n\n".$result->text."\n\n".__('AI assists communication. It is not a theological authority. A person reviews and approves every draft before it is published.');

        $item = ContentItem::query()->create([
            'church_id' => $church?->id,
            'created_by' => $user->id,
            'updated_by' => $user->id,
            'title' => $attributes['title'] ?? $task->label(),
            'channel' => $attributes['channel'] ?? $task->channel(),
            'audience' => $church?->name,
            'summary' => $label,
            'body' => $body,
            'status' => ContentStatus::Draft,
            'ai_generated' => true,
            'ai_task' => $task->value,
            'sermon_pack_id' => $attributes['sermon_pack_id'] ?? null,
        ]);

        AiUsageLog::query()->create([
            'user_id' => $user->id,
            'church_id' => $church?->id,
            'content_item_id' => $item->id,
            'task' => $task->value,
            'driver' => $result->driver,
            'label' => $label,
            'input_excerpt' => str($input)->limit(500)->toString(),
            'output_excerpt' => str($result->text)->limit(500)->toString(),
        ]);

        return $item;
    }

    private function prompt(AiTask $task, string $input, ?Church $church, ?string $language): string
    {
        $instruction = match ($task) {
            AiTask::DraftContent => 'Write a church communication draft from these notes. Keep the church voice and do not invent facts.',
            AiTask::SummarizeSermon, AiTask::SermonSummary => 'Summarize this sermon transcript. List key points and keep scripture references that appear in the text. You assist communication and are not a theological authority. Leave application for a person to confirm.',
            AiTask::SermonThemes => 'List the themes that appear in this sermon transcript. Do not add themes that are not supported by the text. You are not a theological authority.',
            AiTask::SermonQuestions => 'Write small-group discussion questions drawn only from this sermon transcript. Mark them as drafts for a leader to accept or change.',
            AiTask::SermonWebsite => 'Write a short website summary of this sermon transcript. Keep it brief and do not add claims that are not in the source.',
            AiTask::SermonToSocial, AiTask::SermonSocial => 'Turn this sermon transcript into several short social posts. Do not add claims that are not in the source.',
            AiTask::SermonWhatsapp => 'Write one WhatsApp message that shares this sermon with a church community. Use only the transcript.',
            AiTask::SermonNewsletter => 'Write newsletter content from this sermon transcript. Keep scripture references that appear and do not invent stories.',
            AiTask::SermonYoutube => 'Write a short YouTube description for this sermon transcript. Do not claim the description is an official church statement.',
            AiTask::ContentCalendar => 'Propose a four-week content calendar from these notes. Include a channel, audience, and message for each item.',
            AiTask::Translate => 'Translate the text into '.($language ?: 'the requested language').'. Preserve names and scripture references.',
            AiTask::ImproveReadability => 'Rewrite the text so a general church audience can read it. Keep the meaning.',
            AiTask::SummarizeReport => 'Summarize this report for church leaders. Use only the supplied text and keep numbers unchanged.',
            AiTask::SuggestStrategy => 'Suggest communication strategies a church team could consider. Present them as options for people to accept or reject.',
            AiTask::AnalyzePerformance => 'Comment on this church\'s own aggregated content results. Do not infer private identities.',
            AiTask::AnalyzeAudience => 'Describe patterns in this church\'s aggregated audience groups, content types, channels, and campaigns. Suggest channels and formats. Do not refer to individual people and do not guess demographics that are not in the numbers.',
        };

        $context = $task->needsChurchAggregates()
            ? "\n\nChurch aggregates:\n".$this->aggregates($church)
            : '';

        return $instruction.$context."\n\nSource:\n".$input;
    }

    private function aggregates(?Church $church): string
    {
        if ($church === null || ! Schema::hasTable('content_metrics')) {
            return 'No recorded metrics.';
        }

        $rows = ContentMetric::query()
            ->selectRaw('channel, sum(reach) as reach, sum(engagement) as engagement, sum(clicks) as clicks')
            ->whereHas('item', fn ($query) => $query->where('church_id', $church->id))
            ->groupBy('channel')
            ->orderBy('channel')
            ->get();

        if ($rows->isEmpty()) {
            return 'No recorded metrics.';
        }

        return $rows
            ->map(fn ($row): string => $row->channel.': reach '.$row->reach.', engagement '.$row->engagement.', clicks '.$row->clicks)
            ->implode("\n");
    }
}
