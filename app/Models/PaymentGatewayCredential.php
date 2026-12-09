<?php

namespace App\Models;

use App\Enums\PaymentGatewayProvider;
use Illuminate\Database\Eloquent\Model;

class PaymentGatewayCredential extends Model
{
    protected $fillable = [
        'provider',
        'custom_provider_name',
        'environment',
        'merchant_id',
        'api_base_url',
        'api_key',
        'api_secret',
        'webhook_secret',
    ];

    protected $hidden = ['api_key', 'api_secret', 'webhook_secret'];

    protected function casts(): array
    {
        return [
            'provider' => PaymentGatewayProvider::class,
            'api_key' => 'encrypted',
            'api_secret' => 'encrypted',
            'webhook_secret' => 'encrypted',
        ];
    }

    public function displayProviderName(): string
    {
        return $this->provider === PaymentGatewayProvider::Other
            ? $this->custom_provider_name
            : $this->provider->label();
    }
}
