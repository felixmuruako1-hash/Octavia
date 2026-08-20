<x-layouts.app :title="'Edit — '.$category->name">
    <a href="{{ route('admin.categories.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Categories
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $category->name }}</h1>
    </header>

    @if (session('status') === 'category-updated' || session('status') === 'category-created')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Changes saved.</p>
    @endif

    <form method="POST" action="{{ route('admin.categories.update', $category->slug) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.categories._form')
    </form>
</x-layouts.app>
