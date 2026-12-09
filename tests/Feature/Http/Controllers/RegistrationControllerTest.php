<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Race;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            'price_usd' => 75,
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
}
