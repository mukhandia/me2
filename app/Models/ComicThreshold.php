<?php

namespace App\Models;

use App\Enums\ComicThresholdComparison;
use App\Enums\ComicThresholdKey;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'label', 'comparison', 'score', 'description'])]
class ComicThreshold extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'key' => ComicThresholdKey::class,
            'comparison' => ComicThresholdComparison::class,
            'score' => 'decimal:2',
        ];
    }

    public function matches(float $score): bool
    {
        return $this->comparison->matches($score, (float) $this->score);
    }
}
