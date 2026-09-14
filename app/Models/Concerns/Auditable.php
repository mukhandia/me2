<?php

namespace App\Models\Concerns;

use App\Support\AuditLogger;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model): void {
            static::writeAudit($model, 'created', null, static::auditablePayload($model));
        });

        static::updated(function (Model $model): void {
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            if ($changes === []) {
                return;
            }

            $old = [];
            foreach (array_keys($changes) as $key) {
                $old[$key] = $model->getOriginal($key);
            }

            static::writeAudit($model, 'updated', $old, $changes);
        });

        static::deleted(function (Model $model): void {
            static::writeAudit($model, 'deleted', static::auditablePayload($model), null);
        });
    }

    /**
     * @return list<string>
     */
    public function auditExclude(): array
    {
        return ['password', 'remember_token'];
    }

    /**
     * @return array<string, mixed>
     */
    protected static function auditablePayload(Model $model): array
    {
        $attributes = $model->attributesToArray();
        $exclude = method_exists($model, 'auditExclude')
            ? $model->auditExclude()
            : ['password', 'remember_token'];

        foreach ($exclude as $key) {
            unset($attributes[$key]);
        }

        return $attributes;
    }

    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    protected static function writeAudit(Model $model, string $event, ?array $oldValues, ?array $newValues): void
    {
        app(AuditLogger::class)->modelEvent($model, $event, $oldValues, $newValues);
    }
}
