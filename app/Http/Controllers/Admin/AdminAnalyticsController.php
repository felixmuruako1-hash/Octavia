<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Analytics\Models\DailyCourseStatistic;
use App\Domain\Analytics\Models\DailyLearningStatistic;
use App\Domain\Analytics\Models\DailyRevenueStatistic;
use App\Domain\Analytics\Models\DailyUserStatistic;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class AdminAnalyticsController extends Controller
{
    /**
     * Every number on this page comes from the daily_* aggregate
     * tables — never a live query over users/courses/payments
     * (prompt.md §31).
     */
    public function index(): View
    {
        $since = Carbon::today()->subDays(30)->toDateString();

        return view('admin.analytics.index', [
            'userStats' => DailyUserStatistic::where('date', '>=', $since)->orderBy('date')->get(),
            'courseStats' => DailyCourseStatistic::where('date', '>=', $since)->orderBy('date')->get(),
            'learningStats' => DailyLearningStatistic::where('date', '>=', $since)->orderBy('date')->get(),
            'revenueStats' => DailyRevenueStatistic::where('date', '>=', $since)->orderBy('date')->get(),
        ]);
    }
}
