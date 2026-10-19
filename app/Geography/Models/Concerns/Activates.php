<?php

namespace App\Geography\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait Activates
{
    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->getTable().'.is_active', true);
    }
}
