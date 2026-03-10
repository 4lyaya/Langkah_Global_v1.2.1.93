<?php

declare(strict_types=1);

namespace App\Console;

use App\Console\Commands\ProjectServeCommand;
use App\Console\Commands\ProjectSetupCommand;
use App\Console\Commands\MakeDomainCommand;
use App\Console\Commands\ClearExpiredNotificationsCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

final class Kernel extends ConsoleKernel
{
    protected $commands = [
        ProjectServeCommand::class,
        ProjectSetupCommand::class,
        MakeDomainCommand::class,
        ClearExpiredNotificationsCommand::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('notifications:clear-expired')->daily();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
