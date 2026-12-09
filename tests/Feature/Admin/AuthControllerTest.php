<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-value',
            'role' => UserRole::SuperAdmin,
            'active' => true,
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.authenticate'), [
                'email' => 'admin@example.com',
                'password' => 'a-strong-password-value',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_non_admin_and_inactive_accounts_cannot_sign_in(): void
    {
        User::factory()->create([
            'email' => 'organiser@example.com',
            'password' => 'a-strong-password-value',
            'role' => UserRole::Organiser,
            'active' => true,
        ]);
        User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'a-strong-password-value',
            'role' => UserRole::SuperAdmin,
            'active' => false,
        ]);

        foreach (['organiser@example.com', 'inactive@example.com'] as $email) {
            $this->from(route('admin.login'))
                ->post(route('admin.authenticate'), [
                    'email' => $email,
                    'password' => 'a-strong-password-value',
                ])
                ->assertRedirect(route('admin.login'))
                ->assertSessionHasErrors('email');

            $this->assertGuest();
        }
    }

    public function test_unauthenticated_requests_redirect_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_non_admin_is_forbidden_from_admin_routes(): void
    {
        $organiser = User::factory()->create([
            'role' => UserRole::Organiser,
            'active' => true,
        ]);

        $this->actingAs($organiser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_deactivated_admin_is_signed_out_on_the_next_admin_request(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
            'active' => true,
        ]);
        $this->actingAs($admin);

        $admin->update(['active' => false]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post(route('admin.authenticate'), [
                'email' => 'unknown@example.com',
                'password' => 'incorrect-password',
            ])->assertRedirect();
        }

        $this->post(route('admin.authenticate'), [
            'email' => 'unknown@example.com',
            'password' => 'incorrect-password',
        ])->assertTooManyRequests();
    }
}
