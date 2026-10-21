<?php

namespace App\Http\Controllers\Communication;

use App\Communication\ContentStatus;
use App\Communication\ContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\Communication\ImportContentMetricsRequest;
use App\Http\Requests\Communication\StoreContentMetricRequest;
use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentMetric;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ContentMetricController extends Controller
{
    public function store(StoreContentMetricRequest $request, ContentItem $contentItem, ContentWorkflow $workflow): RedirectResponse
    {
        $this->ensureMeasurable($contentItem);

        $data = $request->validated();
        $recordedOn = (string) $data['recorded_on'];

        $contentItem->metrics()->create([
            'channel' => $data['channel'],
            'reach' => $data['reach'],
            'engagement' => $data['engagement'],
            'clicks' => $data['clicks'],
            'recorded_on' => $recordedOn,
            'source' => 'manual',
            'recorded_by' => $request->user()->id,
            'import_payload' => ContentMetric::payload(
                $data['channel'],
                (int) $data['reach'],
                (int) $data['engagement'],
                (int) $data['clicks'],
                $recordedOn,
                'manual',
            ),
        ]);

        $this->enterAnalytics($contentItem, $request->user(), $workflow);

        return redirect()
            ->route('communication.content.show', $contentItem)
            ->with('status', __('Performance recorded.'));
    }

    public function import(ImportContentMetricsRequest $request, ContentItem $contentItem, ContentWorkflow $workflow): RedirectResponse
    {
        $this->ensureMeasurable($contentItem);

        foreach ($request->validated('rows') as $row) {
            $recordedOn = (string) $row['recorded_on'];
            $contentItem->metrics()->create([
                'channel' => $row['channel'],
                'reach' => $row['reach'],
                'engagement' => $row['engagement'],
                'clicks' => $row['clicks'],
                'recorded_on' => $recordedOn,
                'source' => 'import',
                'recorded_by' => $request->user()->id,
                'import_payload' => ContentMetric::payload(
                    $row['channel'],
                    (int) $row['reach'],
                    (int) $row['engagement'],
                    (int) $row['clicks'],
                    $recordedOn,
                    $row['provider'] ?? 'import',
                    $row['external_id'] ?? null,
                    $row,
                ),
            ]);
        }

        $this->enterAnalytics($contentItem, $request->user(), $workflow);

        return redirect()
            ->route('communication.content.show', $contentItem)
            ->with('status', __('Imported performance rows.'));
    }

    private function ensureMeasurable(ContentItem $item): void
    {
        abort_unless(in_array($item->status, [ContentStatus::Published, ContentStatus::Analytics], true), 422, __('Record performance after the content is published.'));
    }

    private function enterAnalytics(ContentItem $item, User $user, ContentWorkflow $workflow): void
    {
        if ($item->status === ContentStatus::Published) {
            $workflow->transition($item, ContentStatus::Analytics, $user, __('Metrics recorded.'));
        }
    }
}
