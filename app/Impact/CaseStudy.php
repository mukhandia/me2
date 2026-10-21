<?php

namespace App\Impact;

use App\Models\Church;
use App\Models\User;
use Database\Factories\Impact\CaseStudyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'church_id',
    'author_id',
    'title',
    'slug',
    'church_profile',
    'initial_challenge',
    'assessment',
    'intervention',
    'implementation',
    'results',
    'lessons_learned',
    'testimonial',
    'before_indicators',
    'after_indicators',
    'consent_granted',
    'consent_holder',
    'consent_role',
    'consented_at',
    'consent_notes',
    'is_published',
    'published_at',
])]
class CaseStudy extends Model
{
    /** @use HasFactory<CaseStudyFactory> */
    use HasFactory;

    protected $attributes = [
        'consent_granted' => false,
        'is_published' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'consent_granted' => 'boolean',
            'consented_at' => 'datetime',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function newFactory(): CaseStudyFactory
    {
        return CaseStudyFactory::new();
    }

    protected static function booted(): void
    {
        static::saving(function (CaseStudy $study): void {
            if ($study->is_published && ! $study->consent_granted) {
                $study->is_published = false;
                $study->published_at = null;
            }

            if ($study->is_published && $study->published_at === null) {
                $study->published_at = now();
            }

            if (! $study->is_published) {
                $study->published_at = null;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function isPublic(): bool
    {
        return $this->is_published && $this->consent_granted;
    }

    /**
     * @param  Builder<CaseStudy>  $query
     * @return Builder<CaseStudy>
     */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('is_published', true)->where('consent_granted', true);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'case-study';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
