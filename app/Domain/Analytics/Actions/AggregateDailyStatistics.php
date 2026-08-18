<?php

namespace App\Domain\Analytics\Actions;

use App\Domain\Analytics\Models\DailyCourseStatistic;
use App\Domain\Analytics\Models\DailyLearningStatistic;
use App\Domain\Analytics\Models\DailyRevenueStatistic;
use App\Domain\Analytics\Models\DailyUserStatistic;
use App\Support\Enums\PublishStatus;
use App\Support\Enums\UserRole;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * The only place these four daily_* tables are ever written. Runs from
 * the scheduler (see routes/console.php), never from a request —
 * exactly the "heavy analytics runs through scheduled jobs, admin
 * dashboard only reads aggregated data" split prompt.md §31 asks for.
 */
class AggregateDailyStatistics
{
    public function handle(CarbonInterface $date): void
    {
        $start = $date->copy()->startOfDay();
        $end = $date->copy()->endOfDay();

        DailyUserStatistic::updateOrCreate(['date' => $date->toDateString()], [
            'new_users' => DB::table('users')->whereBetween('created_at', [$start, $end])->count(),
            'active_users' => DB::table('users')->whereBetween('last_active_at', [$start, $end])->count(),
            'total_users' => DB::table('users')->count(),
            'new_learners' => DB::table('users')
                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->where('roles.name', UserRole::Learner->value)
                ->whereBetween('users.created_at', [$start, $end])
                ->count(),
            'new_mentors' => DB::table('users')
                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->where('roles.name', UserRole::Mentor->value)
                ->whereBetween('users.created_at', [$start, $end])
                ->count(),
        ]);

        DailyCourseStatistic::updateOrCreate(['date' => $date->toDateString()], [
            'new_enrollments' => DB::table('course_enrollments')->whereBetween('enrolled_at', [$start, $end])->count(),
            'total_enrollments' => DB::table('course_enrollments')->count(),
            'completions' => DB::table('course_enrollments')->whereBetween('completed_at', [$start, $end])->count(),
            'published_courses' => DB::table('courses')->where('status', PublishStatus::Published->value)->count(),
            'average_progress_percentage' => DB::table('course_progress')->avg('progress_percentage') ?? 0,
        ]);

        DailyLearningStatistic::updateOrCreate(['date' => $date->toDateString()], [
            'lessons_completed' => DB::table('lesson_progress')->where('status', 'completed')->whereBetween('completed_at', [$start, $end])->count(),
            'quizzes_attempted' => DB::table('quiz_attempts')->whereBetween('started_at', [$start, $end])->count(),
            'assignments_submitted' => DB::table('assignment_submissions')->whereBetween('submitted_at', [$start, $end])->count(),
            'code_submissions' => DB::table('code_submissions')->whereBetween('created_at', [$start, $end])->count(),
            'mentor_sessions_held' => DB::table('mentor_sessions')->where('status', 'completed')->whereBetween('scheduled_at', [$start, $end])->count(),
        ]);

        DailyRevenueStatistic::updateOrCreate(['date' => $date->toDateString()], [
            'gross_revenue_cents' => DB::table('payments')->where('status', 'success')->whereBetween('paid_at', [$start, $end])->sum('amount_cents'),
            'successful_payments' => DB::table('payments')->where('status', 'success')->whereBetween('paid_at', [$start, $end])->count(),
            'failed_payments' => DB::table('payments')->where('status', 'failed')->whereBetween('updated_at', [$start, $end])->count(),
        ]);
    }
}
