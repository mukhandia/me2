<?php

namespace App\Resources\Models;

use App\Geography\Models\Hub;
use App\Models\User;
use App\Resources\Access\LibraryAccess;
use Database\Factories\Resources\LibraryResourceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'library_category_id',
    'created_by',
    'title',
    'slug',
    'summary',
    'body',
    'type',
    'file_path',
    'external_url',
    'is_published',
    'access_mode',
])]
class LibraryResource extends Model
{
    /** @use HasFactory<LibraryResourceFactory> */
    use HasFactory;

    protected $attributes = [
        'is_published' => false,
        'access_mode' => 'open',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected static function newFactory(): LibraryResourceFactory
    {
        return LibraryResourceFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(LibraryCategory::class, 'library_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(LibraryTag::class, 'library_resource_tag');
    }

    public function accessGrants(): HasMany
    {
        return $this->hasMany(LibraryAccessGrant::class);
    }

    public function hubs(): BelongsToMany
    {
        return $this->belongsToMany(Hub::class, 'hub_library_resource')->withTimestamps();
    }

    /**
     * @param  Builder<LibraryResource>  $query
     * @return Builder<LibraryResource>
     */
    public function scopeMatching(Builder $query, ?string $term, ?int $categoryId, ?string $type, ?string $tag): Builder
    {
        return $query
            ->when($categoryId, fn (Builder $inner) => $inner->where('library_category_id', $categoryId))
            ->when($type, fn (Builder $inner) => $inner->where('type', $type))
            ->when($tag, function (Builder $inner) use ($tag) {
                $inner->whereHas('tags', function (Builder $tags) use ($tag) {
                    $tags->where('slug', $tag)->orWhere('name', $tag);
                });
            })
            ->when($term, function (Builder $inner) use ($term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $inner->where(function (Builder $matches) use ($like) {
                    $matches->where('title', 'like', $like)
                        ->orWhere('summary', 'like', $like)
                        ->orWhere('body', 'like', $like)
                        ->orWhereHas('tags', fn (Builder $tags) => $tags->where('name', 'like', $like));
                });
            });
    }

    /**
     * @param  Builder<LibraryResource>  $query
     * @return Builder<LibraryResource>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        $access = app(LibraryAccess::class);

        if ($access->manage($user)) {
            return $query;
        }

        $role = $user->role?->value;
        $churchId = $user->churchProfile?->id;
        $hubIds = $access->hubIdsFor($user);

        return $query->where('is_published', true)->where(function (Builder $visible) use ($role, $churchId, $hubIds) {
            $visible->where('access_mode', 'open')
                ->orWhere(function (Builder $restricted) use ($role, $churchId, $hubIds) {
                    $restricted->where('access_mode', 'restricted')
                        ->whereHas('accessGrants', function (Builder $grants) use ($role, $churchId, $hubIds) {
                            $grants->where(function (Builder $match) use ($role, $churchId, $hubIds) {
                                $match->where(fn (Builder $roleGrant) => $roleGrant->where('grant_type', 'role')->where('role', $role));

                                if ($churchId) {
                                    $match->orWhere(fn (Builder $churchGrant) => $churchGrant->where('grant_type', 'church')->where('church_id', $churchId));
                                }

                                if ($hubIds !== []) {
                                    $match->orWhere(fn (Builder $hubGrant) => $hubGrant->where('grant_type', 'hub')->whereIn('hub_id', $hubIds));
                                }
                            });
                        });
                });
        });
    }
}
