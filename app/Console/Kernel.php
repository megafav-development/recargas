<?php

namespace App\Console;

use App\Console\Commands\AssignOrders;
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
        $schedule->command(AssignOrders::class)->everyMinute();
        $schedule->command('telescope:prune --hours=48')->daily();
        $schedule->command('backup:clean')->weekly();
        $schedule->command('backup:run')->weekly();
        $schedule->command('queue:prune-failed --hours=72')->daily();
        $schedule->command('users:verify-logged-in')->everyTenMinutes();
        $schedule->command('orders:notify-all')->everyTenMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
