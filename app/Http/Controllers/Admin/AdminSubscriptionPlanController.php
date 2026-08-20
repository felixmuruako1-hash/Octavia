<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Payments\Models\SubscriptionPlan;
use App\Domain\Payments\Services\PaystackClient;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminSubscriptionPlanController extends Controller
{
    public function index(): View
    {
        $plans = SubscriptionPlan::withCount('subscriptions')->orderBy('price_cents')->get();

        return view('admin.subscription-plans.index', ['plans' => $plans]);
    }

    public function edit(SubscriptionPlan $plan): View
    {
        return view('admin.subscription-plans.edit', ['plan' => $plan]);
    }

    public function update(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        // Once a plan is live on Paystack its price is locked — existing
        // subscribers are billed against the Paystack plan_code directly,
        // so changing price_cents here without a matching Paystack-side
        // change would silently desync what we display from what Paystack
        // actually charges. Only is_active (offer it to new signups or
        // not) stays editable after sync.
        if ($plan->isSyncedWithPaystack()) {
            $plan->update(['is_active' => $request->boolean('is_active')]);

            return redirect()->route('admin.subscription-plans.edit', $plan)->with('status', 'plan-updated');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price_cents' => ['required', 'integer', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'is_active' => ['sometimes'],
        ]);

        $plan->update([...$validated, 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.subscription-plans.edit', $plan)->with('status', 'plan-updated');
    }

    public function sync(SubscriptionPlan $plan, PaystackClient $paystack): RedirectResponse
    {
        if ($plan->isSyncedWithPaystack()) {
            return back()->with('status', 'plan-already-synced');
        }

        try {
            $data = $paystack->createPlan(
                $plan->name,
                $plan->interval->toPaystackInterval(),
                $plan->price_cents,
                $plan->currency,
            );
        } catch (RequestException $exception) {
            return back()->withErrors(['sync' => 'Could not create this plan on Paystack. Try again in a moment.']);
        }

        $plan->update(['paystack_plan_code' => $data['plan_code']]);

        return redirect()->route('admin.subscription-plans.edit', $plan)->with('status', 'plan-synced');
    }
}
