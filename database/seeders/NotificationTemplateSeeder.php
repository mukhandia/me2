<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use App\Notifications\Comic\ComicNoticeType;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ComicNoticeType::ordered() as $type) {
            NotificationTemplate::query()->updateOrCreate(
                ['key' => $type->value],
                [
                    'name' => $type->label(),
                    'subject' => '{{title}}',
                    'body' => "{{body}}\n\n{{url}}",
                ],
            );
        }
    }
}
