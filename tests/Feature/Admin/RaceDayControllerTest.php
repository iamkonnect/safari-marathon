<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Partner;
use App\Models\RaceDayEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RaceDayControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_race_day_hub_links_to_schedule_and_partner_management(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        RaceDayEvent::query()->create(['title' => 'Runner briefing', 'sort' => 1]);
        Partner::query()->create(['name' => 'Local Partner', 'active' => true, 'sort' => 1]);

        $this->actingAs($admin)
            ->get(route('admin.race-day.index'))
            ->assertOk()
            ->assertSee('Event schedule')
            ->assertSee('Partner directory')
            ->assertSee(route('admin.race-day.events.index'))
            ->assertSee(route('admin.race-day.partners.index'));
    }
}
