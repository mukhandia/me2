<?php

namespace App\Toolkit\Models;

use Database\Factories\Toolkit\ToolkitItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'delivery', 'file_path', 'schema', 'is_active'])]
class ToolkitItem extends Model
{
    /** @use HasFactory<ToolkitItemFactory> */
    use HasFactory;

    protected $attributes = [
        'delivery' => 'download',
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): ToolkitItemFactory
    {
        return ToolkitItemFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ToolkitSubmission::class);
    }

    public function isInteractive(): bool
    {
        return $this->delivery === 'interactive';
    }
}
