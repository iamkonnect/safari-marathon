<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Race;
use App\Models\Registration;
use App\Services\Payments\PaymentService;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function store(StoreRegistrationRequest $request, PaymentService $payments)
    {
        $data = $request->validated();
        $race = Race::findOrFail($data['race_id']);

        if ($race->entry_cap && $race->registrations()->count() >= $race->entry_cap) {
            throw ValidationException::withMessages(['race_id' => 'This race is full.']);
        }

        $international = $data['runner_type'] === 'international';

        $registration = Registration::create([
            'reference' => 'SIM-'.strtoupper(Str::random(8)),
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'race_id' => $race->id,
            'runner_type' => $data['runner_type'],
            'payment_option' => $data['payment_option'],
            'payment_method' => $data['payment_method'],
            'currency' => $international ? 'USD' : 'TZS',
            // Prices are always calculated on the server, never trusted from the browser.
            'total_amount' => $race->priceFor($data['runner_type']),
        ]);

        return redirect()->away($payments->start($registration));
    }

    public function thanks(Registration $registration)
    {
        return view('thanks', ['registration' => $registration->load('race', 'safariAddon')]);
    }
}
