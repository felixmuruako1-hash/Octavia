{{-- Deliberately never renders $exception->getMessage() here — unlike
     403, a 500 can be triggered by anything anywhere in the stack, and
     that message might contain internals (query fragments, file paths,
     third-party error text) that shouldn't reach an end user. --}}
<x-layouts.error
    code="500"
    icon="report"
    heading="Something went wrong"
    message="We hit an unexpected error on our end. Our team has been notified — please try again in a moment."
/>
