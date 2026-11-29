<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // پردازش وظایف تکرارشونده: هر شب ساعت ۰۰:۰۵ نسخه بعدی وظایف
        // تکرارشوندهٔ انجام‌شده ساخته می‌شود.
        $schedule->command('tasks:generate-recurring')->dailyAt('00:05');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
