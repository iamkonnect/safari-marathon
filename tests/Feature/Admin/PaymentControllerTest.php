<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\Race;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_payments_without_modifying_them(): void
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
            'reference' => 'REG-PAYMENTS-001',
            'full_name' => 'Payments Runner',
            'email' => 'payments@example.com',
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
        $payment = Payment::query()->create([
            'registration_id' => $registration->id,
            'reference' => 'PAY-LIST-001',
            'method' => 'mpesa',
            'currency' => 'TZS',
            'amount' => 50000,
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('PAY-LIST-001')
            ->assertSee('Payments Runner')
            ->assertSee('50,000');

        $this->put(route('admin.payments.index'), ['status' => 'failed'])
            ->assertMethodNotAllowed();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'confirmed',
        ]);
    }
}
