<?php

namespace App\Comic;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Moves the six-phase tracker onto the eight-step journey without dropping rows.
 * Existing databases still have the old stage keys. A fresh install seeds the new keys directly.
 */
class ComicEightStepMigration
{
    public function migrate(): void
    {
        if (! Schema::hasTable('comic_programme_stages')) {
            return;
        }

        DB::transaction(function () {
            if (DB::table('comic_programme_stages')->where('key', 'intervention')->exists()) {
                $this->remapStages();
                $this->remapJourneys();
            }

            $this->ensureStages();
        });
    }

    /**
     * @return list<array{key: string, number: int, name: string, description: string, threshold: ?int}>
     */
    public static function definitions(): array
    {
        return [
            ['key' => 'assessment', 'number' => 1, 'name' => 'Assess', 'description' => 'A completed Communication Status Assessment completes this step.', 'threshold' => null],
            ['key' => 'diagnose', 'number' => 2, 'name' => 'Diagnose', 'description' => 'A completed assessment with a saved report completes this step.', 'threshold' => null],
            ['key' => 'design', 'number' => 3, 'name' => 'Design', 'description' => 'Completing every intervention completes this step.', 'threshold' => null],
            ['key' => 'capacity', 'number' => 4, 'name' => 'Build Capacity', 'description' => 'A completed training enrolment completes this step.', 'threshold' => null],
            ['key' => 'implement', 'number' => 5, 'name' => 'Implement', 'description' => 'A project, an assigned mentorship engagement, or an infrastructure grid at the configured threshold completes this step.', 'threshold' => 50],
            ['key' => 'measure', 'number' => 6, 'name' => 'Measure', 'description' => 'Recorded content metrics or a later assessment completes this step.', 'threshold' => null],
            ['key' => 'improve', 'number' => 7, 'name' => 'Improve', 'description' => 'A second completed assessment completes this step.', 'threshold' => null],
            ['key' => 'accelerate', 'number' => 8, 'name' => 'Accelerate with Technology', 'description' => 'Technology readiness or an AI adoption score marks this step. The church stays here once the earlier steps are complete.', 'threshold' => null],
        ];
    }

    private function remapStages(): void
    {
        $threshold = DB::table('comic_programme_stages')->where('key', 'infrastructure')->value('threshold');

        DB::table('comic_programme_stages')->update([
            'phase_number' => DB::raw('phase_number + 100'),
        ]);

        $this->retarget('assessment', 'assessment', 1, 'Communication Status Assessment', 'Assess', 'The church completes the Communication Status Assessment.', null);
        $this->retarget('intervention', 'design', 3, 'Intervention Design', 'Design', 'The church works through the intervention plan until every item is completed.', null);
        $this->retarget('capacity', 'capacity', 4, 'Capacity Building', 'Build Capacity', 'The church completes at least one CoMiC training enrolment.', null);
        $this->retarget('implementation', 'implement', 5, 'Implementation Support', 'Implement', 'The church has a communication project underway or an assigned mentorship engagement.', $threshold === null ? 50 : (int) $threshold);
        $this->retarget('improvement', 'improve', 7, 'Continuous Improvement', 'Improve', 'A later assessment shows the church measuring and improving its communication practice.', null);
        $this->retarget('infrastructure', 'accelerate', 8, 'Infrastructure Development', 'Accelerate with Technology', 'The infrastructure grid improves until the configured share of areas is Existing or Partially Developed.', null);
    }

    private function retarget(string $from, string $to, int $number, string $oldName, string $newName, string $oldDescription, ?int $threshold): void
    {
        $row = DB::table('comic_programme_stages')->where('key', $from)->first();

        if ($row === null) {
            return;
        }

        DB::table('comic_programme_stages')->where('id', $row->id)->update([
            'key' => $to,
            'phase_number' => $number,
            'sort_order' => $number,
            'name' => $row->name === $oldName ? $newName : $row->name,
            'description' => $row->description === $oldDescription ? $this->descriptionFor($to) : $row->description,
            'threshold' => $threshold,
            'updated_at' => now(),
        ]);
    }

    private function descriptionFor(string $key): string
    {
        foreach (self::definitions() as $stage) {
            if ($stage['key'] === $key) {
                return $stage['description'];
            }
        }

        return '';
    }

    private function remapJourneys(): void
    {
        if (! Schema::hasTable('comic_journeys')) {
            return;
        }

        $phaseMap = [1 => 1, 2 => 3, 3 => 4, 4 => 5, 5 => 5, 6 => 7];
        $labels = [
            1 => ['Communication Status Assessment' => 'Assess'],
            2 => ['Intervention Design' => 'Design'],
            3 => ['Capacity Building' => 'Build Capacity'],
            4 => ['Infrastructure Development' => 'Implement'],
            5 => ['Implementation Support' => 'Implement'],
            6 => ['Continuous Improvement' => 'Improve'],
        ];

        foreach (DB::table('comic_journeys')->orderBy('id')->get() as $row) {
            $old = (int) $row->phase_number;

            if (! isset($phaseMap[$old])) {
                continue;
            }

            $new = $phaseMap[$old];
            $phase = $labels[$old][$row->phase] ?? $row->phase;
            $automatic = $phaseMap[(int) $row->automatic_phase] ?? (int) $row->automatic_phase;

            DB::table('comic_journeys')->where('id', $row->id)->update([
                'phase' => $phase,
                'phase_number' => $new,
                'automatic_phase' => $automatic,
                'progress_percent' => (int) round(($new / 8) * 100),
                'updated_at' => now(),
            ]);
        }
    }

    private function ensureStages(): void
    {
        foreach (self::definitions() as $stage) {
            if (DB::table('comic_programme_stages')->where('key', $stage['key'])->exists()) {
                continue;
            }

            if (DB::table('comic_programme_stages')->where('phase_number', $stage['number'])->exists()) {
                continue;
            }

            DB::table('comic_programme_stages')->insert([
                'key' => $stage['key'],
                'phase_number' => $stage['number'],
                'name' => $stage['name'],
                'description' => $stage['description'],
                'threshold' => $stage['threshold'],
                'sort_order' => $stage['number'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
