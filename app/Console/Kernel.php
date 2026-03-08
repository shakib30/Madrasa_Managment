<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Run backup based on dynamic frequency setting
        $frequency = \App\Models\Setting::get('backup_frequency', 'daily');
        $backupCommand = $schedule->command('backup:run')->at('02:00');

        switch ($frequency) {
            case 'daily':
                $backupCommand->daily();
                break;
            case 'weekly':
                $backupCommand->weekly();
                break;
            case 'monthly':
                $backupCommand->monthly();
                break;
            case '6months':
                // Twice yearly (approximate)
                $backupCommand->cron('0 2 1 1,7 *');
                break;
            case 'yearly':
                $backupCommand->yearly();
                break;
            default:
                $backupCommand->daily();
        }

        // Generate missing invoices for the current month on the 1st at 1:00 AM
        $schedule->command('payments:generate-monthly')->monthlyOn(1, '01:00');

        // Notify students & guardians of overdue payments on 1st of each month at 8:00 AM
        $schedule->command('payments:notify-overdue')->monthlyOn(1, '08:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
