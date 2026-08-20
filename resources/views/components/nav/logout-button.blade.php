<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" {{ $attributes->merge(['class' => 'w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-100 text-on-surface-variant hover:bg-surface-container-highest opacity-80 hover:opacity-100']) }}>
        <span class="material-symbols-outlined">logout</span>
        <span class="text-label-caps font-label-caps">Log out</span>
    </button>
</form>
