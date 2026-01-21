<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    // Artisan commands
    protected $commands = [
        //
    ];

    // Command schedule
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();
    }

    // Register commands
    protected function commands(): void
    {
        $this->load(app_path('Console/Commands'));

        require base_path('routes/console.php');
    }
}
