<?php

namespace App\Http\Controllers\Payments;

use App\Domain\Courses\Models\Course;
use App\Domain\Payments\Actions\InitiatePayment;
use App\Domain\Payments\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CoursePurchaseController extends Controller
{
    public function store(Request $request, Course $course, InitiatePayment $initiatePayment): RedirectResponse
    {
        abort_if($course->is_free, 422, 'This course is free — enroll directly.');
        abort_if($course->isEnrolledBy($request->user()), 422, 'Already enrolled.');

        $result = $initiatePayment->handle($request->user(), $course, $course->price_cents, $course->currency);

        return redirect()->away($result['authorization_url']);
    }

    public function callback(Request $request): View
    {
        // Paystack redirects the browser here after checkout, but this
        // page never fulfills anything itself — it only reflects the
        // Payment row's current status, which only the verified webhook
        // (PaystackWebhookController) is allowed to change.
        $reference = $request->string('reference')->value();
        $payment = $reference ? Payment::where('reference', $reference)->first() : null;

        return view('payments.callback', ['payment' => $payment]);
    }
}
