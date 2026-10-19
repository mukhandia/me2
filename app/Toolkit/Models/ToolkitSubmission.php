<?php

namespace App\Toolkit\Models;

use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['toolkit_item_id', 'church_id', 'user_id', 'answers', 'status'])]
class ToolkitSubmission extends Model
{
    protected $attributes = [
        'status' => 'draft',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answers' => 'array',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ToolkitItem::class, 'toolkit_item_id');
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
