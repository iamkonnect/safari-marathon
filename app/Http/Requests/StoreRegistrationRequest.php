<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30'],
            'race_id' => ['required', Rule::exists('races', 'id')->where('active', true)],
            'runner_type' => ['required', Rule::in(['resident', 'international'])],
            'safari_addon_id' => ['prohibited'],
            'payment_option' => ['required', Rule::in(['full', 'deposit'])],
            'payment_method' => ['required', Rule::in(['mpesa', 'tigopesa', 'airtel', 'mixx', 'card'])],
            'accept_terms' => ['accepted'],
        ];
    }
}
