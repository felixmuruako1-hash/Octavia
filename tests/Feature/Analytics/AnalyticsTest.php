<?php

use App\Domain\Analytics\Actions\AggregateDailyStatistics;
use App\Domain\Analytics\Models\DailyCourseStatistic;
use App\Domain\Analytics\Models\DailyUserStatistic;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Support\Carbon;

test('aggregating a day produces correct user and course counts', function () {
    $today = Carbon::today();

    User::factory()->learner()->create(['created_at' => $today]);
    User::factory()->learner()->create(['created_at' => $today]);
    User::factory()->mentor()->create(['created_at' => $today->copy()->subDays(5)]);

    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => $today]);
    $learner = User::factory()->learner()->create(['created_at' => $today->copy()->subDays(10)]);
    app(EnrollUserInCourse::class)->handle($learner, $course);

    app(AggregateDailyStatistics::class)->handle($today);

    $userStats = DailyUserStatistic::where('date', $today->toDateString())->first();
    $courseStats = DailyCourseStatistic::where('date', $today->toDateString())->first();

    expect($userStats->new_learners)->toBe(2)
        ->and($courseStats->new_enrollments)->toBe(1)
        ->and($courseStats->published_courses)->toBe(1);
});

test('running the aggregation command twice for the same day updates rather than duplicates', function () {
    $this->artisan('analytics:aggregate-daily', ['date' => '2026-01-01'])->assertSuccessful();
    $this->artisan('analytics:aggregate-daily', ['date' => '2026-01-01'])->assertSuccessful();

    expect(DailyUserStatistic::where('date', '2026-01-01')->count())->toBe(1);
});
