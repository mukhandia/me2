<?php

namespace App\Comic;

use App\Enums\ComicJourneyPhase;

/**
 * The public practice cycle from the CoMiC design direction.
 * Programme phases still advance on their own signals. This cycle is the
 * visual that sits beside them: Assess, Design, Build, Implement, Measure, Improve.
 */
class ComicPracticeCycle
{
    /**
     * @return list<array{key: string, label: string}>
     */
    public static function steps(): array
    {
        return [
            ['key' => 'assess', 'label' => 'Assess'],
            ['key' => 'design', 'label' => 'Design'],
            ['key' => 'build', 'label' => 'Build'],
            ['key' => 'implement', 'label' => 'Implement'],
            ['key' => 'measure', 'label' => 'Measure'],
            ['key' => 'improve', 'label' => 'Improve'],
        ];
    }

    public static function current(ComicJourneyPhase $phase, bool $reassessed): string
    {
        return match ($phase) {
            ComicJourneyPhase::Assessment => 'assess',
            ComicJourneyPhase::Intervention => 'design',
            ComicJourneyPhase::Capacity, ComicJourneyPhase::Infrastructure => 'build',
            ComicJourneyPhase::Implementation => 'implement',
            ComicJourneyPhase::Improvement => $reassessed ? 'improve' : 'measure',
        };
    }
}
