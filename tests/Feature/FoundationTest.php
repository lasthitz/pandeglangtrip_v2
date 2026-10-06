<?php

namespace Tests\Feature;

use Tests\TestCase;

class FoundationTest extends TestCase
{
    public function test_public_auth_pages_and_guest_dashboard_protection(): void
    {
        $this->withoutVite();
        foreach (['/', '/login', '/register', '/register/pengelola'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/pengelola/dashboard')->assertRedirect('/login');
    }
}
