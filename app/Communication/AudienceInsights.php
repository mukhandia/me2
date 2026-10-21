<?php

namespace App\Communication;

use App\Models\Communication\AudienceObservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AudienceInsights
{
    /**
     * @return list<array{channel: string, content_type: string, group: ?string, campaign: ?string, reach: int, engagement: int, clicks: int}>
     */
    public function rows(int $churchId): array
    {
        $rows = [];

        if (Schema::hasTable('audience_observations')) {
            $observations = AudienceObservation::query()
                ->with('group')
                ->where('church_id', $churchId)
                ->orderBy('id')
                ->get();

            foreach ($observations as $observation) {
                $rows[] = [
                    'channel' => $observation->channel,
                    'content_type' => $observation->content_type,
                    'group' => $observation->group?->name,
                    'campaign' => $observation->campaign,
                    'reach' => (int) $observation->reach,
                    'engagement' => (int) $observation->engagement,
                    'clicks' => (int) $observation->clicks,
                ];
            }
        }

        if (Schema::hasTable('content_metrics') && Schema::hasTable('content_items')) {
            $metrics = DB::table('content_metrics')
                ->join('content_items', 'content_items.id', '=', 'content_metrics.content_item_id')
                ->where('content_items.church_id', $churchId)
                ->orderBy('content_metrics.id')
                ->get(['content_metrics.channel', 'content_metrics.reach', 'content_metrics.engagement', 'content_metrics.clicks']);

            foreach ($metrics as $metric) {
                $rows[] = [
                    'channel' => (string) $metric->channel,
                    'content_type' => __('Published content'),
                    'group' => null,
                    'campaign' => null,
                    'reach' => (int) $metric->reach,
                    'engagement' => (int) $metric->engagement,
                    'clicks' => (int) $metric->clicks,
                ];
            }
        }

        return $rows;
    }

    /**
     * @return list<string>
     */
    public function suggestions(int $churchId): array
    {
        $rows = $this->rows($churchId);

        if ($rows === []) {
            return [__('No aggregated results for this church yet.')];
        }

        $suggestions = [];
        $byChannel = $this->totals($rows, 'channel');
        $bestChannel = $this->strongest($byChannel);

        if ($bestChannel !== null) {
            $content = $this->strongestContent($rows, $bestChannel);
            $suggestions[] = __('The strongest channel is :channel (:content). Engagement is :rate% of reach.', [
                'channel' => $bestChannel,
                'content' => $content,
                'rate' => $this->rate($byChannel[$bestChannel]['engagement'], $byChannel[$bestChannel]['reach']),
            ]);
        }

        $groups = [];

        foreach ($rows as $row) {
            if ($row['group'] !== null && $row['group'] !== '') {
                $groups[$row['group']][] = $row;
            }
        }

        foreach ($groups as $group => $groupRows) {
            $channels = $this->totals($groupRows, 'channel');
            $channel = $this->strongest($channels);

            if ($channel === null) {
                continue;
            }

            $suggestions[] = __('For :group, :channel is the stronger aggregated channel. Consider :format.', [
                'group' => $group,
                'channel' => $channel,
                'format' => $this->formatFor($group, $channel),
            ]);
        }

        $campaigns = [];

        foreach ($rows as $row) {
            if ($row['campaign'] !== null && $row['campaign'] !== '') {
                $campaigns[$row['campaign']][] = $row;
            }
        }

        $overall = $this->rate(
            array_sum(array_column($rows, 'engagement')),
            array_sum(array_column($rows, 'reach')),
        );

        foreach ($campaigns as $campaign => $campaignRows) {
            $rate = $this->rate(
                array_sum(array_column($campaignRows, 'engagement')),
                array_sum(array_column($campaignRows, 'reach')),
            );

            if ($rate <= $overall) {
                continue;
            }

            $best = $this->strongest($this->totals($campaignRows, 'channel'));
            $sample = $campaignRows[0];

            $suggestions[] = __('Campaign :campaign drew a higher response than the church average. Repeat :content on :channel.', [
                'campaign' => $campaign,
                'content' => $sample['content_type'],
                'channel' => $best ?? $sample['channel'],
            ]);
        }

        return $suggestions;
    }

    public function brief(int $churchId): string
    {
        $rows = $this->rows($churchId);

        if ($rows === []) {
            return __('No aggregated results for this church yet.');
        }

        $lines = [__('Aggregated audience totals. No individual people are included.')];

        foreach ($rows as $row) {
            $lines[] = __('Group :group, type :content, channel :channel, campaign :campaign, reach :reach, engagement :engagement, clicks :clicks.', [
                'group' => $row['group'] ?: __('Unspecified'),
                'content' => $row['content_type'],
                'channel' => $row['channel'],
                'campaign' => $row['campaign'] ?: __('None'),
                'reach' => $row['reach'],
                'engagement' => $row['engagement'],
                'clicks' => $row['clicks'],
            ]);
        }

        return implode("\n", $lines);
    }

    /**
     * @param  list<array{channel: string, content_type: string, group: ?string, campaign: ?string, reach: int, engagement: int, clicks: int}>  $rows
     * @return array<string, array{reach: int, engagement: int}>
     */
    private function totals(array $rows, string $key): array
    {
        $totals = [];

        foreach ($rows as $row) {
            $name = (string) $row[$key];
            $totals[$name]['reach'] = ($totals[$name]['reach'] ?? 0) + $row['reach'];
            $totals[$name]['engagement'] = ($totals[$name]['engagement'] ?? 0) + $row['engagement'];
        }

        return $totals;
    }

    /**
     * @param  array<string, array{reach: int, engagement: int}>  $totals
     */
    private function strongest(array $totals): ?string
    {
        $best = null;
        $bestRate = -1;

        foreach ($totals as $name => $totalsForName) {
            $rate = $this->rate($totalsForName['engagement'], $totalsForName['reach']);

            if ($rate > $bestRate) {
                $bestRate = $rate;
                $best = (string) $name;
            }
        }

        return $best;
    }

    /**
     * @param  list<array{channel: string, content_type: string, group: ?string, campaign: ?string, reach: int, engagement: int, clicks: int}>  $rows
     */
    private function strongestContent(array $rows, string $channel): string
    {
        $matched = array_values(array_filter($rows, fn (array $row): bool => $row['channel'] === $channel));
        $totals = $this->totals($matched, 'content_type');
        $best = $this->strongest($totals);

        return $best ?? __('Published content');
    }

    private function formatFor(string $group, string $channel): string
    {
        $groupName = strtolower($group);
        $channelName = strtolower($channel);
        $youth = str_contains($groupName, 'youth') || str_contains($groupName, 'young adult') || str_contains($groupName, 'vijana');
        $parents = str_contains($groupName, 'parent') || str_contains($groupName, 'wazazi');
        $video = str_contains($channelName, 'instagram')
            || str_contains($channelName, 'tiktok')
            || str_contains($channelName, 'youtube');
        $practical = str_contains($channelName, 'whatsapp') || str_contains($channelName, 'facebook');

        if ($youth && $video) {
            return __('Short-form video');
        }

        if ($parents && $practical) {
            return __('Practical updates');
        }

        return __('The format already used on :channel', ['channel' => $channel]);
    }

    private function rate(int $engagement, int $reach): int
    {
        if ($reach <= 0) {
            return 0;
        }

        return (int) round(($engagement / $reach) * 100);
    }
}
