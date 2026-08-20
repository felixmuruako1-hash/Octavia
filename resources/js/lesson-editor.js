import Quill from 'quill';
import 'quill/dist/quill.snow.css';

// Deliberately vanilla — no Alpine.data() component here. This page's
// Alpine instance is the one Livewire's own bundle boots (not the one
// this Vite entry would import from 'alpinejs'), and that instance
// finishes its startup at a point relative to this module's execution
// that isn't guaranteed — so an x-data component registered here is not
// reliably visible in time. Quill manages its own DOM/state anyway and
// gets nothing from Alpine reactivity, so plain DOMContentLoaded wiring
// sidesteps the whole question instead of gambling on load order.
function initEditor(container) {
    const editorEl = container.querySelector('[data-quill-target]');
    const input = container.querySelector('[data-quill-input]');
    const uploadUrl = container.dataset.uploadUrl;
    const csrfToken = container.dataset.csrfToken;

    const quill = new Quill(editorEl, {
        theme: 'snow',
        placeholder: 'Write the lesson…',
        modules: {
            toolbar: {
                container: [
                    [{ header: [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['blockquote', 'code-block'],
                    ['link', 'image'],
                    ['clean'],
                ],
                handlers: {
                    image: () => pickImage(quill, uploadUrl, csrfToken),
                },
            },
        },
    });

    if (input.value) {
        quill.clipboard.dangerouslyPasteHTML(input.value);
    }

    quill.on('text-change', () => {
        input.value = quill.getSemanticHTML();
    });
}

function pickImage(quill, uploadUrl, csrfToken) {
    const picker = document.createElement('input');
    picker.type = 'file';
    picker.accept = 'image/*';
    picker.onchange = () => uploadImage(quill, uploadUrl, csrfToken, picker.files[0]);
    picker.click();
}

async function uploadImage(quill, uploadUrl, csrfToken, file) {
    if (!file) return;

    const range = quill.getSelection(true);
    const body = new FormData();
    body.append('image', file);

    const response = await fetch(uploadUrl, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
        body,
    });

    if (!response.ok) {
        const message = response.status === 422 ? (await response.json()).message : null;
        window.alert(message ?? 'Image upload failed.');
        return;
    }

    const { url } = await response.json();
    quill.insertEmbed(range.index, 'image', url, 'user');
    quill.setSelection(range.index + 1);
}

// The content builder can have several editors on one page — one to
// author a new block, plus one per existing html block's "Edit" toggle —
// each sitting inside a native <details> so opening it needs no JS of its
// own. Quill measures its container at construction time, so initializing
// one while its <details> is still closed (display:none) would produce a
// zero-size toolbar; each editor is instead set up the first time its
// <details> opens, or immediately if it's already visible on load.
function setupEditor(container) {
    if (container.dataset.quillInitialized) return;

    const details = container.closest('details');

    if (details && !details.open) {
        details.addEventListener('toggle', function onToggle() {
            if (!details.open) return;
            details.removeEventListener('toggle', onToggle);
            setupEditor(container);
        });

        return;
    }

    container.dataset.quillInitialized = '1';
    initEditor(container);
}

function init() {
    document.querySelectorAll('[data-quill-editor]').forEach(setupEditor);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
