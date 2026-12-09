<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\Race;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_registration_and_payment_details_read_only(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $race = Race::query()->create([
            'name' => 'City Run',
            'distance_km' => 10,
            'price_tzs' => 50000,
            'price_usd' => 50,
            'active' => true,
            'sort' => 2,
        ]);
        $registration = Registration::query()->create([
            'reference' => 'REG-READONLY-001',
            'full_name' => 'Read Only Runner',
            'email' => 'readonly@example.com',
            'phone' => '+255700000000',
            'race_id' => $race->id,
            'runner_type' => 'resident',
            'payment_option' => 'full',
            'payment_method' => 'mpesa',
            'currency' => 'TZS',
            'total_amount' => 50000,
            'paid_amount' => 50000,
            'payment_status' => 'paid',
        ]);
        Payment::query()->create([
            'registration_id' => $registration->id,
            'reference' => 'PAY-READONLY-001',
            'gateway_reference' => 'GATEWAY-001',
            'method' => 'mpesa',
            'currency' => 'TZS',
            'amount' => 50000,
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.registrations.index', ['search' => 'readonly@example.com']))
            ->assertOk()
            ->assertSee('REG-READONLY-001')
            ->assertSee('Read Only Runner');

        $this->get(route('admin.registrations.show', $registration))
            ->assertOk()
            ->assertSee('PAY-READONLY-001')
            ->assertSee('GATEWAY-001')
            ->assertSee('50,000');

        $this->post(route('admin.registrations.show', $registration))
            ->assertMethodNotAllowed();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'paid_amount' => 50000,
        ]);
    }
}
