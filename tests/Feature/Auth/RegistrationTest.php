<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_then_login_with_their_credentials(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertGuest();
        $this->assertSame('wisatawan', $user->role);
        $this->assertTrue(Hash::check('password', $user->password));
        $response->assertRedirect(route('login', absolute: false));
        $response->assertSessionHas('status', 'Akun berhasil dibuat. Silakan masuk.');

        $response = $this->post('/login', [
            'email' => 'Test@Example.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registration_normalizes_uppercase_and_spaced_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Jamal Wisatawan',
            'email' => ' Jamal.Test@Example.COM ',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'jamal.test@example.com')->firstOrFail();

        $this->assertSame('wisatawan', $user->role);
        $response->assertRedirect(route('login', absolute: false));
    }
}
