<?php

namespace App\Console\Commands;

use App\Communication\PublishDueContent;
use Illuminate\Console\Command;

class PublishDueContentCommand extends Command
{
    protected $signature = 'communication:publish-due';

    protected $description = 'Publish communication content whose scheduled date has arrived';

    public function handle(PublishDueContent $publisher): int
    {
        $count = $publisher->publishDue();

        $this->info(__('Published :count scheduled content items.', ['count' => $count]));

        return self::SUCCESS;
    }
}
