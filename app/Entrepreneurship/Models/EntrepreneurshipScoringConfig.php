<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntrepreneurshipScoringConfig extends Model
{
    protected $table = 'entrepreneurship_scoring_configs';

    protected $fillable = [
        'version',
        'name',
        'is_active',
        'dimensions',
        'thresholds',
        'auto_decision_enabled',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'dimensions' => 'array',
            'thresholds' => 'array',
            'auto_decision_enabled' => 'boolean',
        ];
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(EntrepreneurshipAssessment::class, 'scoring_config_id');
    }

    public static function active(): ?self
    {
        return static::query()->where('is_active', true)->latest('version')->first();
    }
}
