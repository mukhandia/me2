<?php

namespace App\Geography\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['hub_id', 'author_user_id', 'title', 'period', 'body'])]
class HubReport extends Model
{
    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }
}
