<?php

namespace Database\Seeders;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\CourseTag;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Models\User;
use App\Support\Enums\UserRole;
use Illuminate\Database\Seeder;

class CoursesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = CourseCategory::factory()->count(4)->create();
        $tags = CourseTag::factory()->count(10)->create();
        $instructors = User::role(UserRole::Instructor->value)->get();
        $learners = User::role(UserRole::Learner->value)->get();

        $courses = collect();

        foreach (range(1, 8) as $i) {
            $course = Course::factory()->create([
                'category_id' => $categories->random()->id,
                'created_by' => $instructors->random()->id,
            ]);

            $course->tags()->attach($tags->random(fake()->numberBetween(1, 4))->pluck('id'));

            foreach (range(1, fake()->numberBetween(3, 4)) as $moduleOrder) {
                $module = CourseModule::factory()->create([
                    'course_id' => $course->id,
                    'order' => $moduleOrder,
                ]);

                foreach (range(1, fake()->numberBetween(3, 5)) as $lessonOrder) {
                    Lesson::factory()->create([
                        'course_module_id' => $module->id,
                        'course_id' => $course->id,
                        'order' => $lessonOrder,
                        'is_preview' => $moduleOrder === 1 && $lessonOrder === 1,
                    ]);
                }
            }

            $courses->push($course);
        }

        // Chain the first three courses as a prerequisite sequence so the
        // enrollment-gating logic in EnrollUserInCourse has something real
        // to enforce.
        $courses->get(1)?->prerequisites()->attach($courses->get(0)->id);
        $courses->get(2)?->prerequisites()->attach($courses->get(1)->id);

        $enroll = app(EnrollUserInCourse::class);
        $complete = app(RecordLessonCompletion::class);

        foreach ($learners->random(min(15, $learners->count())) as $learner) {
            foreach ($courses->random(fake()->numberBetween(1, 3)) as $course) {
                try {
                    $enroll->handle($learner, $course);
                } catch (\RuntimeException) {
                    continue;
                }

                $lessons = $course->lessons()->inRandomOrder()->limit(fake()->numberBetween(0, 6))->get();

                foreach ($lessons as $lesson) {
                    $complete->handle($learner, $lesson);
                }
            }
        }

        // Guarantee at least one fully-completed course so the demo
        // account has a real certificate to look at rather than relying
        // on the random completion counts above happening to reach 100%.
        $graduate = $learners->first();
        $completedCourse = $courses->first();

        try {
            $enroll->handle($graduate, $completedCourse);
            foreach ($completedCourse->lessons as $lesson) {
                $complete->handle($graduate, $lesson);
            }
        } catch (\RuntimeException) {
            // Course had prerequisites this learner hasn't met; skip.
        }

        $this->command?->info("Courses seeded: {$courses->count()} courses across {$categories->count()} categories.");
    }
}
