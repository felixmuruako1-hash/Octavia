@php
    // These are always messages this app's own abort()/authorize() calls
    // wrote deliberately (e.g. "You cannot change your own account
    // status.") — safe to show verbatim, unlike a 500 page.
    $customMessage = $exception->getMessage();
    $safeMessage = ($customMessage && ! str_contains($customMessage, 'Symfony\\'))
        ? $customMessage
        : "You don't have permission to view this page.";
@endphp
<x-layouts.error
    code="403"
    icon="block"
    heading="Access denied"
    :message="$safeMessage"
/>
