<?php

namespace App\Comic\Dashboards;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Scoped counts for modules that have landed. Queries never select
 * participant names, emails, phone numbers, or free-text bodies.
 */
class ProgrammeFacts
{
    /**
     * @param  list<int>|null  $churchIds  null means every church
     * @return array{count: int, completed: int, progress: int}|null
     */
    public function training(?array $churchIds): ?array
    {
        if (! Schema::hasTable('learning_enrollments')) {
            return null;
        }

        $query = $this->churches(
            DB::table('learning_enrollments')->where('status', '!=', 'withdrawn'),
            $churchIds,
        );
        $count = (clone $query)->count();

        return [
            'count' => $count,
            'completed' => (int) (clone $query)->where('status', 'completed')->count(),
            'progress' => $count === 0 ? 0 : (int) round((float) (clone $query)->avg('progress_percent')),
        ];
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    public function certificates(?array $churchIds): ?int
    {
        if (! Schema::hasTable('certificates') || ! Schema::hasColumn('certificates', 'church_id')) {
            return null;
        }

        return (int) $this->churches(DB::table('certificates'), $churchIds)->count();
    }

    /**
     * @param  list<int>|null  $churchIds
     * @return array{count: int, active: int, progress: int}|null
     */
    public function interventions(?array $churchIds): ?array
    {
        if (! Schema::hasTable('comic_interventions')) {
            return null;
        }

        $query = $this->churches(DB::table('comic_interventions'), $churchIds);
        $count = (clone $query)->count();
        $active = (int) (clone $query)->where('status', '!=', 'completed')->count();

        return [
            'count' => $count,
            'active' => $active,
            'progress' => $count === 0 ? 0 : (int) round((float) (clone $query)->avg('progress')),
        ];
    }

    /**
     * @param  list<int>|null  $churchIds
     * @return array{phase: string, progress: int}|null
     */
    public function journeyForChurch(int $churchId): ?array
    {
        if (! Schema::hasTable('comic_journeys')) {
            return null;
        }

        $row = DB::table('comic_journeys')->where('church_id', $churchId)->first(['phase', 'progress_percent']);

        if ($row === null) {
            return null;
        }

        return [
            'phase' => (string) $row->phase,
            'progress' => (int) $row->progress_percent,
        ];
    }

    /**
     * @param  list<int>|null  $churchIds
     * @return array{count: int, active: int}|null
     */
    public function projects(?array $churchIds): ?array
    {
        if (! Schema::hasTable('communication_projects') || ! Schema::hasColumn('communication_projects', 'church_id')) {
            return null;
        }

        $query = $this->churches(DB::table('communication_projects'), $churchIds);
        $count = (clone $query)->count();

        return [
            'count' => $count,
            'active' => (int) (clone $query)->whereIn('status', ['planning', 'active'])->count(),
        ];
    }

    /**
     * @param  list<int>|null  $churchIds
     * @return array{count: int, scheduled: int}|null
     */
    public function content(?array $churchIds): ?array
    {
        if (! Schema::hasTable('content_items') || ! Schema::hasColumn('content_items', 'church_id')) {
            return null;
        }

        $query = $this->churches(DB::table('content_items'), $churchIds);

        return [
            'count' => (int) (clone $query)->count(),
            'scheduled' => (int) (clone $query)->where('status', 'scheduled')->count(),
        ];
    }

    /**
     * Per-church figures for report rows. Missing tables yield empty maps.
     *
     * @param  list<int>  $churchIds
     * @return array{
     *     training: array<int, array{count: int, progress: int}>,
     *     certificates: array<int, int>,
     *     interventions: array<int, array{active: int, progress: int}>,
     *     journeys: array<int, string>,
     *     projects: array<int, int>,
     *     scheduled: array<int, int>
     * }
     */
    public function snapshot(array $churchIds): array
    {
        $empty = [
            'training' => [],
            'certificates' => [],
            'interventions' => [],
            'journeys' => [],
            'projects' => [],
            'scheduled' => [],
        ];

        if ($churchIds === []) {
            return $empty;
        }

        if (Schema::hasTable('learning_enrollments')) {
            $rows = DB::table('learning_enrollments')
                ->where('status', '!=', 'withdrawn')
                ->whereIn('church_id', $churchIds)
                ->selectRaw('church_id, count(*) as total, avg(progress_percent) as progress')
                ->groupBy('church_id')
                ->get();

            foreach ($rows as $row) {
                $empty['training'][(int) $row->church_id] = [
                    'count' => (int) $row->total,
                    'progress' => (int) round((float) $row->progress),
                ];
            }
        }

        if (Schema::hasTable('certificates') && Schema::hasColumn('certificates', 'church_id')) {
            $rows = DB::table('certificates')
                ->whereIn('church_id', $churchIds)
                ->selectRaw('church_id, count(*) as total')
                ->groupBy('church_id')
                ->get();

            foreach ($rows as $row) {
                $empty['certificates'][(int) $row->church_id] = (int) $row->total;
            }
        }

        if (Schema::hasTable('comic_interventions')) {
            $rows = DB::table('comic_interventions')
                ->whereIn('church_id', $churchIds)
                ->selectRaw("church_id, sum(case when status != 'completed' then 1 else 0 end) as active, avg(progress) as progress")
                ->groupBy('church_id')
                ->get();

            foreach ($rows as $row) {
                $empty['interventions'][(int) $row->church_id] = [
                    'active' => (int) $row->active,
                    'progress' => (int) round((float) $row->progress),
                ];
            }
        }

        if (Schema::hasTable('comic_journeys')) {
            $rows = DB::table('comic_journeys')->whereIn('church_id', $churchIds)->get(['church_id', 'phase']);

            foreach ($rows as $row) {
                $empty['journeys'][(int) $row->church_id] = (string) $row->phase;
            }
        }

        if (Schema::hasTable('communication_projects') && Schema::hasColumn('communication_projects', 'church_id')) {
            $rows = DB::table('communication_projects')
                ->whereIn('church_id', $churchIds)
                ->where('status', '!=', 'archived')
                ->selectRaw('church_id, count(*) as total')
                ->groupBy('church_id')
                ->get();

            foreach ($rows as $row) {
                $empty['projects'][(int) $row->church_id] = (int) $row->total;
            }
        }

        if (Schema::hasTable('content_items') && Schema::hasColumn('content_items', 'church_id')) {
            $rows = DB::table('content_items')
                ->whereIn('church_id', $churchIds)
                ->where(function (Builder $query) {
                    $query->where('status', 'scheduled')->orWhere('scheduled_for', '>=', now());
                })
                ->selectRaw('church_id, count(*) as total')
                ->groupBy('church_id')
                ->get();

            foreach ($rows as $row) {
                $empty['scheduled'][(int) $row->church_id] = (int) $row->total;
            }
        }

        return $empty;
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function churches(Builder $query, ?array $churchIds): Builder
    {
        if ($churchIds === null) {
            return $query;
        }

        return $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
    }
}
