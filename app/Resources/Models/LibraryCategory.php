<?php

namespace App\Resources\Models;

use Database\Factories\Resources\LibraryCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'is_active'])]
class LibraryCategory extends Model
{
    /** @use HasFactory<LibraryCategoryFactory> */
    use HasFactory;

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): LibraryCategoryFactory
    {
        return LibraryCategoryFactory::new();
    }

    public function resources(): HasMany
    {
        return $this->hasMany(LibraryResource::class);
    }
}
