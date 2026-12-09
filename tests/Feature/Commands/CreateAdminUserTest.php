<?php

namespace Tests\Feature\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_an_admin_from_hidden_password_prompts(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Admin name', 'Race Administrator')
            ->expectsQuestion('Admin email', 'admin@example.com')
            ->expectsQuestion('Password', 'strong-password-value')
            ->expectsQuestion('Confirm password', 'strong-password-value')
            ->assertSuccessful();

        $user = User::query()->sole();

        $this->assertSame('Race Administrator', $user->name);
        $this->assertSame(UserRole::SuperAdmin, $user->role);
        $this->assertTrue($user->active);
        $this->assertTrue(password_verify('strong-password-value', $user->password));
    }

    public function test_command_rejects_a_short_password_without_creating_an_admin(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Admin name', 'Race Administrator')
            ->expectsQuestion('Admin email', 'admin@example.com')
            ->expectsQuestion('Password', 'short')
            ->expectsQuestion('Confirm password', 'short')
            ->expectsOutputToContain('at least 12 characters')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);
    }
}
