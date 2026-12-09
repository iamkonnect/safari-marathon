<?php

namespace App\Services\Payments;

use InvalidArgumentException;

class GatewayManager
{
    public static function driver(): PaymentGateway
    {
        return match (config('marathon.gateway')) {
            'fake' => new FakeGateway(),
            // 'selcom' => new SelcomGateway(),
            // 'flutterwave' => new FlutterwaveGateway(),
            default => throw new InvalidArgumentException('Unknown payment gateway: ' . config('marathon.gateway')),
        };
    }
}
