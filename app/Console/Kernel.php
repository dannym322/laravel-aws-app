<?php

namespace App\Console;

use App\Console\Commands\GenerateTicketsCommand;
use App\Console\Commands\ProcessTicketsCommand;
use App\Console\Commands\SendTicketRemindersCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * @codeCoverageIgnore
 */
class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command(GenerateTicketsCommand::class)
            ->everyMinute()
            ->sendOutputTo(storage_path('logs/generate_tickets.log'));

        $schedule->command(ProcessTicketsCommand::class)
            ->everyFiveMinutes()
            ->sendOutputTo(storage_path('logs/process_tickets.log'));

        $schedule->command(SendTicketRemindersCommand::class)
            ->dailyAt('08:00')
            ->sendOutputTo(storage_path('logs/process_tickets.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
