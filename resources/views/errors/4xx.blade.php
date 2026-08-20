@php
    // Catches any 4xx status without a dedicated view (400, 405, 408,
    // 422, ...) — Laravel falls back here automatically. The exception
    // message is safe to show for this family (client-side/request
    // problems), unlike the 5xx fallback below.
    $customMessage = $exception->getMessage();
    $safeMessage = ($customMessage && ! str_contains($customMessage, 'Symfony\\'))
        ? $customMessage
        : "There's a problem with that request.";
@endphp
<x-layouts.error
    :code="$exception->getStatusCode()"
    icon="error"
    heading="Request problem"
    :message="$safeMessage"
/>
