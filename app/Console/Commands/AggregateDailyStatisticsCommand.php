<?php

namespace App\Console\Commands;

use App\Domain\Analytics\Actions\AggregateDailyStatistics;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class AggregateDailyStatisticsCommand extends Command
{
    protected $signature = 'analytics:aggregate-daily {date? : Y-m-d, defaults to yesterday}';

    protected $description = 'Recompute the daily_* analytics aggregate tables for a given day.';

    public function handle(AggregateDailyStatistics $action): int
    {
        $date = $this->argument('date') ? Carbon::parse($this->argument('date')) : Carbon::yesterday();

        $action->handle($date);

        $this->info("Aggregated analytics for {$date->toDateString()}.");

        return self::SUCCESS;
    }
}
