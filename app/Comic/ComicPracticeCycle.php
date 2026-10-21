<?php

namespace App\Comic;

use App\Enums\ComicJourneyPhase;
use App\Models\ComicProgrammeStage;
use Illuminate\Support\Facades\Schema;

/**
 * One eight-step journey for the public page and the church tracker.
 * Step names come from the programme stages when an administrator has renamed them.
 */
class ComicPracticeCycle
{
    /**
     * @return list<array{key: string, label: string, number: int}>
     */
    public static function steps(): array
    {
        if (Schema::hasTable('comic_programme_stages')) {
            $stages = ComicProgrammeStage::query()->orderBy('phase_number')->orderBy('id')->get();

            if ($stages->isNotEmpty()) {
                return $stages->map(fn (ComicProgrammeStage $stage) => [
                    'key' => $stage->phaseEnum()->key(),
                    'label' => $stage->name,
                    'number' => (int) $stage->phase_number,
                ])->all();
            }
        }

        return array_map(fn (ComicJourneyPhase $phase) => [
            'key' => $phase->key(),
            'label' => $phase->label(),
            'number' => $phase->value,
        ], ComicJourneyPhase::cases());
    }

    public static function current(ComicJourneyPhase $phase, bool $reassessed = false): string
    {
        return $phase->key();
    }
}
