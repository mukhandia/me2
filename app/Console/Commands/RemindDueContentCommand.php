<?php

namespace App\Console\Commands;

use App\Communication\RemindDueContent;
use Illuminate\Console\Command;

class RemindDueContentCommand extends Command
{
    protected $signature = 'communication:remind-due';

    protected $description = 'Remind communication teams about content scheduled to publish within a day';

    public function handle(RemindDueContent $reminders): int
    {
        $count = $reminders->remindDue();

        $this->info(__('Sent :count content schedule reminders.', ['count' => $count]));

        return self::SUCCESS;
    }
}
