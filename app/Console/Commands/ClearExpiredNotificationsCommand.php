<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domains\Notification\Models\Notification;
use Illuminate\Console\Command;

final class ClearExpiredNotificationsCommand extends Command
{
    protected $signature   = 'notifications:clear-expired {--days=30 : Delete notifications older than this many days}';
    protected $description = 'Clear notifications older than the specified number of days';

    public function handle(): int
    {
        $days    = (int) $this->option('days');
        $deleted = Notification::where('created_at', '<', now()->subDays($days))->delete();

        $this->info("Deleted {$deleted} expired notification(s) older than {$days} days.");
        return Command::SUCCESS;
    }
}
