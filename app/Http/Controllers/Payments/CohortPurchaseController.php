<?php

namespace App\Http\Controllers\Payments;

use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Payments\Actions\InitiatePayment;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class CohortPurchaseController extends Controller
{
    public function store(Request $request, CohortEnrollment $cohortEnrollment, InitiatePayment $initiatePayment): RedirectResponse
    {
        abort_unless($cohortEnrollment->user_id === $request->user()->id, 403);
        abort_if($cohortEnrollment->hasAccess(), 422, 'Weeks 3-6 are already unlocked.');

        try {
            $result = $initiatePayment->handle(
                $request->user(),
                $cohortEnrollment,
                $cohortEnrollment->price_cents,
                $cohortEnrollment->currency,
            );
        } catch (RuntimeException $exception) {
            return back()->withErrors(['purchase' => $exception->getMessage()]);
        }

        return redirect()->away($result['authorization_url']);
    }
}
