<?php

namespace App\Comic\Access;

use App\Models\User;
use Database\Factories\ComicRoleAssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'role',
    'church_id',
    'region_id',
    'hub_id',
    'denomination_id',
])]
class ComicRoleAssignment extends Model
{
    /** @use HasFactory<ComicRoleAssignmentFactory> */
    use HasFactory;

    protected static function newFactory(): ComicRoleAssignmentFactory
    {
        return ComicRoleAssignmentFactory::new();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => AsComicRole::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
