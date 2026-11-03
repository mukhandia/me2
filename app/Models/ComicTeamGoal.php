<?php

namespace App\Models;

use App\Enums\ComicTeamGoalStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'comic_team_member_id',
    'title',
    'detail',
    'target_date',
    'status',
    'review_notes',
    'reviewed_by',
    'reviewed_at',
])]
class ComicTeamGoal extends Model
{
    protected $attributes = [
        'status' => 'open',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_date' => 'date',
            'status' => ComicTeamGoalStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(ComicTeamMember::class, 'comic_team_member_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
