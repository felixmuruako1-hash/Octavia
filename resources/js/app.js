import './bootstrap';
import './echo';

import Alpine from 'alpinejs';
import sort from '@alpinejs/sort';
import focus from '@alpinejs/focus';

// Livewire ships and boots its own Alpine instance the moment its script
// tag runs (before this module-deferred script executes) — plugins must
// register on *that* instance via `alpine:init`, whichever Alpine ends up
// owning the page. Unconditionally calling Alpine.start() here as well
// used to spin up a second, competing instance ("Detected multiple
// instances of Alpine running"), which silently broke Livewire's DOM
// morphing (x-sort, wire:model) on every page that loads Livewire —
// updates would round-trip successfully but never visually apply.
document.addEventListener('alpine:init', () => {
    window.Alpine.plugin(sort);
    window.Alpine.plugin(focus);
});

if (!window.Livewire) {
    // Pages with no Livewire component (guest/auth screens) have no one
    // else to start Alpine, so this bundle's own copy does it instead.
    window.Alpine = Alpine;
    Alpine.start();
}

// CodeMirror is only needed on the coding sandbox page (~700KB) — loaded
// as its own Vite entry there instead of bundled into every page's JS,
// per prompt.md §37 ("do not send unnecessary data to the browser").

/**
 * Disables a form's submit button and swaps it to a spinner the instant
 * any form is submitted, site-wide — no per-form wiring needed. A plain
 * POST/PUT/DELETE form navigates away regardless of outcome (success page
 * or a validation-error redirect), so there's nothing to manually restore
 * on failure; the new page load resets the DOM. Livewire's own forms
 * (wire:submit) go through the same native `submit` event, and Livewire's
 * post-request morph overwrites whatever this does to the button once its
 * response lands, so no special-casing is needed there either.
 *
 * Registered on the bubbling phase (not capturing) and deliberately after
 * checking `defaultPrevented`, so an inline `onsubmit="return confirm(...)"`
 * guard (cancel subscription, delete track, etc.) — which runs on the form
 * itself before this document-level listener sees the event — can still
 * cancel the submission without leaving the button stuck mid-"Processing…".
 */
document.addEventListener('submit', (event) => {
    if (event.defaultPrevented) return;

    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-loading')) return;

    const button = form.querySelector('button[type="submit"]:not([disabled]), input[type="submit"]:not([disabled])')
        ?? form.querySelector('button:not([type]):not([disabled])');
    if (!button) return;

    button.disabled = true;
    button.classList.add('opacity-75', 'cursor-wait');

    if (button.tagName === 'INPUT') {
        button.value = 'Processing…';
        return;
    }

    button.innerHTML = `
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 inline align-[-2px]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        Processing…
    `;
});
