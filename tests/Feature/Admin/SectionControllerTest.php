<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_super_admin_can_upload_replace_and_remove_the_homepage_hero_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $section = Section::query()->where('key', 'hero')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.sections.index'))
            ->assertOk()
            ->assertSee('Homepage hero image');

        $this->get(route('admin.sections.edit', $section))
            ->assertOk()
            ->assertSee('name="image"', false);

        $this->put(route('admin.sections.update', $section), [
            'image' => UploadedFile::fake()->image('hero.png'),
        ])
            ->assertRedirect(route('admin.sections.index'));

        $section->refresh();
        $originalImagePath = $section->image_path;

        $this->assertNotNull($originalImagePath);
        Storage::disk('public')->assertExists($originalImagePath);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($originalImagePath), false)
            ->assertDontSee('<svg class="scene"', false);

        $this->put(route('admin.sections.update', $section), [
            'image' => UploadedFile::fake()->image('replacement.png'),
        ])->assertRedirect(route('admin.sections.index'));

        $section->refresh();
        $replacementImagePath = $section->image_path;

        $this->assertNotNull($replacementImagePath);
        $this->assertNotSame($originalImagePath, $replacementImagePath);
        Storage::disk('public')->assertMissing($originalImagePath);
        Storage::disk('public')->assertExists($replacementImagePath);

        $this->put(route('admin.sections.update', $section), [
            'remove_image' => 1,
        ])->assertRedirect(route('admin.sections.index'));

        $section->refresh();

        $this->assertNull($section->image_path);
        Storage::disk('public')->assertMissing($replacementImagePath);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<svg class="scene"', false);
    }

    public function test_hero_image_upload_rejects_svg_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $section = Section::query()->where('key', 'hero')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.sections.edit', $section))
            ->put(route('admin.sections.update', $section), [
                'image' => UploadedFile::fake()->create('hero.svg', 1, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertNull($section->refresh()->image_path);
        Storage::disk('public')->assertDirectoryEmpty('hero');
    }
}
