<?php

namespace App\Mentorship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'support_request_id',
    'title',
    'starts_at',
    'ends_at',
    'location',
    'notes',
    'created_by',
])]
class MentorshipSession extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function supportRequest(): BelongsTo
    {
        return $this->belongsTo(SupportRequest::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function displayTitle(): string
    {
        if (filled($this->title)) {
            return $this->title;
        }

        return $this->supportRequest?->areaLabel() ?: __('Mentorship session');
    }
}
