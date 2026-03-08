<?php

namespace Tests\Manual;

use App\Console\Commands\BackupDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use App\Models\Setting;

/**
 * Run this test via: php artisan tinker
 * Copy-paste the logic or use a custom command to trigger it.
 */
class BackupTest
{
    public static function run()
    {
        echo "Starting Backup Verification...\n";

        // Test 1: Generate SQL Only
        Setting::set('backup_type', 'sql');
        Setting::set('backup_destinations', json_encode(['email']));
        Artisan::call('backup:run', ['--force' => true]);
        echo "SQL Only Backup Triggered. Check logs/email.\n";

        // Test 2: Generate Files Only
        Setting::set('backup_type', 'files');
        Artisan::call('backup:run', ['--force' => true]);
        echo "Files Only Backup Triggered. Check logs/email.\n";

        // Test 3: Generate Both
        Setting::set('backup_type', 'both');
        Artisan::call('backup:run', ['--force' => true]);
        echo "Full Backup Triggered. Check logs/email.\n";

        echo "Verification script finished.\n";
    }
}
