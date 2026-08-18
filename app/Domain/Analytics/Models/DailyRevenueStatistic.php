<?php

namespace App\Domain\Analytics\Models;

use Illuminate\Database\Eloquent\Model;

class DailyRevenueStatistic extends Model
{
    protected $fillable = ['date', 'gross_revenue_cents', 'successful_payments', 'failed_payments'];
}
