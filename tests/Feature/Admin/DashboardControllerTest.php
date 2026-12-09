<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\Race;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_registration_and_confirmed_payment_totals(): void
    {
        $this->travelTo('2026-12-08 12:00:00');

        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $race = Race::query()->create([
            'name' => 'Family Fun Run',
            'distance_km' => 5,
            'price_tzs' => 25000,
            'price_usd' => 25,
            'active' => true,
            'sort' => 3,
        ]);
        $registration = Registration::query()->create([
            'reference' => 'REG-DASHBOARD-001',
            'full_name' => 'Paid Runner',
            'email' => 'paid@example.com',
            'phone' => '+255700000000',
            'race_id' => $race->id,
            'runner_type' => 'resident',
            'payment_option' => 'full',
            'payment_method' => 'mpesa',
            'currency' => 'TZS',
            'total_amount' => 25000,
            'paid_amount' => 25000,
            'payment_status' => 'paid',
        ]);
        Payment::query()->create([
            'registration_id' => $registration->id,
            'reference' => 'PAY-DASHBOARD-001',
            'method' => 'mpesa',
            'currency' => 'TZS',
            'amount' => 25000,
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);
        Payment::query()->create([
            'registration_id' => $registration->id,
            'reference' => 'PAY-DASHBOARD-002',
            'method' => 'mpesa',
            'currency' => 'TZS',
            'amount' => 5000,
            'status' => 'initiated',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Registrations')
            ->assertSee('Revenue (TZS)')
            ->assertSee('Active races')
            ->assertSee('Pending payments')
            ->assertSee('Registrations per week')
            ->assertSee('Week of Dec 7: 1 registration', false)
            ->assertSee('25,000');
    }
}
