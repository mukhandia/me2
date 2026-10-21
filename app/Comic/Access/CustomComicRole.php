<?php

namespace App\Comic\Access;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CustomComicRole implements ComicAccessRole
{
    public function __construct(public string $value) {}

    public function label(): string
    {
        if (Schema::hasTable('comic_role_profiles')) {
            $label = DB::table('comic_role_profiles')->where('role_key', $this->value)->value('label');

            if (is_string($label) && $label !== '') {
                return $label;
            }
        }

        return Str::headline(str_replace('_', ' ', $this->value));
    }

    public function summary(): string
    {
        if (! Schema::hasTable('comic_role_profiles')) {
            return '';
        }

        return (string) (DB::table('comic_role_profiles')->where('role_key', $this->value)->value('summary') ?? '');
    }

    /**
     * @return list<string>
     */
    public function granted(): array
    {
        return app(ComicPermissionMap::class)->granted($this->value, []);
    }

    public function allows(string $permission): bool
    {
        return app(ComicPermissionMap::class)->allows($this->value, $permission, []);
    }

    public function isUnscoped(): bool
    {
        return false;
    }
}
