<?php

namespace App\Http\Controllers\Payments;

use App\Domain\Payments\Actions\CancelSubscription;
use App\Domain\Payments\Actions\InitiatePayment;
use App\Domain\Payments\Models\Subscription;
use App\Domain\Payments\Models\SubscriptionPlan;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        return view('subscriptions.index', [
            'plans' => SubscriptionPlan::active()->orderBy('price_cents')->get(),
            'currentSubscription' => $request->user()->currentSubscription,
        ]);
    }

    public function store(Request $request, SubscriptionPlan $plan, InitiatePayment $initiatePayment): RedirectResponse
    {
        abort_unless($plan->is_active && $plan->isSyncedWithPaystack(), 422, 'This plan is not available for checkout yet.');
        abort_if($request->user()->currentSubscription !== null, 422, 'You already have a subscription. Cancel it first if you want to switch plans.');

        $subscription = Subscription::create([
            'user_id' => $request->user()->id,
            'subscription_plan_id' => $plan->id,
        ]);

        try {
            $result = $initiatePayment->handle(
                $request->user(),
                $subscription,
                $plan->price_cents,
                $plan->currency,
                $plan->paystack_plan_code,
            );
        } catch (RuntimeException $exception) {
            return back()->withErrors(['subscribe' => $exception->getMessage()]);
        }

        return redirect()->away($result['authorization_url']);
    }

    public function cancel(Request $request, Subscription $subscription, CancelSubscription $cancelSubscription): RedirectResponse
    {
        abort_unless($request->user()->is($subscription->user), 403);

        try {
            $cancelSubscription->handle($subscription);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['subscribe' => $exception->getMessage()]);
        }

        return redirect()->route('subscriptions.index')->with('status', 'subscription-cancelled');
    }
}
