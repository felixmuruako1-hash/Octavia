<?php

namespace App\Livewire\Admin;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Support\Enums\LessonType;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * The modules/lessons tree for one course: add/rename/delete/reorder at
 * both levels. Deeper lesson editing (content, video, resources) is a
 * full page — AdminLessonController — kept out of this component so a
 * single Livewire round-trip never has to carry file uploads.
 *
 * Only lesson types authored directly here are offered (video/text/code/
 * resource) — quiz/assignment/project lessons point at a row owned by
 * another domain (Assessments/Assignments) and are created from there,
 * not fabricated with no backing row from this generic tree.
 */
class CourseBuilder extends Component
{
    #[Locked]
    public Course $course;

    public string $newModuleTitle = '';

    public ?int $addingLessonToModuleId = null;

    public string $newLessonTitle = '';

    public string $newLessonType = 'text';

    public ?int $renamingModuleId = null;

    public string $renamingModuleTitle = '';

    /**
     * @return list<string>
     */
    public function authorableLessonTypes(): array
    {
        return [LessonType::Video->value, LessonType::Text->value, LessonType::Code->value, LessonType::Resource->value];
    }

    public function mount(Course $course): void
    {
        Gate::authorize('update', $course);

        $this->course = $course;
    }

    public function addModule(): void
    {
        Gate::authorize('update', $this->course);

        $title = trim($this->newModuleTitle);

        if ($title === '') {
            $this->addError('newModuleTitle', 'Give the module a title first.');

            return;
        }

        $this->course->modules()->create([
            'title' => $title,
            'order' => ($this->course->modules()->max('order') ?? 0) + 1,
        ]);

        $this->newModuleTitle = '';
        $this->resetErrorBag('newModuleTitle');
    }

    public function startRenamingModule(int $moduleId): void
    {
        $module = $this->course->modules()->findOrFail($moduleId);

        $this->renamingModuleId = $moduleId;
        $this->renamingModuleTitle = $module->title;
    }

    public function saveModuleTitle(): void
    {
        Gate::authorize('update', $this->course);

        $title = trim($this->renamingModuleTitle);
        $module = $this->course->modules()->findOrFail($this->renamingModuleId);

        if ($title !== '') {
            $module->update(['title' => $title]);
        }

        $this->renamingModuleId = null;
    }

    public function deleteModule(int $moduleId): void
    {
        Gate::authorize('update', $this->course);

        $this->course->modules()->findOrFail($moduleId)->delete();
    }

    /**
     * @param  list<int>  $orderedIds
     */
    public function reorderModules(array $orderedIds): void
    {
        Gate::authorize('update', $this->course);

        $ids = $this->course->modules()->pluck('id');

        foreach ($orderedIds as $position => $id) {
            if ($ids->contains($id)) {
                CourseModule::whereKey($id)->update(['order' => $position + 1]);
            }
        }
    }

    public function startAddingLesson(int $moduleId): void
    {
        $this->addingLessonToModuleId = $moduleId;
        $this->newLessonTitle = '';
        $this->newLessonType = 'text';
    }

    public function addLesson(): void
    {
        Gate::authorize('update', $this->course);

        $module = $this->course->modules()->findOrFail($this->addingLessonToModuleId);
        $title = trim($this->newLessonTitle);

        if ($title === '') {
            $this->addError('newLessonTitle', 'Give the lesson a title first.');

            return;
        }

        if (! in_array($this->newLessonType, $this->authorableLessonTypes(), true)) {
            $this->addError('newLessonTitle', 'Choose a valid lesson type.');

            return;
        }

        $module->lessons()->create([
            'course_id' => $this->course->id,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(6),
            'type' => $this->newLessonType,
            'order' => ($module->lessons()->max('order') ?? 0) + 1,
        ]);

        $this->resetErrorBag('newLessonTitle');

        $this->addingLessonToModuleId = null;
    }

    public function deleteLesson(int $lessonId): void
    {
        Gate::authorize('update', $this->course);

        Lesson::where('course_id', $this->course->id)->findOrFail($lessonId)->delete();
    }

    /**
     * @param  list<int>  $orderedIds
     */
    public function reorderLessons(int $moduleId, array $orderedIds): void
    {
        Gate::authorize('update', $this->course);

        $module = $this->course->modules()->findOrFail($moduleId);
        $ids = $module->lessons()->pluck('id');

        foreach ($orderedIds as $position => $id) {
            if ($ids->contains($id)) {
                Lesson::whereKey($id)->update(['order' => $position + 1]);
            }
        }
    }

    public function render()
    {
        return view('livewire.admin.course-builder', [
            'modules' => $this->course->modules()->with('lessons')->get(),
        ]);
    }
}
