<?php

namespace App\Models;

use Database\Factories\AcademicScoreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['child_id', 'term_label', 'score'])]
class AcademicScore extends Model
{
    /** @use HasFactory<AcademicScoreFactory> */
    use HasFactory;

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
