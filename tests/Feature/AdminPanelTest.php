<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the homepage returns HTTP 200 and contains the application name.
     */
    public function test_homepage_returns_successful_response_and_contains_app_name(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(config('app.name'));
    }

    /**
     * Test that an unauthenticated request to /admin redirects to the login page.
     */
    public function test_unauthenticated_request_to_admin_redirects_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    /**
     * Test that the seeded administrator can authenticate.
     */
    public function test_seeded_administrator_can_authenticate(): void
    {
        $this->artisan('app:create-admin', [
            '--name' => 'Local Administrator',
            '--email' => 'admin@example.test',
            '--password' => 'password',
        ]);

        $this->assertTrue(auth()->attempt([
            'email' => 'admin@example.test',
            'password' => 'password',
        ]));

        $this->assertAuthenticated();
    }

    /**
     * Test that an authenticated administrator can access the Filament panel.
     */
    public function test_authenticated_administrator_can_access_filament_panel(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
    }
}
