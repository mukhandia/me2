<?php

namespace App\Models;

use App\Enums\ComicJourneyPhase;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'church_id',
    'phase',
    'phase_number',
    'automatic_phase',
    'progress_percent',
    'overridden',
    'overridden_by',
    'overridden_at',
])]
class ComicJourney extends Model
{
    protected $attributes = [
        'phase' => 'Communication Status Assessment',
        'phase_number' => 1,
        'automatic_phase' => 1,
        'progress_percent' => 17,
        'overridden' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phase_number' => 'integer',
            'automatic_phase' => 'integer',
            'progress_percent' => 'integer',
            'overridden' => 'boolean',
            'overridden_at' => 'datetime',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function overrideAuthor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'overridden_by');
    }

    public function phaseEnum(): ComicJourneyPhase
    {
        return ComicJourneyPhase::fromNumber((int) $this->phase_number);
    }

    public function applyPhase(ComicJourneyPhase $phase): void
    {
        $this->phase = ComicProgrammeStage::labelFor($phase);
        $this->phase_number = $phase->value;
        $this->progress_percent = $phase->progressPercent();
    }
}
