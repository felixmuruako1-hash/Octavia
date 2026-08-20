<?php

namespace App\Console\Commands;

use App\Domain\Payments\Actions\ExpireStaleSubscriptions;
use Illuminate\Console\Command;

class ExpireStaleSubscriptionsCommand extends Command
{
    protected $signature = 'subscriptions:expire-stale';

    protected $description = 'Mark subscriptions whose period lapsed more than a day ago as Expired.';

    public function handle(ExpireStaleSubscriptions $action): int
    {
        $count = $action->handle();

        $this->info("Expired {$count} stale subscription(s).");

        return self::SUCCESS;
    }
}
