<?php

namespace App\Models\Communication\Concerns;

use App\Communication\HubLocator;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

trait ScopesCommunication
{
    public static function bootScopesCommunication(): void
    {
        $class = HubLocator::model();

        if ($class === null) {
            return;
        }

        static::resolveRelationUsing('hub', function (self $model) use ($class) {
            return $model->belongsTo($class, 'hub_id');
        });
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function forScope(Builder $query, ?int $churchId, ?int $hubId = null): void
    {
        if ($churchId !== null) {
            $query->where($query->getModel()->getTable().'.church_id', $churchId);

            return;
        }

        $query->whereNull($query->getModel()->getTable().'.church_id');

        if ($hubId !== null) {
            $query->where($query->getModel()->getTable().'.hub_id', $hubId);

            return;
        }

        $query->whereNull($query->getModel()->getTable().'.hub_id');
    }
}
