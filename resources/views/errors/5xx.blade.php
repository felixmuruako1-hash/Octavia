{{-- Catches any 5xx status without a dedicated view (502, 504, ...).
     Same rule as 500.blade.php: never render $exception->getMessage()
     here, this is the family fallback for server-side failures. --}}
<x-layouts.error
    :code="$exception->getStatusCode()"
    icon="report"
    heading="Something went wrong"
    message="We hit an unexpected error on our end. Our team has been notified — please try again in a moment."
/>
