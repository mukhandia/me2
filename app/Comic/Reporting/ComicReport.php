<?php

namespace App\Comic\Reporting;

use App\Comic\Access\ComicScope;
use App\Comic\Dashboards\ProgrammeFacts;
use App\Enums\ComicAssessmentStatus;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComicReport
{
    public function __construct(private ComicScope $scope, private ProgrammeFacts $facts) {}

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
        $activity = $this->facts->snapshot($churches->pluck('id')->map(fn ($id) => (int) $id)->all());
        $rows = $this->rows($level, $churches, $scores, $activity);
        $series = $this->series($level, $rows);
        $trainingCount = array_sum(array_column($activity['training'], 'count'));
        $trainingProgress = $activity['training'] === []
            ? '—'
            : (int) round(array_sum(array_column($activity['training'], 'progress')) / count($activity['training'])).'%';

        $settings = ReportSettings::for($level);

        return [
            'title' => $settings->title ?? 'CoMiC '.$level->label().' report',
            'level' => $level->value,
            'anonymized' => true,
            'summary' => [
                ['label' => 'Churches in scope', 'value' => (string) $churches->count()],
                ['label' => 'Completed assessments', 'value' => (string) $scores->count()],
                ['label' => 'Average score', 'value' => $scores->isEmpty() ? '—' : number_format((float) $scores->avg('overall_score'), 1).' / 5'],
                ['label' => 'Training enrollments', 'value' => (string) $trainingCount],
                ['label' => 'Average training progress', 'value' => $trainingProgress],
                ['label' => 'Certificates', 'value' => (string) array_sum($activity['certificates'])],
                ['label' => 'Active interventions', 'value' => (string) array_sum(array_column($activity['interventions'], 'active'))],
                ['label' => 'Communication projects', 'value' => (string) array_sum($activity['projects'])],
                ['label' => 'Scheduled content', 'value' => (string) array_sum($activity['scheduled'])],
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
     * @param  array{rows: list<array<string, string>>, summary: list<array{label: string, value: string}>}  $report
     */
    public function toXlsx(array $report): string
    {
        $rows = $report['rows'] !== [] ? $report['rows'] : array_map(
            fn (array $item) => ['Metric' => $item['label'], 'Value' => $item['value']],
            $report['summary'],
        );

        return (new XlsxSpreadsheet)->binary($rows);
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
     * @param  array{
     *     training: array<int, array{count: int, progress: int}>,
     *     certificates: array<int, int>,
     *     interventions: array<int, array{active: int, progress: int}>,
     *     journeys: array<int, string>,
     *     projects: array<int, int>,
     *     scheduled: array<int, int>
     * }  $activity
     * @return list<array<string, string>>
     */
    private function rows(ReportLevel $level, Collection $churches, Collection $scores, array $activity): array
    {
        $byChurch = $scores->keyBy('church_id');

        return match ($level) {
            ReportLevel::Church, ReportLevel::Regional => $churches->map(function (Church $church) use ($byChurch, $activity) {
                $score = $byChurch->get($church->id);
                $id = (int) $church->id;
                $training = $activity['training'][$id] ?? null;

                return [
                    'Church' => $church->name,
                    'Location' => (string) ($church->location ?: '—'),
                    'Score' => $score ? number_format((float) $score->overall_score, 1) : '—',
                    'Journey phase' => $activity['journeys'][$id] ?? '—',
                    'Training progress' => $training === null ? '—' : $training['progress'].'%',
                    'Certificates' => (string) ($activity['certificates'][$id] ?? 0),
                    'Active interventions' => (string) ($activity['interventions'][$id]['active'] ?? 0),
                    'Projects' => (string) ($activity['projects'][$id] ?? 0),
                ];
            })->all(),
            ReportLevel::Denominational => $this->denominationRows($churches, $byChurch, $activity),
            ReportLevel::Programme => $this->programmeRows($churches, $byChurch),
            ReportLevel::National => $this->nationalRows($churches, $byChurch, $activity),
        };
    }

    /**
     * CoMiC programmes are learning courses grouped by programme label.
     * Each row counts only that programme, so totals are not copied across rows.
     * When no courses exist, churches are grouped by journey phase instead.
     *
     * @param  Collection<int, Church>  $churches
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function programmeRows(Collection $churches, Collection $byChurch): array
    {
        $churchIds = $churches->pluck('id')->map(fn ($id) => (int) $id)->all();

        if ($churchIds !== [] && Schema::hasTable('learning_courses') && Schema::hasTable('learning_enrollments')) {
            $courseRows = $this->courseProgrammeRows($churchIds, $byChurch);

            if ($courseRows !== []) {
                return $courseRows;
            }
        }

        return $this->journeyProgrammeRows($churchIds, $byChurch);
    }

    /**
     * @param  list<int>  $churchIds
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function courseProgrammeRows(array $churchIds, Collection $byChurch): array
    {
        $enrollments = DB::table('learning_enrollments as enrollments')
            ->join('learning_courses as courses', 'courses.id', '=', 'enrollments.course_id')
            ->where('enrollments.status', '!=', EnrollmentStatus::Withdrawn->value)
            ->whereIn('enrollments.church_id', $churchIds)
            ->get([
                'enrollments.church_id',
                'enrollments.course_id',
                'enrollments.progress_percent',
                'courses.title',
                'courses.programme_label',
            ]);

        if ($enrollments->isEmpty()) {
            return [];
        }

        $certificates = Schema::hasTable('certificates')
            ? DB::table('certificates')
                ->whereIn('church_id', $churchIds)
                ->whereIn('course_id', $enrollments->pluck('course_id')->unique()->all())
                ->get(['course_id', 'church_id'])
            : collect();

        return $enrollments
            ->groupBy(fn (object $row) => trim((string) ($row->programme_label ?: $row->title)) ?: 'Course')
            ->map(function ($group, string $programme) use ($byChurch, $certificates) {
                $ids = $group->pluck('church_id')->map(fn ($id) => (int) $id)->unique()->values();
                $courseIds = $group->pluck('course_id')->map(fn ($id) => (int) $id)->unique()->all();
                $progress = $group->avg('progress_percent');

                return [
                    'Programme' => $programme,
                    'Churches' => (string) $ids->count(),
                    'Enrollments' => (string) $group->count(),
                    'Average progress' => $progress === null ? '—' : ((int) round((float) $progress)).'%',
                    'Certificates' => (string) $certificates->filter(fn (object $row) => in_array((int) $row->course_id, $courseIds, true) && in_array((int) $row->church_id, $ids->all(), true))->count(),
                    'Average score' => $this->average($byChurch->only($ids->all())),
                ];
            })
            ->sortBy('Programme')
            ->values()
            ->all();
    }

    /**
     * @param  list<int>  $churchIds
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function journeyProgrammeRows(array $churchIds, Collection $byChurch): array
    {
        if ($churchIds === [] || ! Schema::hasTable('comic_journeys')) {
            return [[
                'Programme' => 'No CoMiC programme',
                'Churches' => '0',
                'Enrollments' => '0',
                'Average progress' => '—',
                'Certificates' => '0',
                'Average score' => '—',
            ]];
        }

        $journeys = DB::table('comic_journeys')
            ->whereIn('church_id', $churchIds)
            ->orderBy('phase_number')
            ->get(['church_id', 'phase', 'phase_number']);

        if ($journeys->isEmpty()) {
            return [[
                'Programme' => 'Not started',
                'Churches' => (string) count($churchIds),
                'Enrollments' => '0',
                'Average progress' => '—',
                'Certificates' => '0',
                'Average score' => $this->average($byChurch),
            ]];
        }

        return $journeys
            ->groupBy(fn (object $row) => (int) $row->phase_number)
            ->map(function ($group) use ($byChurch) {
                $ids = $group->pluck('church_id')->map(fn ($id) => (int) $id)->unique()->values();

                return [
                    'Programme' => (string) ($group->first()->phase ?: 'Journey phase'),
                    'Churches' => (string) $ids->count(),
                    'Enrollments' => '0',
                    'Average progress' => '—',
                    'Certificates' => '0',
                    'Average score' => $this->average($byChurch->only($ids->all())),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Church>  $churches
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function denominationRows(Collection $churches, Collection $byChurch, array $activity): array
    {
        if (! Schema::hasTable('church_placements') || ! Schema::hasTable('denominations')) {
            return [[
                'Denomination' => 'All denominations',
                'Churches' => (string) $churches->count(),
                'Average score' => $this->average($byChurch),
                'Training enrollments' => (string) array_sum(array_column($activity['training'], 'count')),
                'Certificates' => (string) array_sum($activity['certificates']),
                'Active interventions' => (string) array_sum(array_column($activity['interventions'], 'active')),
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
                'Training enrollments' => (string) array_sum(array_column($activity['training'], 'count')),
                'Certificates' => (string) array_sum($activity['certificates']),
                'Active interventions' => (string) array_sum(array_column($activity['interventions'], 'active')),
            ]];
        }

        return $groups->map(function (Collection $group, int|string $denominationId) use ($names, $byChurch, $activity) {
            $ids = $group->pluck('church_id')->map(fn ($id) => (int) $id);
            $scores = $byChurch->only($ids->all());

            return [
                'Denomination' => (string) ($names[$denominationId] ?? 'Unassigned'),
                'Churches' => (string) $ids->unique()->count(),
                'Average score' => $this->average($scores),
                'Training enrollments' => (string) $this->sumTraining($activity, $ids->all()),
                'Certificates' => (string) $this->sumMap($activity['certificates'], $ids->all()),
                'Active interventions' => (string) $this->sumActive($activity, $ids->all()),
            ];
        })->values()->all();
    }

    /**
     * @param  Collection<int, Church>  $churches
     * @param  Collection<int|string, ComicAssessment>  $byChurch
     * @return list<array<string, string>>
     */
    private function nationalRows(Collection $churches, Collection $byChurch, array $activity): array
    {
        if (! Schema::hasTable('church_placements') || ! Schema::hasTable('regions')) {
            return [[
                'Region' => 'National',
                'Churches' => (string) $churches->count(),
                'Average score' => $this->average($byChurch),
                'Training enrollments' => (string) array_sum(array_column($activity['training'], 'count')),
                'Certificates' => (string) array_sum($activity['certificates']),
                'Active interventions' => (string) array_sum(array_column($activity['interventions'], 'active')),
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
                'Training enrollments' => (string) array_sum(array_column($activity['training'], 'count')),
                'Certificates' => (string) array_sum($activity['certificates']),
                'Active interventions' => (string) array_sum(array_column($activity['interventions'], 'active')),
            ]];
        }

        return $groups->map(function (Collection $group, int|string $regionId) use ($names, $byChurch, $activity) {
            $ids = $group->pluck('church_id')->map(fn ($id) => (int) $id)->unique()->values();

            return [
                'Region' => (string) ($names[$regionId] ?? 'Unplaced'),
                'Churches' => (string) $ids->count(),
                'Average score' => $this->average($byChurch->only($ids->all())),
                'Training enrollments' => (string) $this->sumTraining($activity, $ids->all()),
                'Certificates' => (string) $this->sumMap($activity['certificates'], $ids->all()),
                'Active interventions' => (string) $this->sumActive($activity, $ids->all()),
            ];
        })->values()->all();
    }

    /**
     * @param  array{training: array<int, array{count: int, progress: int}>}  $activity
     * @param  list<int>  $churchIds
     */
    private function sumTraining(array $activity, array $churchIds): int
    {
        return array_sum(array_map(
            fn (int $id) => $activity['training'][$id]['count'] ?? 0,
            $churchIds,
        ));
    }

    /**
     * @param  array{interventions: array<int, array{active: int, progress: int}>}  $activity
     * @param  list<int>  $churchIds
     */
    private function sumActive(array $activity, array $churchIds): int
    {
        return array_sum(array_map(
            fn (int $id) => $activity['interventions'][$id]['active'] ?? 0,
            $churchIds,
        ));
    }

    /**
     * @param  array<int, int>  $counts
     * @param  list<int>  $churchIds
     */
    private function sumMap(array $counts, array $churchIds): int
    {
        return array_sum(array_map(fn (int $id) => $counts[$id] ?? 0, $churchIds));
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
