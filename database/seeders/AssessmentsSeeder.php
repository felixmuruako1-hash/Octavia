<?php

namespace Database\Seeders;

use App\Domain\Assessments\Actions\StartQuizAttempt;
use App\Domain\Assessments\Actions\SubmitQuizAttempt;
use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assessments\Models\QuizQuestion;
use App\Domain\Assignments\Actions\SubmitAssignment;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Courses\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class AssessmentsSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::all();
        $startQuiz = app(StartQuizAttempt::class);
        $submitQuiz = app(SubmitQuizAttempt::class);
        $submitAssignment = app(SubmitAssignment::class);

        foreach ($courses as $course) {
            $quiz = Quiz::factory()->create(['course_id' => $course->id, 'title' => $course->title.' knowledge check']);

            foreach (range(1, 4) as $i) {
                $question = QuizQuestion::factory()->create(['quiz_id' => $quiz->id, 'order' => $i]);
                $correctIndex = fake()->numberBetween(0, 2);

                foreach (range(0, 2) as $optionIndex) {
                    $question->options()->create([
                        'text' => fake()->words(3, true),
                        'is_correct' => $optionIndex === $correctIndex,
                        'order' => $optionIndex,
                    ]);
                }
            }

            Assignment::factory()->create(['course_id' => $course->id]);

            if (fake()->boolean(40)) {
                Assignment::factory()->project()->create(['course_id' => $course->id]);
            }

            CodeExercise::factory()->create(['course_id' => $course->id]);
        }

        // A handful of enrolled learners actually take a quiz and submit an
        // assignment, so the mentor review queue and quiz results aren't empty.
        foreach ($courses->random(min(4, $courses->count())) as $course) {
            $learner = $course->enrolledUsers()->inRandomOrder()->first();

            if (! $learner) {
                continue;
            }

            $quiz = $course->quizzes()->first();

            if ($quiz) {
                $attempt = $startQuiz->handle($learner, $quiz);
                $answers = $quiz->questions()->with('options')->get()->mapWithKeys(fn ($question) => [
                    $question->id => $question->options->where('is_correct', true)->first()?->id,
                ])->all();
                $submitQuiz->handle($attempt, $answers);
            }

            $assignment = $course->assignments()->assignments()->first();

            if ($assignment) {
                $submitAssignment->handle($learner, $assignment, [
                    'github_url' => 'https://github.com/'.fake()->userName().'/'.fake()->slug(2),
                    'content_text' => fake()->paragraph(),
                ]);
            }
        }

        Artisan::call('queue:work', ['--stop-when-empty' => true, '--queue' => 'default']);

        $this->command?->info('Assessments seeded: quizzes + assignments per course.');
    }
}
