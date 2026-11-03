<?php

namespace App\Comic\Access;

use Database\Factories\ComicScopeLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Nullable scope hook used until geography columns exist on churches.
 * `region_id`, `hub_id`, and `denomination_id` are not foreign keys.
 */
#[Fillable([
    'church_id',
    'region_id',
    'hub_id',
    'denomination_id',
])]
class ComicScopeLink extends Model
{
    /** @use HasFactory<ComicScopeLinkFactory> */
    use HasFactory;

    protected static function newFactory(): ComicScopeLinkFactory
    {
        return ComicScopeLinkFactory::new();
    }
}
