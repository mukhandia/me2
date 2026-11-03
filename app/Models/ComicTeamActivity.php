<?php

namespace App\Models;

use App\Enums\ComicActivityReview;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'comic_team_member_id',
    'title',
    'occurred_on',
    'notes',
    'review_status',
    'review_notes',
    'reviewed_by',
    'reviewed_at',
])]
class ComicTeamActivity extends Model
{
    protected $attributes = [
        'review_status' => 'logged',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'occurred_on' => 'date',
            'review_status' => ComicActivityReview::class,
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
