<?php

namespace App\Comic\Reporting;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportSettings
{
    public function __construct(
        public bool $enabled = true,
        public ?string $title = null,
    ) {}

    public static function for(ReportLevel $level): self
    {
        if (! Schema::hasTable('comic_report_settings')) {
            return new self;
        }

        $row = DB::table('comic_report_settings')->where('level', $level->value)->first();

        if ($row === null) {
            return new self;
        }

        return new self(
            enabled: (bool) $row->is_enabled,
            title: is_string($row->title) && $row->title !== '' ? $row->title : null,
        );
    }

    public static function enabled(ReportLevel $level): bool
    {
        return self::for($level)->enabled;
    }
}
