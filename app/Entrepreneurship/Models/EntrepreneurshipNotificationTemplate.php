<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Model;

class EntrepreneurshipNotificationTemplate extends Model
{
    protected $table = 'entrepreneurship_notification_templates';

    protected $fillable = [
        'key',
        'subject',
        'body',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function render(string $key, array $vars): ?array
    {
        $template = static::query()->where('key', $key)->where('is_active', true)->first();

        if (! $template) {
            return null;
        }

        $replace = [];
        foreach ($vars as $name => $value) {
            $replace['{{'.$name.'}}'] = (string) $value;
        }

        return [
            'subject' => strtr($template->subject, $replace),
            'body' => strtr($template->body, $replace),
        ];
    }
}
