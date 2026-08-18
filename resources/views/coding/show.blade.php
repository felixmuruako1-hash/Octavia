<x-layouts.app :title="$exercise->title" :vite="['resources/js/coding-sandbox.js']">
    <div
        x-data="codingSandbox({
            language: @js($exercise->language),
            starterCode: @js($exercise->starter_code ?? ''),
            submitUrl: @js(route('coding.submit', $exercise)),
            statusUrlTemplate: @js(route('coding.status', ['submission' => '__ID__'])),
        })"
        class="grid grid-cols-1 lg:grid-cols-12 gap-gutter h-[calc(100vh-8rem)]"
    >
        <div class="lg:col-span-4 space-y-4 overflow-y-auto">
            <div>
                <span class="inline-flex items-center px-2 py-1 bg-primary-container/10 border border-primary/20 rounded text-code-md font-code-md text-primary">{{ $exercise->language }}</span>
                <h1 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mt-2">{{ $exercise->title }}</h1>
            </div>
            <div class="bg-surface-container border border-outline-variant rounded-xl p-4 text-body-sm text-on-surface-variant whitespace-pre-line">{{ $exercise->description }}</div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-4 space-y-2">
                <h2 class="text-label-caps font-label-caps text-on-surface-variant uppercase">Result</h2>
                <template x-if="status === 'idle'">
                    <p class="text-body-sm text-on-surface-variant">Run your code to see results here.</p>
                </template>
                <template x-if="['queued', 'running'].includes(status)">
                    <p class="text-body-sm text-primary flex items-center gap-2"><span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span> Running...</p>
                </template>
                <template x-if="status === 'unavailable'">
                    <p class="text-body-sm text-error" x-text="error"></p>
                </template>
                <template x-if="status === 'completed'">
                    <div class="space-y-2">
                        <p class="font-bold" :class="passed ? 'text-primary' : 'text-error'" x-text="passed ? 'All tests passed' : 'Some tests failed'"></p>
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

        <div class="lg:col-span-8 flex flex-col bg-[#020617] rounded-xl border border-outline-variant overflow-hidden">
            <div class="flex items-center justify-between px-4 py-2 border-b border-outline-variant bg-surface-container">
                <span class="text-body-sm font-code-md text-on-surface-variant">main.{{ $exercise->language === 'python' ? 'py' : ($exercise->language === 'javascript' ? 'js' : 'php') }}</span>
                <button @click="run" class="flex items-center gap-2 px-4 py-2 bg-primary-container text-on-primary-container rounded hover:bg-primary hover:text-on-primary transition-colors text-label-caps font-label-caps font-bold">
                    <span class="material-symbols-outlined text-[18px]">play_arrow</span> Run
                </button>
            </div>
            <div x-ref="editor" class="flex-1 overflow-auto"></div>
        </div>
    </div>
</x-layouts.app>
