<x-layouts.app :title="$exercise->title" :vite="['resources/js/coding-sandbox.js']">
    <div
        x-data="codingSandbox({
            language: @js($exercise->language),
            starterCode: @js($lastSubmission->code ?? $exercise->starter_code ?? ''),
            submitUrl: @js(route('coding.submit', $exercise)),
            statusUrlTemplate: @js(route('coding.status', ['submission' => '__ID__'])),
            initial: @js($lastSubmission ? [
                'status' => $lastSubmission->status,
                'result' => $lastSubmission->result,
                'error' => $lastSubmission->error,
                'passed' => $lastSubmission->passed,
            ] : null),
        })"
        class="flex flex-col h-[calc(100vh-8rem)] gap-4"
    >
        <div class="flex items-center justify-between gap-4 bg-surface-container border border-outline-variant rounded-xl px-4 py-2.5">
            <div class="flex items-center gap-2 text-body-sm font-code-md text-on-surface-variant min-w-0">
                <a href="{{ route('coding.index') }}" class="hover:text-primary transition-colors truncate">{{ $exercise->course->title }}</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-background truncate">{{ $exercise->title }}</span>
            </div>
            <button @click="run" :disabled="['queued', 'running'].includes(status)" class="shrink-0 flex items-center gap-2 px-4 py-2 bg-primary-container text-on-primary-container rounded hover:bg-primary hover:text-on-primary transition-colors text-label-caps font-label-caps font-bold disabled:opacity-50">
                <span class="material-symbols-outlined text-[18px]" :class="['queued', 'running'].includes(status) && 'animate-spin'" x-text="['queued', 'running'].includes(status) ? 'progress_activity' : 'play_arrow'"></span>
                <span x-text="['queued', 'running'].includes(status) ? 'Running' : 'Run Code'"></span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter flex-1 min-h-0">
            <div class="lg:col-span-4 space-y-4 overflow-y-auto">
                <div>
                    <span class="inline-flex items-center px-2 py-1 bg-primary-container/10 border border-primary/20 rounded text-code-md font-code-md text-primary">{{ $exercise->language }}</span>
                    <h1 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mt-2">{{ $exercise->title }}</h1>
                </div>

                <div class="bg-surface-container border border-outline-variant rounded-xl p-4 text-body-sm text-on-surface-variant whitespace-pre-line">{{ $exercise->description }}</div>

                @if ($exercise->time_limit_seconds || $exercise->memory_limit_mb)
                    <div class="bg-surface-container border border-outline-variant rounded-xl p-4 space-y-2">
                        <h2 class="text-label-caps font-label-caps text-on-surface-variant uppercase flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">rule</span> Constraints</h2>
                        <ul class="text-body-sm text-on-surface-variant space-y-1">
                            @if ($exercise->time_limit_seconds)
                                <li>Time limit: {{ $exercise->time_limit_seconds }}s</li>
                            @endif
                            @if ($exercise->memory_limit_mb)
                                <li>Memory limit: {{ $exercise->memory_limit_mb }} MB</li>
                            @endif
                        </ul>
                    </div>
                @endif

                <div class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden">
                    <div class="px-4 py-2 border-b border-outline-variant">
                        <h2 class="text-label-caps font-label-caps text-on-surface-variant uppercase">Output</h2>
                    </div>
                    <div class="p-4 space-y-2">
                        <template x-if="status === 'idle'">
                            <p class="text-body-sm text-on-surface-variant">Run your code to see results here.</p>
                        </template>
                        <template x-if="['queued', 'running'].includes(status)">
                            <p class="text-body-sm text-primary flex items-center gap-2"><span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span> Running...</p>
                        </template>
                        <template x-if="status === 'unavailable' || status === 'failed'">
                            <p class="text-body-sm text-error" x-text="error"></p>
                        </template>
                        <template x-if="status === 'completed'">
                            <div class="space-y-2">
                                <p class="font-bold flex items-center gap-1.5" :class="passed ? 'text-primary' : 'text-error'">
                                    <span class="material-symbols-outlined text-[18px]" x-text="passed ? 'check_circle' : 'cancel'"></span>
                                    <span x-text="passed ? 'All tests passed' : 'Some tests failed'"></span>
                                </p>
                                <template x-if="result?.stdout">
                                    <pre class="bg-surface-container-lowest border border-outline-variant rounded p-3 text-code-md font-code-md text-on-background overflow-x-auto" x-text="result.stdout"></pre>
                                </template>
                                <template x-if="result?.stderr">
                                    <pre class="bg-error-container/10 border border-error/30 rounded p-3 text-code-md font-code-md text-error overflow-x-auto" x-text="result.stderr"></pre>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col bg-[#020617] rounded-xl border border-outline-variant overflow-hidden">
                <div class="flex items-center px-4 py-2 border-b border-outline-variant bg-surface-container">
                    <span class="flex items-center gap-2 text-body-sm font-code-md text-on-background border-b-2 border-primary pb-2 -mb-2">
                        <span class="material-symbols-outlined text-[16px]">code</span>
                        main.{{ $exercise->language === 'python' ? 'py' : ($exercise->language === 'javascript' ? 'js' : 'php') }}
                    </span>
                </div>
                <div x-ref="editor" class="flex-1 overflow-auto"></div>
            </div>
        </div>
    </div>
</x-layouts.app>
