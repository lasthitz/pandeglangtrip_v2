<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seed_users_authenticate_and_redirect_by_role(): void
    {
        foreach (['wisatawan' => '/dashboard', 'pengelola' => '/pengelola/dashboard'] as $role => $url) {
            $user = User::where('email', $role.'@example.com')->firstOrFail();
            $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($url);
            $this->assertAuthenticatedAs($user);
            $this->post('/logout');
        }
    }

    public function test_registration_roles_are_server_assigned(): void
    {
        $this->post('/register', ['name' => 'Traveler', 'email' => 'new@example.com', 'password' => 'password', 'password_confirmation' => 'password', 'role' => 'pengelola'])->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'wisatawan']);
        $this->post('/logout');
        $this->post('/register/pengelola', ['name' => 'Owner', 'business_name' => 'Local Trips', 'email' => 'owner-new@example.com', 'password' => 'password', 'password_confirmation' => 'password'])->assertRedirect('/pengelola/dashboard');
        $owner = User::where('email', 'owner-new@example.com')->firstOrFail();
        $this->assertSame('Local Trips', $owner->pengelolaProfile->business_name);
        $this->get('/dashboard')->assertForbidden();
        $this->get('/pengelola/dashboard')->assertOk();
    }
}
