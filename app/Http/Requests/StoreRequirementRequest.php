<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequirementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'details' => ['required', 'string', 'max:5000'],
            'category' => ['required', Rule::in(['runner', 'event'])],
            'active' => ['required', 'boolean'],
            'sort' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
