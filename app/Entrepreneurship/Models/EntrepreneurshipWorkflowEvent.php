<?php

namespace App\Entrepreneurship\Models;

use App\Entrepreneurship\Enums\ApplicationStage;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntrepreneurshipWorkflowEvent extends Model
{
    public $timestamps = false;

    protected $table = 'entrepreneurship_workflow_events';

    protected $fillable = [
        'application_id',
        'from_stage',
        'to_stage',
        'actor_id',
        'note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'from_stage' => ApplicationStage::class,
            'to_stage' => ApplicationStage::class,
            'created_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipApplication::class, 'application_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
