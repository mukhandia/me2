<?php

namespace App\Models;

use App\Enums\ComicInfrastructureStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['church_id', 'comic_infra_area_id', 'status', 'notes', 'rated_by'])]
class ComicInfraRating extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ComicInfrastructureStatus::class,
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(ComicInfraArea::class, 'comic_infra_area_id');
    }

    public function rater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rated_by');
    }
}
