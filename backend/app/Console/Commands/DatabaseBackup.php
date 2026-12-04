<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DatabaseBackup extends Command
{
    protected $signature = 'db:backup {--keep=14 : Number of recent backup files to retain}';

    protected $description = 'Create a timestamped mysqldump backup of the NIS HMS database and rotate old backups';

    public function handle(): int
    {
        $database = config('database.connections.mysql.database');
        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = config('database.connections.mysql.port', '3306');
        $username = config('database.connections.mysql.username', 'root');
        $password = (string) config('database.connections.mysql.password', '');

        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0750, true);
        }

        $mysqldump = File::exists('C:\\xampp\\mysql\\bin\\mysqldump.exe')
            ? 'C:\\xampp\\mysql\\bin\\mysqldump.exe'
            : 'mysqldump';

        $filename = sprintf('%s_%s.sql', $database, now()->format('Y-m-d_H-i-s'));
        $targetPath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $args = [
            escapeshellarg($mysqldump),
            '--single-transaction',
            '--routines',
            '--triggers',
            '-h', escapeshellarg($host),
            '-P', escapeshellarg((string) $port),
            '-u', escapeshellarg($username),
        ];

        if ($password !== '') {
            $args[] = '--password=' . escapeshellarg($password);
        }

        $args[] = escapeshellarg($database);
        $args[] = '--result-file=' . escapeshellarg($targetPath);

        $command = implode(' ', $args) . ' 2>&1';
        $output = [];
        $exitCode = 0;
        exec($command, $output, $exitCode);

        if ($exitCode !== 0 || !File::exists($targetPath) || File::size($targetPath) === 0) {
            $this->error('Database backup failed: ' . implode("\n", $output));
            return self::FAILURE;
        }

        $sizeKb = round(File::size($targetPath) / 1024, 1);
        $this->info("Backup created: {$targetPath} ({$sizeKb} KB)");

        // Rotate old backups, keeping the newest N files
        $keep = max(1, (int) $this->option('keep'));
        $files = collect(File::glob($backupDir . DIRECTORY_SEPARATOR . $database . '_*.sql'))
            ->sortDesc()
            ->values();

        foreach ($files->slice($keep) as $stale) {
            File::delete($stale);
        }

        return self::SUCCESS;
    }
}
