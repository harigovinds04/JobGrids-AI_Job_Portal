<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;

class ExpireJobsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobs:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan all active jobs and transition any with passed application deadlines to Expired status';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Checking for active jobs with passed deadlines...');

        $affected = Job::expireDeadlines();

        if ($affected > 0) {
            $this->info("Successfully expired {$affected} job(s) whose deadline has passed.");
        } else {
            $this->info('No active jobs with expired deadlines found.');
        }

        return self::SUCCESS;
    }
}
