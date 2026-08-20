@php
    // php artisan down --message="..." carries an admin-set string through
    // here — safe to show, unlike an arbitrary 500 exception message.
    $customMessage = $exception->getMessage();
    $safeMessage = $customMessage ?: "Octavia is briefly down for scheduled maintenance. We'll be back shortly.";
@endphp
<x-layouts.error
    code="503"
    icon="build"
    heading="Down for maintenance"
    :message="$safeMessage"
/>
