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

    public function draft(User $user, AiTask $task, string $input, ?Church $church, ?string $language = null): ContentItem
    {
        $provider = $this->manager->provider();

        if (! $provider->enabled()) {
            throw new AiUnavailable(__('AI is turned off. No request was sent.'));
        }

        $result = $provider->complete($this->prompt($task, $input, $church, $language));
        $label = (string) config('ai.label', 'AI-generated');
        $body = $label."\n\n".$result->text."\n\n".__('This draft needs a person to review and approve it before it can be published.');

        $item = ContentItem::query()->create([
            'church_id' => $church?->id,
            'created_by' => $user->id,
            'updated_by' => $user->id,
            'title' => $task->label(),
            'channel' => __('Draft'),
            'audience' => $church?->name,
            'summary' => $label,
            'body' => $body,
            'status' => ContentStatus::Draft,
            'ai_generated' => true,
            'ai_task' => $task->value,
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
            AiTask::SummarizeSermon => 'Summarize this pasted sermon transcript or notes. Keep scripture references that appear in the text, list the main points, and leave application for the preacher to confirm. This is a draft summary of supplied text, not a recording or a theological ruling.',
            AiTask::SermonToSocial => 'Turn this pasted sermon text into three short social posts. Do not add claims that are not in the source.',
            AiTask::ContentCalendar => 'Propose a four-week content calendar from these notes. Include a channel, audience, and message for each item.',
            AiTask::Translate => 'Translate the text into '.($language ?: 'the requested language').'. Preserve names and scripture references.',
            AiTask::ImproveReadability => 'Rewrite the text so a general church audience can read it. Keep the meaning.',
            AiTask::SummarizeReport => 'Summarize this report for church leaders. Use only the supplied text and keep numbers unchanged.',
            AiTask::SuggestStrategy => 'Suggest communication strategies a church team could consider. Present them as options for people to accept or reject.',
            AiTask::AnalyzePerformance => 'Comment on this church\'s own aggregated content results. Do not infer private identities.',
            AiTask::AnalyzeAudience => 'Describe the audience pattern shown only by this church\'s aggregated channel results. Do not guess demographics that are not in the numbers.',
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
