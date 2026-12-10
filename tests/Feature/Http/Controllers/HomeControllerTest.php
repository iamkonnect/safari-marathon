<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Partner;
use Database\Seeders\MarathonContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_about_and_remaining_distances_without_removed_options(): void
    {
        $this->seed(MarathonContentSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('About the race')
            ->assertDontSee('42.2')
            ->assertDontSee('Full Marathon')
            ->assertDontSee('Safari add-on')
            ->assertDontSee('safari_addon_id')
            ->assertDontSee('Add a safari')
            ->assertSee('Half Marathon')
            ->assertSee('21.1')
            ->assertSee('City Run')
            ->assertSee('10')
            ->assertSee('Family Fun Run')
            ->assertSee('5')
            ->assertSee('TZS')
            ->assertDontSee('USD')
            ->assertDontSee('US$');
    }

    public function test_active_partner_logos_are_sorted_and_displayed_before_the_footer(): void
    {
        Storage::fake('public');
        $firstLogoPath = 'partners/first-partner.png';
        Storage::disk('public')->put($firstLogoPath, 'logo image data');

        Partner::query()->create([
            'name' => 'Zebra Sponsor',
            'active' => true,
            'sort' => 2,
            'logo_path' => 'partners/zebra.png',
        ]);
        Partner::query()->create([
            'name' => 'Alpha Sponsor',
            'active' => true,
            'sort' => 1,
            'logo_path' => $firstLogoPath,
        ]);
        Partner::query()->create([
            'name' => 'Inactive Sponsor',
            'active' => false,
            'sort' => 0,
        ]);

        $response = $this->get('/');
        $response->assertOk()->assertSee('Our partners');

        $content = $response->getContent();

        $this->assertStringContainsString(Storage::disk('public')->url($firstLogoPath), $content);
        $this->assertStringNotContainsString('Inactive Sponsor', $content);
        $this->assertTrue(strpos($content, 'Alpha Sponsor') < strpos($content, 'Zebra Sponsor'));
        $this->assertTrue(strpos($content, 'Our partners') < strpos($content, '<footer'));
    }
}
