import Alpine from 'alpinejs';
import { EditorView, basicSetup } from 'codemirror';
import { python } from '@codemirror/lang-python';
import { javascript } from '@codemirror/lang-javascript';
import { oneDark } from '@codemirror/theme-one-dark';

function languageExtension(language) {
    switch (language) {
        case 'python':
            return python();
        case 'javascript':
            return javascript();
        default:
            return [];
    }
}

// Registered directly (not via the `alpine:init` event) so this works
// regardless of script ordering relative to app.js's Alpine.start() call
// — Alpine.data() just populates a registry that Alpine.start() reads
// later, and Vite dedupes the `alpinejs` import into a shared chunk
// across both entry points, so this is the same Alpine instance app.js
// eventually calls .start() on.
Alpine.data('codingSandbox', ({ language, starterCode, submitUrl, statusUrlTemplate, initial }) => ({
    editor: null,
    status: initial?.status ?? 'idle',
    result: initial?.result ?? null,
    error: initial?.error ?? null,
    passed: initial?.passed ?? null,

    init() {
        this.editor = new EditorView({
            doc: starterCode,
            extensions: [basicSetup, languageExtension(language), oneDark],
            parent: this.$refs.editor,
        });
    },

    async run() {
        this.status = 'queued';
        this.result = null;
        this.error = null;
        this.passed = null;

        const response = await fetch(submitUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                Accept: 'application/json',
            },
            body: JSON.stringify({ code: this.editor.state.doc.toString() }),
        });

        if (!response.ok) {
            this.status = 'failed';
            this.error = 'Could not submit code.';
            return;
        }

        const { ulid } = await response.json();

        this.poll(statusUrlTemplate.replace('__ID__', ulid));
    },

    poll(url) {
        const interval = setInterval(async () => {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            const data = await response.json();

            this.status = data.status;

            if (['completed', 'failed', 'unavailable'].includes(data.status)) {
                clearInterval(interval);
                this.result = data.result;
                this.error = data.error;
                this.passed = data.passed;
            }
        }, 1200);
    },
}));
