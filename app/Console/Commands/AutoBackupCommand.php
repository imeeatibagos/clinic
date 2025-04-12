<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BackupSuccessNotification;

class AutoBackupCommand extends Command
{
    protected $signature = 'backup:auto';
    protected $description = 'Run automated backup with internet check';

    public function handle()
    {
        if (!$this->isOnline()) {
            $this->error('No internet connection - backup skipped');
            Log::warning('Backup skipped - no internet');
            return 0;
        }

        try {
            // Test Dropbox connection
            Storage::disk('dropbox')->put('connection_test.txt', now()->toDateTimeString());
            
            // Run backup
            $this->call('backup:run');
            
            
            Log::info('Auto-backup completed');

            return 0;
            
        } catch (\Exception $e) {
            Log::error('Auto-backup failed: '.$e->getMessage());
            $this->error('Backup failed: '.$e->getMessage());
            return 1;
        }
    }

    protected function isOnline($timeout = 3): bool
    {
        try {
            return (bool) file_get_contents(
                'https://www.google.com', 
                false, 
                stream_context_create(['http' => ['timeout' => $timeout]])
            );
        } catch (\Exception $e) {
            return false;
        }
    }
}