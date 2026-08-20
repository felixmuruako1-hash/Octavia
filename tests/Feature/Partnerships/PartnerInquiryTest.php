<?php

use App\Domain\Partnerships\Models\PartnerInquiry;

test('the partner page renders for a guest', function () {
    $this->get(route('partners.create'))->assertOk();
});

test('a company can submit a partner inquiry', function () {
    $response = $this->post(route('partners.store'), [
        'company_name' => 'Acme Corp',
        'contact_name' => 'Jane Doe',
        'email' => 'jane@acme.test',
        'industry' => 'Fintech',
        'expertise_needed' => 'Backend Engineering',
        'experience_level' => 'Junior',
        'engagement_type' => 'Internship',
        'location' => 'Remote',
        'message' => 'Looking for two backend interns.',
    ]);

    $response->assertRedirect(route('partners.create'));
    $response->assertSessionHas('status', 'partner-inquiry-received');

    expect(PartnerInquiry::where('email', 'jane@acme.test')->exists())->toBeTrue();
});

test('submitting a partner inquiry without required fields fails validation', function () {
    $response = $this->post(route('partners.store'), []);

    $response->assertSessionHasErrors(['company_name', 'contact_name', 'email', 'expertise_needed']);
    expect(PartnerInquiry::count())->toBe(0);
});
