<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntrepreneurshipApplicationAttachment extends Model
{
    protected $table = 'entrepreneurship_application_attachments';

    protected $fillable = [
        'application_id',
        'disk',
        'path',
        'original_name',
        'mime',
        'size',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(EntrepreneurshipApplication::class, 'application_id');
    }
}
