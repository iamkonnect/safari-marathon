<?php

namespace App\Http\Requests;

use App\Models\Section;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isHeroSection = $this->route('section') instanceof Section
            && $this->route('section')->key === 'hero';

        return [
            'title' => $isHeroSection ? ['prohibited'] : ['required', 'string', 'max:255'],
            'body' => $isHeroSection ? ['prohibited'] : ['nullable', 'string', 'max:20000'],
            'visible' => $isHeroSection ? ['prohibited'] : ['sometimes', 'boolean'],
            'image' => $isHeroSection
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
                : ['prohibited'],
            'remove_image' => $isHeroSection ? ['sometimes', 'boolean'] : ['prohibited'],
        ];
    }
}
