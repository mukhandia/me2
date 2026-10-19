<?php

namespace App\Communication;

use Illuminate\Support\Facades\Schema;

final class HubLocator
{
    /**
     * @return class-string|null
     */
    public static function model(): ?string
    {
        foreach ([
            'App\\Geography\\Models\\Hub',
            'App\\Models\\Hub',
            'App\\Models\\Hubs\\Hub',
            'App\\Models\\Geography\\Hub',
            'App\\Models\\Content\\Hub',
        ] as $class) {
            if (class_exists($class)) {
                return $class;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function idRules(): array
    {
        $rules = ['nullable', 'integer'];
        $model = self::model();

        if ($model === null) {
            return $rules;
        }

        $instance = new $model;
        $table = $instance->getTable();

        if (Schema::hasTable($table)) {
            $rules[] = 'exists:'.$table.',id';
        }

        return $rules;
    }
}
