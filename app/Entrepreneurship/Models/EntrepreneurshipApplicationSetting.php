<?php

namespace App\Entrepreneurship\Models;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use Illuminate\Database\Eloquent\Model;

class EntrepreneurshipApplicationSetting extends Model
{
    protected $table = 'entrepreneurship_application_settings';

    protected $fillable = [
        'config',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function current(): array
    {
        $row = static::query()->latest('id')->first();

        return array_merge(
            ApplicationFieldCatalog::defaultSettings(),
            is_array($row?->config) ? $row->config : [],
        );
    }
}
