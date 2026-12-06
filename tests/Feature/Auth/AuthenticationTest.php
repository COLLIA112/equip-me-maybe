<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_auditors_can_leave_a_forbidden_workspace_without_a_dashboard_loop(): void
    {
        $auditor = User::factory()->securityAuditor()->create();

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->post('/login', ['email' => $auditor->email, 'password' => 'password'])
            ->assertRedirect('/')->assertSessionMissing('url.intended');
        $this->assertAuthenticatedAs($auditor);

        $this->get('/login')->assertRedirect('/');
        $this->get('/dashboard')->assertForbidden()->assertSee('Back to home');
        $this->get('/')->assertOk()->assertSee('Checkpoint API access')->assertSee('Sign out')->assertDontSee('Open dashboard');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/')->assertOk()->assertSee('Sign in');
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
