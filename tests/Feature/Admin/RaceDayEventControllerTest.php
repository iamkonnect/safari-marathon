<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\RaceDayEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RaceDayEventControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_race_day_schedule_item(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.race-day.events.store'), [
                'title' => 'Race briefing',
                'starts_at' => '2026-12-10T07:00',
                'location' => 'Arusha Stadium',
                'description' => 'Runner briefing',
                'visible' => 1,
                'sort' => 1,
            ])
            ->assertRedirect(route('admin.race-day.events.index'));

        $event = RaceDayEvent::query()->sole();

        $this->assertDatabaseHas('race_day_events', [
            'id' => $event->id,
            'title' => 'Race briefing',
            'location' => 'Arusha Stadium',
            'visible' => true,
        ]);
    }
}
