<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'TestPassword123',
            'password_confirmation' => 'TestPassword123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registration_rejects_passwords_missing_required_characters(): void
    {
        foreach (['password123', 'PASSWORD123', 'PasswordOnly', 'Ab1'] as $password) {
            $this->post('/register', [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertSessionHasErrors('password');

            $this->assertGuest();
        }

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
