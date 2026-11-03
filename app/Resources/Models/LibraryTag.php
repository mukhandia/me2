<?php

namespace App\Resources\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug'])]
class LibraryTag extends Model
{
    public function resources(): BelongsToMany
    {
        return $this->belongsToMany(LibraryResource::class, 'library_resource_tag');
    }
}
