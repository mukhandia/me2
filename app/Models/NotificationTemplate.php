<?php

namespace App\Models;

use App\Notifications\Comic\ComicNoticeType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'name', 'subject', 'body'])]
class NotificationTemplate extends Model
{
    protected $table = 'notification_templates';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'key' => ComicNoticeType::class,
        ];
    }
}
