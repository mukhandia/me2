<?php

namespace App\Models;

use App\Enums\ComicJourneyPhase;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

#[Fillable(['key', 'phase_number', 'name', 'description', 'threshold', 'sort_order', 'is_active'])]
class ComicProgrammeStage extends Model
{
    protected $attributes = [
        'sort_order' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phase_number' => 'integer',
            'threshold' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function phaseEnum(): ComicJourneyPhase
    {
        return ComicJourneyPhase::fromNumber((int) $this->phase_number);
    }

    public static function labelFor(ComicJourneyPhase $phase): string
    {
        if (! Schema::hasTable('comic_programme_stages')) {
            return $phase->label();
        }

        $name = static::query()->where('phase_number', $phase->value)->value('name');

        return is_string($name) && $name !== '' ? $name : $phase->label();
    }

    public static function thresholdFor(ComicJourneyPhase $phase, int $default = 50): int
    {
        if (! Schema::hasTable('comic_programme_stages')) {
            return $default;
        }

        $threshold = static::query()->where('phase_number', $phase->value)->value('threshold');

        return $threshold === null ? $default : (int) $threshold;
    }
}
