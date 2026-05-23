<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class OptimizeApplication extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:optimize {--migrate : Run database migrations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize the application by running multiple commands';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Check if the migrate flag is set
        if ($this->option('migrate')) {
            $this->info('Running database migrations...');
            $this->call('migrate');
        }

        // Run optimization commands
        $this->info('Optimizing application...');
        $this->call('optimize');

        $this->info('Caching views...');
        $this->call('view:cache');

        $this->info('Caching translation routes...');
        $this->call('route:trans:cache');

        $this->info('Clearing cache...');
        $this->call('cache:clear');

        $this->info('Clearing route cache...');
        $this->call('route:clear');

        $this->info('Clearing config cache...');
        $this->call('config:clear');

        $this->info('Application optimization completed successfully!');

        return Command::SUCCESS;
    }
}
