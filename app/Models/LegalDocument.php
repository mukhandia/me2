<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'slug',
    'title',
    'body',
    'version',
    'pending_legal_review',
    'updated_by',
])]
class LegalDocument extends Model
{
    public const PRIVACY = 'privacy-policy';

    public const RETENTION = 'data-retention';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pending_legal_review' => 'boolean',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function findBySlug(string $slug): ?self
    {
        return self::query()->where('slug', $slug)->first();
    }
}
