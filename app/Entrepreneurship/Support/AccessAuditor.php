<?php

namespace App\Entrepreneurship\Support;

use App\Entrepreneurship\Models\EntrepreneurshipAccessLog;
use Illuminate\Database\Eloquent\Model;

final class AccessAuditor
{
    public static function log(Model $subject, string $action, ?int $userId = null, ?string $ip = null): void
    {
        EntrepreneurshipAccessLog::query()->create([
            'user_id' => $userId ?? auth()->id(),
            'subject_type' => $subject::class,
            'subject_id' => $subject->getKey(),
            'action' => $action,
            'ip' => $ip ?? request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
