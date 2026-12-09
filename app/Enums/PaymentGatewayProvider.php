<?php

namespace App\Enums;

enum PaymentGatewayProvider: string
{
    case Dpo = 'dpo';
    case Selcom = 'selcom';
    case Flutterwave = 'flutterwave';
    case Pesapal = 'pesapal';
    case AzamPay = 'azampay';
    case Stripe = 'stripe';
    case PayPal = 'paypal';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Dpo => 'DPO',
            self::Selcom => 'Selcom',
            self::Flutterwave => 'Flutterwave',
            self::Pesapal => 'Pesapal',
            self::AzamPay => 'AzamPay',
            self::Stripe => 'Stripe',
            self::PayPal => 'PayPal',
            self::Other => 'Other',
        };
    }
}
