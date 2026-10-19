<?php

namespace App\Comic\Reporting;

use App\Comic\Access\ComicScope;
use App\Enums\ComicAssessmentStatus;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComicReport
{
    public function __construct(private ComicScope $scope) {}

    /**
     * @return array{
     *     title: string,
     *     level: string,
     *     anonymized: bool,
     *     summary: list<array{label: string, value: string}>,
     *     series: list<array{label: string, value: float|int}>,
     *     rows: list<array<string, string>>,
     *     note: string
     * }
     */
    public function build(User $user, ReportLevel $level, ?int $churchId = null, ?int $regionId = null): array
    {
        $churches = $this->churches($user, $level, $churchId, $regionId);
        $scores = $this->scoresFor($churches);
        $rows = $this->rows($level, $churches, $scores);
        $series = $this->series($level, $rows);

        return [
            'title' => 'CoMiC '.$level->label().' report',
            'level' => $level->value,
            'anonymized' => true,
            'summary' => [
                ['label' => 'Churches in scope', 'value' => (string) $churches->count()],
                ['label' => 'Completed assessments', 'value' => (string) $scores->count()],
                ['label' => 'Average score', 'value' => $scores->isEmpty() ? '—' : number_format((float) $scores->avg('overall_score'), 1).' / 5'],
                ['label' => 'Support engagements', 'value' => $this->scopedCount('support_requests', $churches)],
                ['label' => 'Toolkit submissions', 'value' => $this->scopedCount('toolkit_submissions', $churches)],
            ],
            'series' => $series,
            'rows' => $rows,
            'note' => 'Individual names, emails, phone numbers, and contact people are omitted. '
                .($level->includeChurchNames()
                    ? 'Church names stay because this level is managed church by church.'
                    : 'Church names are omitted. Figures are aggregated.'),
        ];
    }

    /**
     * @param  array{rows: list<array<string, string>>, summary: list<array{label: string, value: string}>, title: string}  $report
     */
    public function toCsv(array $report): string
    {
        $handle = fopen('php://temp', 'r+');
        $rows = $report['rows'] !== [] ? $report['rows'] : array_map(
            fn (array $item) => ['Metric' => $item['label'], 'Value' => $item['value']],
            $report['summary'],
        );
        $headers = array_keys($rows[0] ?? ['Metric' => '', 'Value' => '']);
        fputcsv($handle, $headers);

        foreach ($rows as $row) {
            $line = [];
            foreach ($headers as $header) {
                $line[] = $row[$header] ?? '';
            }
            fputcsv($handle, $line);
        }

        rewind($handle);
        $csv = stream_get_contents($handle) ?: '';
        fclose($handle);

        return "\xEF\xBB\xBF".$csv;
    }

    /**
     * @return Collection<int, Church>
     */
    private function churches(User $user, ReportLevel $level, ?int $churchId, ?int $regionId): Collection
    {
        $query = $this->scope->churches($user)->orderBy('name');

        if ($churchId !== null) {
            abort_unless($this->scope->allowsChurch($user, $churchId), 404);
            $query->whereKey($churchId);
        }

        if ($regionId !== null) {
            abort_unless($this->scope->allowsRegion($user, $regionId), 404);
        }

        $churches = $query->get();

        if ($regionId !== null && Schema::hasTable('church_placements')) {
            $allowed = ChurchPlacement::query()->where('region_id', $regionId)->pluck('church_id');
            $churches = $churches->whereIn('id', $allowed)->values();
        }

        if ($level === ReportLevel::Church && $churchId === null && $churches->count() === 1) {
            return $churches;
        }

        return $churches;
    }

    /**
     * @param  Collection<int, Church>  $churches
     * @return Collection<int, ComicAssessment>
     */
    private function scoresFor(Collection $churches): Collection
    {
        if ($churches->isEmpty() || ! Schema::hasTable('comic_assessments')) {
            return collect();
        }

        return ComicAssessment::query()
            ->whereIn('church_id', $churches->pluck('id'))
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->orderByDesc('completed_at')
            ->get()
            ->unique('church_id')
            ->values();
    }

    /**
     * @param  Collection<int, Church>  $churches
     * @param  Collection<int, ComicAssessment>  $scores
     * @return list<array<string, string>>
     */
    private function rows(ReportLevel $level, Collection $churches, Collection $scores): array
    {
        $byChurch = $scores->keyBy('church_id');

        return match ($level) {
            ReportLevel::Church, ReportLevel::Regional => $churches->map(function (Church $church) use ($byChurch) {
                $score = $byChurch->get($church->id);

                return [
                    'Church' => $church->name,
                    'Location' => (string) ($church->location ?: '—'),
                    'Score' => $score ? number_format((float) $score->overall_score, 1) : '—',
                ];
            })->all(),
            ReportLevel::Denominational => $this->denominationRows($churches, $byChurch),
            ReportLevel::Programme => Programme::query()->orderBy('name')->get()->map(fn (Programme $programme) => [
                'Programme' => $programme->name,
                'Progress' => (string) ($programme->progress_percent ?? '—'),
                'Churches assessed' => (string) $scores->count(),
                'Average score' => $scores->isEmpty() ? '—' : number_format((float) $scores->avg('overall_score'), 1),
            ])->all(),
            ReportLevel::National => $this->nationalRows($churches, $byChurch),
        };
    }

    /**
     * @param  Collection<int, Church>  $churches
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function denominationRows(Collection $churches, Collection $byChurch): array
    {
        if (! Schema::hasTable('church_placements') || ! Schema::hasTable('denominations')) {
            return [[
                'Denomination' => 'All denominations',
                'Churches' => (string) $churches->count(),
                'Average score' => $this->average($byChurch),
            ]];
        }

        $placements = ChurchPlacement::query()->whereIn('church_id', $churches->pluck('id'))->get();
        $names = Denomination::query()->whereIn('id', $placements->pluck('denomination_id')->filter())->pluck('name', 'id');
        $groups = $placements->groupBy(fn (ChurchPlacement $placement) => $placement->denomination_id ?: 0);

        if ($groups->isEmpty()) {
            return [[
                'Denomination' => 'Unassigned',
                'Churches' => (string) $churches->count(),
                'Average score' => $this->average($byChurch),
            ]];
        }

        return $groups->map(function (Collection $group, int|string $denominationId) use ($names, $byChurch) {
            $ids = $group->pluck('church_id');
            $scores = $byChurch->only($ids->all());

            return [
                'Denomination' => (string) ($names[$denominationId] ?? 'Unassigned'),
                'Churches' => (string) $ids->unique()->count(),
                'Average score' => $this->average($scores),
            ];
        })->values()->all();
    }

    /**
     * @param  Collection<int, Church>  $churches
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function nationalRows(Collection $churches, Collection $byChurch): array
    {
        if (! Schema::hasTable('church_placements') || ! Schema::hasTable('regions')) {
            return [[
                'Region' => 'National',
                'Churches' => (string) $churches->count(),
                'Average score' => $this->average($byChurch),
            ]];
        }

        $placements = ChurchPlacement::query()->whereIn('church_id', $churches->pluck('id'))->get();
        $names = Region::query()->whereIn('id', $placements->pluck('region_id')->filter())->pluck('name', 'id');
        $groups = $placements->groupBy(fn (ChurchPlacement $placement) => $placement->region_id ?: 0);

        if ($groups->isEmpty()) {
            return [[
                'Region' => 'Unplaced',
                'Churches' => (string) $churches->count(),
                'Average score' => $this->average($byChurch),
            ]];
        }

        return $groups->map(function (Collection $group, int|string $regionId) use ($names, $byChurch) {
            $ids = $group->pluck('church_id');

            return [
                'Region' => (string) ($names[$regionId] ?? 'Unplaced'),
                'Churches' => (string) $ids->unique()->count(),
                'Average score' => $this->average($byChurch->only($ids->all())),
            ];
        })->values()->all();
    }

    /**
     * @param  list<array<string, string>>  $rows
     * @return list<array{label: string, value: float}>
     */
    private function series(ReportLevel $level, array $rows): array
    {
        $labelKey = match ($level) {
            ReportLevel::Church, ReportLevel::Regional => 'Church',
            ReportLevel::Denominational => 'Denomination',
            ReportLevel::Programme => 'Programme',
            ReportLevel::National => 'Region',
        };
        $valueKey = match ($level) {
            ReportLevel::Church, ReportLevel::Regional => 'Score',
            default => 'Average score',
        };

        return collect($rows)
            ->filter(fn (array $row) => isset($row[$valueKey]) && is_numeric($row[$valueKey]))
            ->map(fn (array $row) => [
                'label' => (string) ($row[$labelKey] ?? 'Total'),
                'value' => (float) $row[$valueKey],
            ])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int|string, ComicAssessment>  $scores
     */
    private function average(Collection $scores): string
    {
        if ($scores->isEmpty()) {
            return '—';
        }

        return number_format((float) $scores->avg('overall_score'), 1);
    }

    /**
     * @param  Collection<int, Church>  $churches
     */
    private function scopedCount(string $table, Collection $churches): string
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'church_id')) {
            return '—';
        }

        if ($churches->isEmpty()) {
            return '0';
        }

        return (string) DB::table($table)->whereIn('church_id', $churches->pluck('id'))->count();
    }
}
