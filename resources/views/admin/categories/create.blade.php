<x-layouts.app :title="'Add category'">
    <a href="{{ route('admin.categories.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Categories
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Add category</h1>
    </header>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.categories._form')
    </form>
</x-layouts.app>
