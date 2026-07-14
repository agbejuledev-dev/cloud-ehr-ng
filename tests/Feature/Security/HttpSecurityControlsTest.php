<?php

declare(strict_types=1);

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HttpSecurityControlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dynamic_responses_receive_security_headers(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');

        $this->assertStringContainsString("default-src 'self'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_unapproved_host_is_rejected(): void
    {
        $this->get('http://attacker.example/')
            ->assertStatus(400);
    }

    public function test_http_is_redirected_to_https_when_enforcement_is_enabled(): void
    {
        config(['security.force_https' => true]);

        $this->get('http://localhost/?source=test')
            ->assertRedirect('https://localhost/?source=test');
    }

    public function test_cross_origin_state_change_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->withServerVariables(['HTTP_HOST' => 'localhost'])
            ->actingAs($user)
            ->withHeader('Origin', 'https://attacker.example')
            ->post(route('logout'))
            ->assertForbidden();
    }

    public function test_authenticated_session_is_bound_to_browser_and_has_absolute_timeout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withHeader('User-Agent', 'CloudEHR-Test-Browser-A')
            ->get(route('password.change.edit'))
            ->assertOk();

        $this->withHeader('User-Agent', 'CloudEHR-Test-Browser-B')
            ->get(route('password.change.edit'))
            ->assertRedirect(route('login'));

        $this->actingAs($user)
            ->withSession(['security.authenticated_at' => now()->subHours(9)->timestamp])
            ->withHeader('User-Agent', 'CloudEHR-Test-Browser-A')
            ->get(route('password.change.edit'))
            ->assertRedirect(route('login'));
    }
}
