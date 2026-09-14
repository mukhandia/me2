<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    public function record(
        ?User $user,
        string $action,
        string $result = 'success',
        ?string $event = null,
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): AuditLog {
        return AuditLog::query()->create([
            'user_id' => $user?->id,
            'actor_name' => $user?->name ?? 'System',
            'action' => $action,
            'result' => $result,
            'event' => $event,
            'auditable_type' => $auditable ? $auditable::class : null,
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public function modelEvent(Model $model, string $event, ?array $oldValues, ?array $newValues): AuditLog
    {
        $user = Auth::user();
        $actor = $user instanceof User ? $user : null;
        $label = class_basename($model);
        $key = $model->getKey();

        return $this->record(
            $actor,
            ucfirst($event)." {$label} #{$key}",
            'success',
            $event,
            $model,
            $oldValues,
            $newValues,
        );
    }
}
