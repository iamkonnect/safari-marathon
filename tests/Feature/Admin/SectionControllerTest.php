<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_edit_content_without_changing_the_section_key_and_public_output_is_escaped(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $section = Section::query()->create([
            'key' => 'about',
            'title' => 'About the race',
            'body' => 'Original copy',
            'visible' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.sections.update', $section), [
                'title' => 'About <script>alert("x")</script>',
                'body' => 'Updated <script>alert("x")</script> copy',
                'visible' => 1,
                'key' => 'terms',
            ])
            ->assertRedirect(route('admin.sections.index'));

        $this->assertDatabaseHas('sections', [
            'id' => $section->id,
            'key' => 'about',
            'title' => 'About <script>alert("x")</script>',
            'visible' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("x")</script>', false);
    }
}
