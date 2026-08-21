<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Tests never run `npm run build` (that's a separate CI job/deploy step),
    // so every Blade layout's @vite() call would otherwise throw
    // ViteManifestNotFoundException on any test that renders a full page —
    // including 403/404/500 error pages, which several tests trigger on
    // purpose (e.g. SubscriptionTest's assertForbidden() checks).
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }
}
