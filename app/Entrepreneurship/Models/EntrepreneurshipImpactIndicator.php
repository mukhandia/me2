<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['indicator_key', 'group_key', 'label', 'value', 'is_public', 'sort_order'])]
class EntrepreneurshipImpactIndicator extends Model
{
    protected $table = 'entrepreneurship_impact_indicators';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
