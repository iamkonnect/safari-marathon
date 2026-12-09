<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PartnerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_contact_data_is_saved_and_escaped_in_the_admin_list(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $dangerousName = '<script>alert(1)</script>';

        $this->actingAs($admin)
            ->post(route('admin.race-day.partners.store'), [
                'name' => $dangerousName,
                'contact_name' => 'Partner Contact',
                'email' => 'partner@example.com',
                'phone' => '+255700000000',
                'website' => 'https://example.com',
                'description' => 'Event partner',
                'active' => 1,
                'sort' => 1,
            ])
            ->assertRedirect(route('admin.race-day.partners.index'));

        $partner = Partner::query()->sole();

        $this->assertDatabaseHas('partners', [
            'id' => $partner->id,
            'email' => 'partner@example.com',
        ]);

        $this->get(route('admin.race-day.partners.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee($dangerousName, false);
    }

    public function test_super_admin_can_upload_replace_and_remove_a_partner_logo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.race-day.partners.store'), [
                'name' => 'Safari Sponsor',
                'active' => 1,
                'sort' => 0,
                'logo' => UploadedFile::fake()->image('sponsor.png'),
            ])
            ->assertRedirect(route('admin.race-day.partners.index'));

        $partner = Partner::query()->sole();
        $originalLogoPath = $partner->logo_path;

        $this->assertNotNull($originalLogoPath);
        Storage::disk('public')->assertExists($originalLogoPath);

        $this->actingAs($admin)
            ->put(route('admin.race-day.partners.update', $partner), [
                'name' => 'Safari Sponsor',
                'active' => 1,
                'sort' => 0,
                'logo' => UploadedFile::fake()->image('replacement.png'),
            ])
            ->assertRedirect(route('admin.race-day.partners.index'));

        $partner->refresh();
        $replacementLogoPath = $partner->logo_path;

        $this->assertNotNull($replacementLogoPath);
        $this->assertNotSame($originalLogoPath, $replacementLogoPath);
        Storage::disk('public')->assertMissing($originalLogoPath);
        Storage::disk('public')->assertExists($replacementLogoPath);

        $this->actingAs($admin)
            ->put(route('admin.race-day.partners.update', $partner), [
                'name' => 'Safari Sponsor',
                'active' => 1,
                'sort' => 0,
                'remove_logo' => 1,
            ])
            ->assertRedirect(route('admin.race-day.partners.index'));

        $partner->refresh();

        $this->assertNull($partner->logo_path);
        Storage::disk('public')->assertMissing($replacementLogoPath);
    }

    public function test_partner_logo_upload_rejects_svg_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.race-day.partners.create'))
            ->post(route('admin.race-day.partners.store'), [
                'name' => 'Unsafe Sponsor',
                'active' => 1,
                'sort' => 0,
                'logo' => UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('logo');

        $this->assertDatabaseCount('partners', 0);
    }
}
