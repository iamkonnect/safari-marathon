<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'distance_km' => ['required', 'numeric', 'gt:0', 'lt:1000'],
            'price_tzs' => ['required', 'integer', 'min:0'],
            'price_usd' => ['required', 'integer', 'min:0'],
            'entry_cap' => ['nullable', 'integer', 'min:1'],
            'active' => ['sometimes', 'boolean'],
            'sort' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
