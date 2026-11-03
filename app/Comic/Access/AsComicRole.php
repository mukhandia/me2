<?php

namespace App\Comic\Access;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * @implements CastsAttributes<ComicRole|CustomComicRole|null, ComicRole|CustomComicRole|string|null>
 */
class AsComicRole implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ComicRole|CustomComicRole|null
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        return ComicRole::tryFrom($value) ?? new CustomComicRole($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value instanceof ComicRole || $value instanceof CustomComicRole) {
            return $value->value;
        }

        if ($value === null || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
