<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/rooms')->assertRedirect(route('login'));
        $this->get('/expenses')->assertRedirect(route('login'));
        $this->get('/staff')->assertRedirect(route('login'));
    }

    public function test_public_pages_remain_accessible(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_admin_can_log_in_and_log_out(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk();
        $this->get('/rooms')->assertOk();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_non_admin_account_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'staff@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_all_kept_admin_pages_render_for_an_admin(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['dashboard', 'reservations', 'front-desk', 'accounting', 'reports', 'guests'] as $page) {
            $this->actingAs($admin)->get('/'.$page)->assertOk();
        }
    }

    public function test_removed_admin_pages_are_no_longer_available(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/housekeeping')
            ->assertNotFound();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/maintenance')
            ->assertNotFound();
    }
}
