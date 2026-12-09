<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_user_with_a_selected_role(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.settings.users.store'), [
                'name' => 'Race Organiser',
                'email' => 'organiser@example.com',
                'role' => UserRole::Organiser->value,
                'password' => 'strong-user-password',
                'password_confirmation' => 'strong-user-password',
                'active' => 1,
            ])
            ->assertRedirect(route('admin.settings.users.index'));

        $user = User::query()->where('email', 'organiser@example.com')->sole();

        $this->assertSame(UserRole::Organiser, $user->role);
        $this->assertTrue($user->active);
        $this->assertTrue(Hash::check('strong-user-password', $user->password));
    }

    public function test_last_active_super_admin_cannot_remove_their_own_admin_access(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.settings.users.edit', $admin))
            ->put(route('admin.settings.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => UserRole::Organiser->value,
                'active' => 1,
            ])
            ->assertRedirect(route('admin.settings.users.edit', $admin))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => UserRole::SuperAdmin->value,
            'active' => true,
        ]);
    }
}
