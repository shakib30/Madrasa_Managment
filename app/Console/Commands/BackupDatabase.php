<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use App\Helpers\GoogleDriveHelper;

class BackupDatabase extends Command
{
    protected $signature = 'backup:run {--force : Force backup even if disabled in settings}';
    protected $description = 'Backup Database and Important Files based on settings';

    public function handle()
    {
        $isActive = Setting::get('backup_active', '1');
        if (!$this->option('force') && $isActive != '1') {
            $this->info('Automatic backup is disabled in settings. Skipping.');
            return Command::SUCCESS;
        }

        $this->info('Starting Backup Process...');

        $date = now()->format('Y-m-d_H-i-s');
        $sqlFile = storage_path("app/db_backup_{$date}.sql");
        $zipFile = storage_path("app/full_backup_{$date}.zip");

        try {
            // Apply Dynamic SMTP Settings
            $this->applyMailSettings();
            $this->info('SMTP settings applied.');
            // 1. Database Dump
            $dbName = env('DB_DATABASE');
            $dbUser = env('DB_USERNAME');
            $dbPass = env('DB_PASSWORD');
            $passwordPart = $dbPass ? "-p\"{$dbPass}\"" : "";
            $command = "mysqldump -u {$dbUser} {$passwordPart} {$dbName} > \"{$sqlFile}\"";
            exec($command, $output, $returnVar);

            if (!file_exists($sqlFile)) {
                $command = "C:\\xampp\\mysql\\bin\\mysqldump -u {$dbUser} {$passwordPart} {$dbName} > \"{$sqlFile}\"";
                exec($command, $output, $returnVar);
            }

            if (!file_exists($sqlFile)) {
                $this->error("Database dump failed.");
                return Command::FAILURE;
            }
            $this->info("Database dumped.");

            // 2. ZIP Creation (Simplified)
            $backupType = Setting::get('backup_type', 'both');
            $finalFile = $sqlFile;

            if ($backupType === 'files' || $backupType === 'both') {
                $zip = new \ZipArchive();
                if ($zip->open($zipFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
                    $zip->addFile($sqlFile, "database.sql");

                    $storagePath = storage_path('app/public');
                    if (file_exists($storagePath)) {
                        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($storagePath), \RecursiveIteratorIterator::LEAVES_ONLY);
                        foreach ($files as $name => $file) {
                            if (!$file->isDir()) {
                                $filePath = $file->getRealPath();
                                // Store relative to storage/app/public
                                $relativePath = 'files/' . substr($filePath, strlen($storagePath) + 1);
                                $zip->addFile($filePath, $relativePath);
                            }
                        }
                    }
                    $zip->close();
                }

                if (file_exists($zipFile)) {
                    $finalFile = $zipFile;
                    $this->info("ZIP created.");
                } else {
                    $this->warn("ZIP creation failed, using SQL only.");
                }
            }

            // 3. Dispatch
            $destData = Setting::get('backup_destinations', '["email"]');
            $this->info("Raw Destinations: " . $destData);
            $destinations = json_decode($destData, true) ?: ["email"];

            $hasFailures = false;
            foreach ($destinations as $dest) {
                $this->info("Starting dispatch to: " . $dest);
                if (!$this->dispatchFile($dest, $finalFile, basename($finalFile))) {
                    $hasFailures = true;
                }
                $this->info("Finished dispatch to: " . $dest);
            }

            if ($hasFailures) {
                $this->error("Backup completed with some failures.");
            }

            // 4. Cleanup
            if (file_exists($sqlFile))
                unlink($sqlFile);
            if (file_exists($zipFile) && $finalFile === $zipFile)
                unlink($zipFile);

            $this->info('Backup process finished' . ($hasFailures ? ' with errors.' : ' successfully.'));
            return $hasFailures ? Command::FAILURE : Command::SUCCESS;

        } catch (\Throwable $e) {
            $this->error('Fatal Backup Error: ' . $e->getMessage());
            Log::error('Backup Command Failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    protected function dispatchFile($dest, $path, $name)
    {
        if ($dest === 'email') {
            $email = Setting::get('backup_email') ?: (Setting::get('email') ?: config('mail.from.address'));
            $this->info("Sending email to $email...");
            $fromAddress = Setting::get('email') ?: config('mail.from.address');
            $fromName = Setting::get('site_name_en') ?: (Setting::get('site_name') ?: config('mail.from.name'));

            $settings = [
                'site_name' => Setting::get('site_name'),
                'backup_type' => Setting::get('backup_type', 'both')
            ];

            try {
                Mail::send('emails.system_backup', ['fileName' => $name, 'settings' => $settings], function ($message) use ($email, $path, $name, $fromAddress, $fromName) {
                    $message->to($email)
                        ->from($fromAddress, $fromName)
                        ->subject("System Backup - $name")
                        ->attach($path);
                });
                $this->info("Emailed to $email");
                return true;
            } catch (\Throwable $e) {
                $this->error("Email failed to $email: " . $e->getMessage());
                Log::error("Email dispatch failed", ['error' => $e->getMessage()]);
                return false;
            }
        } elseif ($dest === 'google_drive') {
            $this->info("Uploading to Google Drive...");
            $res = GoogleDriveHelper::upload($path, $name);
            if ($res['success']) {
                $fileId = $res['data']['id'] ?? 'N/A';
                $this->info("Uploaded to GD successfully. File ID: " . $fileId);
                Log::info("GD Upload success", ['file_id' => $fileId, 'name' => $name]);
                return true;
            } else {
                $this->error("GD Failed: " . $res['message']);
                Log::error("Google Drive upload failed", ['message' => $res['message']]);
                return false;
            }
        }
        return true;
    }

    protected function applyMailSettings()
    {
        $host = Setting::get('smtp_host');
        $port = Setting::get('smtp_port');
        $username = Setting::get('smtp_username');
        $password = Setting::get('smtp_password');
        $encryption = Setting::get('smtp_encryption', 'tls'); // Add this if not in DB, default to tls
        $fromAddress = Setting::get('email');
        $fromName = Setting::get('site_name');

        if ($host && $username && $password) {
            Config::set('mail.mailers.smtp.host', $host);
            Config::set('mail.mailers.smtp.port', $port);
            Config::set('mail.mailers.smtp.username', $username);
            Config::set('mail.mailers.smtp.password', $password);
            Config::set('mail.mailers.smtp.encryption', $encryption);
            Config::set('mail.from.address', $fromAddress);
            Config::set('mail.from.name', $fromName);

            // Reset mailer to apply new config
            if (app() instanceof \Illuminate\Foundation\Application) {
                app()->forgetInstance('mailer');
            }
            \Illuminate\Support\Facades\Facade::clearResolvedInstance('mailer');
            \Illuminate\Support\Facades\Mail::purge('smtp');

            Log::info("Backup command updated SMTP config: Host=$host, User=$username");
            $this->info("SMTP host set to: $host");
        } else {
            $currentHost = config('mail.mailers.smtp.host');
            $this->warn("SMTP credentials incomplete in settings. Using system default: $currentHost");
        }
    }
}
