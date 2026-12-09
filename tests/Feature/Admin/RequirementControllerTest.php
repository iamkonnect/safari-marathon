<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\MarathonRequirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequirementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_runner_requirement(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.requirements.store'), [
                'title' => 'Runner identification',
                'details' => 'Bring photo identification to registration.',
                'category' => 'runner',
                'active' => 1,
                'sort' => 1,
            ])
            ->assertRedirect(route('admin.requirements.index'));

        $requirement = MarathonRequirement::query()->sole();

        $this->assertDatabaseHas('marathon_requirements', [
            'id' => $requirement->id,
            'title' => 'Runner identification',
            'category' => 'runner',
            'active' => true,
        ]);
    }
}
