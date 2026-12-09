<?php

namespace App\Http\Requests;

use App\Enums\PaymentGatewayProvider;
use App\Enums\UserRole;
use App\Models\PaymentGatewayCredential;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentGatewayCredentialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(UserRole::SuperAdmin) === true
            && $this->user()->active;
    }

    public function rules(): array
    {
        $gatewayCredential = $this->route('gatewayCredential');
        $uniqueProvider = Rule::unique('payment_gateway_credentials', 'provider')
            ->where('environment', $this->input('environment'));

        if ($gatewayCredential instanceof PaymentGatewayCredential) {
            $uniqueProvider->ignore($gatewayCredential->getKey());
        }

        $apiKeyRequirement = $this->isMethod('POST') ? 'required_without:api_secret' : 'nullable';
        $apiSecretRequirement = $this->isMethod('POST') ? 'required_without:api_key' : 'nullable';

        return [
            'provider' => [
                'required',
                Rule::in(array_column(PaymentGatewayProvider::cases(), 'value')),
                $uniqueProvider,
            ],
            'custom_provider_name' => [
                'exclude_unless:provider,other',
                'required_if:provider,other',
                'string',
                'max:255',
            ],
            'environment' => ['required', Rule::in(['sandbox', 'live'])],
            'merchant_id' => ['nullable', 'string', 'max:255'],
            'api_base_url' => ['nullable', 'url', 'starts_with:https://', 'max:2048'],
            'api_key' => [$apiKeyRequirement, 'nullable', 'string', 'max:10000'],
            'api_secret' => [$apiSecretRequirement, 'nullable', 'string', 'max:10000'],
            'webhook_secret' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
