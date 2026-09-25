<?php

namespace App\Console\Commands;

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Services\CourseImportService;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use App\Support\Enums\UserRole;
use Illuminate\Console\Command;

/**
 * One-time (but safe to re-run) setup for Cohort 1: imports the track
 * courses (see TRACK_PRICING) plus the shared Cohort Career Toolkit course
 * from database/cohort-curriculum/*.json through the same CourseImportService
 * every admin-uploaded course import goes through, then creates the Cohort
 * row, attaches the track courses with their per-track price, and seeds
 * a placeholder weekly live class for each week of each track.
 */
class SeedCohortCurriculumCommand extends Command
{
    protected $signature = 'cohorts:seed-curriculum';

    protected $description = 'Import Cohort 1\'s curriculum JSON files and create the Cohort, its course pricing, and its weekly sessions.';

    /**
     * Filename (under database/cohort-curriculum/) => price in NGN kobo for
     * unlocking weeks 3-6 of that track. The Career Toolkit course has no
     * entry here — it isn't individually priced or pickable; every student
     * gets it automatically alongside their picked track.
     */
    private const TRACK_PRICING = [
        'frontend-forge.json' => 4_500_000,
        'backend-engine-room.json' => 5_000_000,
        'laptop-doctor.json' => 4_000_000,
        'phone-fix-pro.json' => 3_500_000,
        'inbox-income.json' => 3_000_000,
        'ai-content-studio.json' => 3_500_000,
        'channel-on-autopilot.json' => 3_500_000,
        'cyber-shield.json' => 5_500_000,
        'network-navigator.json' => 4_000_000,
        'it-support-pro.json' => 3_000_000,
        'ui-ux-design.json' => 4_000_000,
        'graphic-design.json' => 3_500_000,
    ];

    private const TOOLKIT_FILENAME = 'cohort-career-toolkit.json';

    public function handle(CourseImportService $importer): int
    {
        $admin = User::role(UserRole::Administrator->value)->first();

        if (! $admin) {
            $this->error('No administrator user exists yet — create one before seeding cohort curriculum.');

            return self::FAILURE;
        }

        $directory = database_path('cohort-curriculum');
        $filenames = [...array_keys(self::TRACK_PRICING), self::TOOLKIT_FILENAME];
        $courses = [];

        foreach ($filenames as $filename) {
            $path = $directory.DIRECTORY_SEPARATOR.$filename;

            if (! is_file($path)) {
                $this->warn("Skipping missing curriculum file: {$filename}");

                continue;
            }

            $data = json_decode(file_get_contents($path), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error("Invalid JSON in {$filename}: ".json_last_error_msg());

                continue;
            }

            $existing = Course::where('title', $data['course']['title'])->first();
            $course = $existing ?? $importer->import($data, $admin);

            $courses[$filename] = $course;

            $this->info(($existing ? 'Already imported: ' : 'Imported: ').$course->title);
        }

        $cohort = Cohort::firstOrCreate(
            ['slug' => 'cohort-1'],
            [
                'title' => 'Cohort 1',
                'description' => 'A 6-week freemium program: two free weeks in your chosen track, then four paid weeks with weekly live classes, a certificate, CV/resume coaching, and internship-referral eligibility for top performers.',
                'status' => PublishStatus::Published,
                'starts_at' => now()->startOfDay(),
                'ends_at' => now()->startOfDay()->addWeeks(6),
                'free_weeks' => 2,
                'created_by' => $admin->id,
            ]
        );

        $order = 0;

        foreach (self::TRACK_PRICING as $filename => $priceCents) {
            $course = $courses[$filename] ?? null;

            if (! $course) {
                continue;
            }

            $cohort->courses()->syncWithoutDetaching([
                $course->id => ['price_cents' => $priceCents, 'currency' => 'NGN', 'order' => $order++],
            ]);

            for ($week = 1; $week <= 6; $week++) {
                $cohort->sessions()->firstOrCreate(
                    ['course_id' => $course->id, 'week_number' => $week],
                    [
                        'title' => "Week {$week} Live Class: {$course->title}",
                        'scheduled_at' => $cohort->starts_at->copy()->addWeeks($week - 1)->addDays(2)->setTime(17, 0),
                        'duration_minutes' => 60,
                        'meeting_url' => null,
                    ]
                );
            }
        }

        $this->info("Cohort '{$cohort->title}' is ready with ".count(self::TRACK_PRICING).' tracks and 6 weekly sessions each. Set each session\'s meeting_url from the admin area before it goes live.');

        return self::SUCCESS;
    }
}
