<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['church_id', 'user_id', 'comic_team_role_id', 'name', 'email', 'notes', 'is_active'])]
class ComicTeamMember extends Model
{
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

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(ComicTeamRole::class, 'comic_team_role_id');
    }

    public function skillRatings(): HasMany
    {
        return $this->hasMany(ComicSkillRating::class);
    }

    public function cpdRecords(): HasMany
    {
        return $this->hasMany(ComicCpdRecord::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(ComicTeamGoal::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ComicTeamActivity::class);
    }
}
