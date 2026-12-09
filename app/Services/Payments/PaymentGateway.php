<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

/**
 * Every gateway (Selcom, Flutterwave, DPO ...) implements this.
 * Add one class per provider, then register it in GatewayManager.
 */
interface PaymentGateway
{
    /** Start a payment. Return ['redirect_url' => string, 'gateway_reference' => ?string]. */
    public function initiate(Payment $payment): array;

    /** Check the webhook is genuinely from the gateway (signature / secret). */
    public function verifyWebhook(Request $request): bool;

    /** Normalise the webhook: ['reference' => our ref, 'gateway_reference' => ?, 'status' => confirmed|failed]. */
    public function parseWebhook(Request $request): array;
}
