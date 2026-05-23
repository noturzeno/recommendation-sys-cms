<?php

namespace App\Console\Commands;

use App\Models\SystemLog;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup';

    protected $description = 'Backup the database as compressed .sql.gz and auto-delete backups older than 60 days';

    public function handle()
    {
        // Check if auto backup is enabled
        $autoBackup = SystemSetting::get('auto_backup', true);

        if (! $autoBackup) {
            $this->info('⏸️  Auto backup is disabled. Skipping backup...');

            // Log that backup was skipped
            SystemLog::create([
                'level' => 'info',
                'message' => 'Database backup skipped - auto backup is disabled',
                'source' => 'system',
                'context' => [
                    'reason' => 'auto_backup setting is false',
                    'setting' => 'auto_backup',
                ],
            ]);

            return Command::SUCCESS;
        }

        $db = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');

        $filename = "backup-{$db}-".Carbon::now()->format('Y-m-d_H-i-s').'.sql.gz';
        $storagePath = storage_path('app/backups');

        if (! is_dir($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $filePath = $storagePath.'/'.$filename;

        // Run mysqldump + gzip compression
        $command = "mysqldump -h{$host} -P{$port} -u{$user} -p{$pass} {$db} | gzip > {$filePath}";
        $returnVar = null;
        $output = null;
        exec($command, $output, $returnVar);

        if ($returnVar === 0) {
            $fileSize = File::exists($filePath) ? File::size($filePath) : 0;
            $fileSizeFormatted = $this->formatBytes($fileSize);

            $this->info("✅ Compressed backup created: {$filePath}");

            // Log successful backup to system logs
            SystemLog::create([
                'level' => 'info',
                'message' => 'Database backup completed successfully.',
                'source' => 'system',
                'context' => [
                    'database' => $db,
                    'filename' => $filename,
                    'file_path' => $filePath,
                    'file_size' => $fileSize,
                    'file_size_formatted' => $fileSizeFormatted,
                ],
            ]);
        } else {
            $this->error('❌ Database backup failed!');

            // Log failed backup to system logs
            SystemLog::create([
                'level' => 'error',
                'message' => "Database backup failed for database: {$db}",
                'source' => 'system',
                'context' => [
                    'database' => $db,
                    'host' => $host,
                    'port' => $port,
                    'error_output' => $output ?? [],
                ],
            ]);
        }

        // 🔥 Auto-delete backups older than 60 days
        $files = File::files($storagePath);
        $deletedCount = 0;

        foreach ($files as $file) {
            $lastModified = Carbon::createFromTimestamp(File::lastModified($file));

            if ($lastModified->lt(Carbon::now()->subDays(60))) {
                File::delete($file);
                $this->info('🗑️ Deleted old backup: '.$file->getFilename());
                $deletedCount++;
            }
        }

        // Log cleanup activity if any backups were deleted
        if ($deletedCount > 0) {
            SystemLog::create([
                'level' => 'info',
                'message' => "Cleaned up {$deletedCount} old database backup(s) (older than 60 days)",
                'source' => 'system',
                'context' => [
                    'deleted_count' => $deletedCount,
                    'retention_days' => 60,
                ],
            ]);
        }

        return Command::SUCCESS;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }
}
