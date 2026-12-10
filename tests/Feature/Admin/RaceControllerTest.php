<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Race;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RaceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_race_without_persisting_unvalidated_fields(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.races.store'), [
                'name' => 'Trail Run',
                'distance_km' => 15,
                'price_tzs' => 40000,
                'entry_cap' => 120,
                'active' => 1,
                'sort' => 4,
                'id' => 999,
                'created_at' => '2000-01-01 00:00:00',
            ])
            ->assertRedirect(route('admin.races.index'));

        $race = Race::query()->sole();

        $this->assertDatabaseHas('races', [
            'id' => $race->id,
            'name' => 'Trail Run',
            'active' => true,
        ]);
        $this->assertNotSame(999, $race->id);
        $this->assertNotSame('2000-01-01 00:00:00', $race->created_at->format('Y-m-d H:i:s'));
        $this->assertDatabaseHas('races', ['id' => $race->id, 'price_tzs' => 40000]);

        $this->actingAs($admin)
            ->get(route('admin.races.create'))
            ->assertOk()
            ->assertSee('Entry price (TZS)')
            ->assertDontSee('USD');
    }

    public function test_super_admin_can_deactivate_a_race_without_deleting_registration_history(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $race = Race::query()->create([
            'name' => 'Half Marathon',
            'distance_km' => 21.1,
            'price_tzs' => 70000,
            'active' => true,
            'sort' => 1,
        ]);
        $registration = Registration::query()->create([
            'reference' => 'REG-HISTORY-001',
            'full_name' => 'Historical Runner',
            'email' => 'runner@example.com',
            'phone' => '+255700000000',
            'race_id' => $race->id,
            'runner_type' => 'resident',
            'payment_option' => 'full',
            'payment_method' => 'mpesa',
            'currency' => 'TZS',
            'total_amount' => 70000,
            'paid_amount' => 0,
            'payment_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.races.update', $race), [
                'name' => 'Half Marathon',
                'distance_km' => 21.1,
                'price_tzs' => 70000,
                'entry_cap' => null,
                'active' => 0,
                'sort' => 1,
            ])
            ->assertRedirect(route('admin.races.index'));

        $this->assertDatabaseHas('races', ['id' => $race->id, 'active' => false]);
        $this->assertModelExists($registration);
    }

    public function test_invalid_race_prices_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.races.create'))
            ->post(route('admin.races.store'), [
                'name' => 'Invalid Race',
                'distance_km' => 5,
                'price_tzs' => -1,
                'sort' => 1,
            ])
            ->assertRedirect(route('admin.races.create'))
            ->assertSessionHasErrors('price_tzs');

        $this->assertDatabaseMissing('races', ['name' => 'Invalid Race']);
    }
}
