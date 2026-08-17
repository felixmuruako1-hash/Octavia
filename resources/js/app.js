import './bootstrap';
import './echo';

import Alpine from 'alpinejs';
import sort from '@alpinejs/sort';
import focus from '@alpinejs/focus';

Alpine.plugin(sort);
Alpine.plugin(focus);

window.Alpine = Alpine;

Alpine.start();
