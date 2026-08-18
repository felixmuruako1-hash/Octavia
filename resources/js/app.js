import './bootstrap';
import './echo';

import Alpine from 'alpinejs';
import sort from '@alpinejs/sort';
import focus from '@alpinejs/focus';

Alpine.plugin(sort);
Alpine.plugin(focus);

window.Alpine = Alpine;

// CodeMirror is only needed on the coding sandbox page (~700KB) — loaded
// as its own Vite entry there instead of bundled into every page's JS,
// per prompt.md §37 ("do not send unnecessary data to the browser").
Alpine.start();
