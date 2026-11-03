<?php

namespace App\Models\Communication;

use App\Communication\ContentStatus;
use App\Models\User;
use Database\Factories\Communication\ContentTransitionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'content_item_id',
    'user_id',
    'from_status',
    'to_status',
    'action',
    'notes',
])]
class ContentTransition extends Model
{
    /** @use HasFactory<ContentTransitionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_status' => ContentStatus::class,
            'to_status' => ContentStatus::class,
        ];
    }

    public function contentItem(): BelongsTo
    {
        return $this->belongsTo(ContentItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isApprovalDecision(): bool
    {
        return in_array($this->action, ['reviewed', 'approved', 'approval_rejected', 'changes_requested'], true);
    }
}
