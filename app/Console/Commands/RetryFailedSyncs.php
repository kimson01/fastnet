<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RetryFailedSyncs extends Command
{
    protected $signature =
        'fastnet:retry-failed-syncs';

    protected $description =
        'Retry failed FastNet synchronizations';

    public function handle()
    {
        $this->info(
            'Retry process started.'
        );

        return Command::SUCCESS;
    }
}