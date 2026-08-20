<x-layouts.error
    code="401"
    icon="lock"
    heading="Sign in required"
    message="You need to be signed in to view this page."
>
    <a href="{{ route('login') }}" class="px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Sign in</a>
</x-layouts.error>
