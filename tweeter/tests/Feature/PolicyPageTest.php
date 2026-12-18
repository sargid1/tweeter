<?php

namespace Tests\Feature;

use Tests\TestCase;

class PolicyPageTest extends TestCase
{
    public function test_policy_page_displays_privacy_policy_content(): void
    {
        $response = $this->get('/policy');

        $response
            ->assertOk()
            ->assertSee('Tweeter Privacy Policy')
            ->assertSee('Last updated: December 18, 2026')
            ->assertSee('Your public profile picture (cached locally for display on your profile and posts)')
            ->assertSee('your-email@example.com')
            ->assertSee('Back to Home');
    }
}
