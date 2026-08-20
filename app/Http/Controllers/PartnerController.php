<?php

namespace App\Http\Controllers;

use App\Domain\Partnerships\Actions\SubmitPartnerInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function create(): View
    {
        return view('partners.create');
    }

    public function store(Request $request, SubmitPartnerInquiry $submitPartnerInquiry): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'expertise_needed' => ['required', 'string', 'max:255'],
            'experience_level' => ['nullable', 'string', 'max:255'],
            'engagement_type' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $submitPartnerInquiry->handle($validated);

        return redirect()->route('partners.create')->with('status', 'partner-inquiry-received');
    }
}
