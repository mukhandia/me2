<?php

namespace App\Resources\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slugs
{
    /**
     * @param  class-string<Model>  $model
     */
    public static function unique(string $model, string $name, string $column = 'slug'): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $suffix = 2;

        while ($model::query()->where($column, $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
