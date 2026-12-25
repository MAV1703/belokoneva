<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_is_logged_out_on_login_page(): void
    {
        $user = User::create([
            'name' => 'Админ',
            'email' => 'admin@test.local',
            'password' => 'password',
            'status' => 'admin',
        ]);

        $this->actingAs($user)
            ->get('/login')
            ->assertOk();

        $this->assertGuest();
    }

    public function test_guest_sees_login_page(): void
    {
        $this->get('/login')->assertOk();
    }
}
