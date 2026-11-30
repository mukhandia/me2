<?php

namespace App\Entrepreneurship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntrepreneurshipAccessLog extends Model
{
    public $timestamps = false;

    protected $table = 'entrepreneurship_access_logs';

    protected $fillable = [
        'user_id',
        'subject_type',
        'subject_id',
        'action',
        'ip',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
