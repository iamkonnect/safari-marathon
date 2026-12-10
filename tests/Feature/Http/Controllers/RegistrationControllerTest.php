<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Race;
use App\Models\Registration;
use App\Services\Payments\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejects_removed_safari_addon_input(): void
    {
        $race = Race::create([
            'name' => 'Half Marathon',
            'distance_km' => 21.1,
            'price_tzs' => 70000,
            'active' => true,
        ]);

        $response = $this->from(route('home'))->post(route('registration.store'), [
            'full_name' => 'Test Runner',
            'email' => 'runner@example.com',
            'phone' => '+255700000000',
            'race_id' => $race->id,
            'runner_type' => 'resident',
            'safari_addon_id' => 1,
            'payment_option' => 'full',
            'payment_method' => 'mpesa',
            'accept_terms' => 1,
        ]);

        $response->assertSessionHasErrors('safari_addon_id');
        $this->assertDatabaseMissing('registrations', ['email' => 'runner@example.com']);
    }

    public function test_international_runner_registration_uses_the_tzs_race_price(): void
    {
        $race = Race::query()->create([
            'name' => 'Half Marathon',
            'distance_km' => 21.1,
            'price_tzs' => 70000,
            'active' => true,
        ]);
        $payments = Mockery::mock(PaymentService::class);
        $payments->shouldReceive('start')
            ->once()
            ->with(Mockery::on(fn (Registration $registration): bool => $registration->currency === 'TZS'
                && $registration->total_amount === 70000
                && $registration->runner_type === 'international'))
            ->andReturn('https://payments.example.test/checkout');
        $this->instance(PaymentService::class, $payments);

        $this->post(route('registration.store'), [
            'full_name' => 'International Runner',
            'email' => 'international@example.com',
            'phone' => '+255700000000',
            'race_id' => $race->id,
            'runner_type' => 'international',
            'payment_option' => 'full',
            'payment_method' => 'mpesa',
            'accept_terms' => 1,
        ])
            ->assertRedirect('https://payments.example.test/checkout');

        $this->assertDatabaseHas('registrations', [
            'email' => 'international@example.com',
            'runner_type' => 'international',
            'currency' => 'TZS',
            'total_amount' => 70000,
        ]);
    }
}
