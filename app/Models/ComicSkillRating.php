<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['comic_team_member_id', 'comic_skill_area_id', 'score', 'notes'])]
class ComicSkillRating extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(ComicTeamMember::class, 'comic_team_member_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(ComicSkillArea::class, 'comic_skill_area_id');
    }
}
