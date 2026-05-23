<?php

namespace App\Console\Commands;

use App\Models\SystemLog;
use Illuminate\Console\Command;

class CreateSystemLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:log 
                            {message : The log message}
                            {--level=info : Log level (info, warning, error)}
                            {--source=manual : Source of the log (git_pull, manual, system, cron)}
                            {--context= : Additional context data as JSON string}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a system log entry. Use this after operations like git pull to track system activities.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $message = $this->argument('message');
        $level = $this->option('level');
        $source = $this->option('source');
        $contextOption = $this->option('context');

        // Validate level
        if (! in_array($level, ['info', 'warning', 'error'])) {
            $this->error('Invalid level. Must be one of: info, warning, error');

            return 1;
        }

        // Parse context if provided
        $context = null;
        if ($contextOption) {
            $context = json_decode($contextOption, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error('Invalid JSON in context option: '.json_last_error_msg());

                return 1;
            }
        }

        try {
            $systemLog = SystemLog::create([
                'level' => $level,
                'message' => $message,
                'source' => $source,
                'context' => $context,
                'ip_address' => request()->ip() ?? null,
                'user_agent' => request()->userAgent() ?? 'Artisan Command',
            ]);

            $this->info('✓ System log created successfully!');
            $this->line("  Level: {$level}");
            $this->line("  Source: {$source}");
            $this->line("  Message: {$message}");
            $this->line("  ID: {$systemLog->id}");

            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to create system log: '.$e->getMessage());

            return 1;
        }
    }
}
