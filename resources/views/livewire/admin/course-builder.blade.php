@php
    $typeColors = [
        'video' => 'text-primary bg-primary-container/10',
        'text' => 'text-secondary bg-secondary-container/30',
        'code' => 'text-tertiary bg-tertiary-container/30',
        'quiz' => 'text-primary bg-primary-container/10',
        'assignment' => 'text-primary bg-primary-container/10',
        'project' => 'text-primary bg-primary-container/10',
        'resource' => 'text-on-surface-variant bg-surface-container-highest',
    ];
@endphp
<div class="space-y-gutter">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Modules & lessons</h2>
            <p class="text-body-sm text-on-surface-variant">A course is built as Modules → Lessons. Add a module below, then add lessons inside it — click any lesson to edit its content, video, or resources.</p>
        </div>
        <a href="{{ route('courses.show', $course->slug) }}" target="_blank" class="shrink-0 flex items-center gap-1.5 text-label-caps font-label-caps text-primary uppercase hover:underline">
            <span class="material-symbols-outlined text-[16px]">open_in_new</span> Preview course
        </a>
    </div>

    @if ($modules->isEmpty())
        <div class="bg-surface-container border border-dashed border-outline-variant rounded-xl p-10 text-center space-y-2">
            <span class="material-symbols-outlined text-primary text-[36px]">auto_stories</span>
            <p class="text-body-md font-bold text-on-background">This course has no modules yet</p>
            <p class="text-body-sm text-on-surface-variant max-w-md mx-auto">Use the form below to add your first module — it'll appear here once created, and you can then add lessons inside it.</p>
        </div>
    @endif

    <ul x-sort="(order) => $wire.reorderModules(order)" class="space-y-4">
        @foreach ($modules as $index => $module)
            <li x-sort:item="{{ $module->id }}" class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden" wire:key="module-{{ $module->id }}">
                <div class="flex items-center gap-3 bg-surface-container-high px-4 py-3">
                    <span x-sort:handle class="material-symbols-outlined text-on-surface-variant cursor-grab active:cursor-grabbing">drag_indicator</span>
                    <span class="shrink-0 w-7 h-7 rounded-full bg-primary-container/10 border border-primary/30 text-primary text-code-md font-code-md flex items-center justify-center">{{ $index + 1 }}</span>

                    @if ($renamingModuleId === $module->id)
                        <form wire:submit="saveModuleTitle" class="flex-1 flex gap-2">
                            <input type="text" wire:model="renamingModuleTitle" required class="flex-1 bg-surface-container-lowest border border-outline-variant rounded px-3 py-1.5 text-body-sm text-on-background focus:outline-none focus:ring-2 focus:ring-primary" autofocus>
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveModuleTitle" class="text-label-caps font-label-caps text-primary uppercase disabled:opacity-50">
                                <span wire:loading.remove wire:target="saveModuleTitle">Save</span>
                                <span wire:loading wire:target="saveModuleTitle">Saving…</span>
                            </button>
                        </form>
                    @else
                        <button wire:click="startRenamingModule({{ $module->id }})" class="flex-1 text-left font-bold text-on-background hover:text-primary transition-colors truncate">{{ $module->title }}</button>
                        <span class="text-label-caps font-label-caps text-on-surface-variant shrink-0">{{ $module->lessons->count() }} lesson{{ $module->lessons->count() === 1 ? '' : 's' }}</span>
                        <button wire:click="deleteModule({{ $module->id }})" wire:confirm="Delete this module and all its lessons?" wire:loading.attr="disabled" wire:target="deleteModule({{ $module->id }})" class="text-on-surface-variant hover:text-error transition-colors disabled:opacity-50 shrink-0">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    @endif
                </div>

                @if ($module->lessons->isEmpty() && $addingLessonToModuleId !== $module->id)
                    <p class="px-4 py-4 text-body-sm text-on-surface-variant">No lessons in this module yet.</p>
                @endif

                <ul x-sort="(order) => $wire.reorderLessons({{ $module->id }}, order)" class="divide-y divide-outline-variant/30">
                    @foreach ($module->lessons as $lesson)
                        <li x-sort:item="{{ $lesson->id }}" class="flex items-center gap-3 px-4 py-3 hover:bg-surface-container-highest/50 transition-colors" wire:key="lesson-{{ $lesson->id }}">
                            <span x-sort:handle class="material-symbols-outlined text-on-surface-variant text-[18px] cursor-grab active:cursor-grabbing">drag_indicator</span>
                            <span class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center {{ $typeColors[$lesson->type->value] ?? 'text-on-surface-variant bg-surface-container-highest' }}">
                                <span class="material-symbols-outlined text-[18px]">{{ $lesson->type->icon() }}</span>
                            </span>
                            <a href="{{ route('admin.lessons.edit', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" class="flex-1 min-w-0 text-body-sm text-on-background hover:text-primary transition-colors truncate">{{ $lesson->title }}</a>
                            @if ($lesson->is_preview)
                                <span class="shrink-0 text-label-caps font-label-caps text-primary uppercase border border-primary/30 rounded px-1.5 py-0.5">Preview</span>
                            @endif
                            <span class="shrink-0 text-code-md font-code-md text-on-surface-variant uppercase">{{ $lesson->type->value }}</span>
                            <button wire:click="deleteLesson({{ $lesson->id }})" wire:confirm="Delete this lesson?" wire:loading.attr="disabled" wire:target="deleteLesson({{ $lesson->id }})" class="text-on-surface-variant hover:text-error transition-colors disabled:opacity-50 shrink-0">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </li>
                    @endforeach
                </ul>

                @if ($addingLessonToModuleId === $module->id)
                    <form wire:submit="addLesson" class="px-4 py-3 border-t border-outline-variant/30 bg-surface-container-lowest/40">
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            <input type="text" wire:model="newLessonTitle" placeholder="Lesson title" required class="flex-1 bg-surface-container-lowest border border-outline-variant rounded px-3 py-1.5 text-body-sm text-on-background focus:outline-none focus:ring-2 focus:ring-primary" autofocus>
                            <select wire:model="newLessonType" class="bg-surface-container-lowest border border-outline-variant rounded px-3 py-1.5 text-body-sm text-on-background focus:outline-none focus:ring-2 focus:ring-primary">
                                @foreach ($this->authorableLessonTypes() as $type)
                                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" wire:loading.attr="disabled" wire:target="addLesson" class="px-4 py-1.5 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase disabled:opacity-50 shrink-0">
                                <span wire:loading.remove wire:target="addLesson">Add</span>
                                <span wire:loading wire:target="addLesson">Adding…</span>
                            </button>
                            <button type="button" wire:click="$set('addingLessonToModuleId', null)" class="text-on-surface-variant hover:text-error transition-colors text-label-caps font-label-caps uppercase shrink-0">Cancel</button>
                        </div>
                        @error('newLessonTitle')
                            <p class="text-body-sm text-error mt-2">{{ $message }}</p>
                        @enderror
                    </form>
                @else
                    <button wire:click="startAddingLesson({{ $module->id }})" class="w-full flex items-center justify-center gap-2 px-4 py-3 border-t border-outline-variant/30 text-body-sm text-primary hover:bg-surface-container-highest transition-colors">
                        <span class="material-symbols-outlined text-[18px]">add</span> Add lesson
                    </button>
                @endif
            </li>
        @endforeach
    </ul>

    <form wire:submit="addModule" class="bg-surface-container border border-dashed border-outline-variant rounded-xl p-4">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-on-surface-variant shrink-0">create_new_folder</span>
            <input type="text" wire:model="newModuleTitle" placeholder="New module title" required class="flex-1 bg-surface-container-lowest border border-outline-variant rounded px-4 py-2 text-body-sm text-on-background focus:outline-none focus:ring-2 focus:ring-primary">
            <button type="submit" wire:loading.attr="disabled" wire:target="addModule" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors disabled:opacity-50 shrink-0">
                <span wire:loading.remove wire:target="addModule">Add module</span>
                <span wire:loading wire:target="addModule">Adding…</span>
            </button>
        </div>
        @error('newModuleTitle')
            <p class="text-body-sm text-error mt-2">{{ $message }}</p>
        @enderror
    </form>
</div>
