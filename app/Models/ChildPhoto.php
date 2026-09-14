<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\ChildPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'uuid',
    'child_id',
    'uploaded_by',
    'disk',
    'path',
    'original_name',
    'mime_type',
    'size',
    'caption',
    'taken_on',
    'visible_to_sponsors',
])]
class ChildPhoto extends Model
{
    /** @use HasFactory<ChildPhotoFactory> */
    use Auditable, HasFactory, HasUuids, SoftDeletes;

    protected $attributes = [
        'disk' => 'private',
        'size' => 0,
        'visible_to_sponsors' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'taken_on' => 'date',
            'visible_to_sponsors' => 'boolean',
            'size' => 'integer',
        ];
    }

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ChildUpdate::class);
    }

    public function existsOnDisk(): bool
    {
        return Storage::disk($this->disk)->exists($this->path);
    }

    public function isSponsorViewable(): bool
    {
        return $this->visible_to_sponsors
            && ($this->child?->photo_consent ?? false);
    }

    #[Scope]
    protected function forSponsors(Builder $query): void
    {
        $query->where('visible_to_sponsors', true)
            ->whereHas('child', fn (Builder $child) => $child->where('photo_consent', true));
    }

    /**
     * @return list<string>
     */
    public function auditExclude(): array
    {
        return ['path'];
    }
}
