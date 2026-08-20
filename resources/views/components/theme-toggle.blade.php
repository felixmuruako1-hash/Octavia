<button
    type="button"
    x-data="{ theme: document.documentElement.dataset.theme || 'dark' }"
    x-init="$watch('theme', value => { document.documentElement.dataset.theme = value; localStorage.setItem('octavia-theme', value); })"
    @click="theme = theme === 'dark' ? 'light' : 'dark'"
    :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-full p-2 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest transition-colors']) }}
>
    <span class="material-symbols-outlined text-[20px]" x-text="theme === 'dark' ? 'light_mode' : 'dark_mode'"></span>
</button>
