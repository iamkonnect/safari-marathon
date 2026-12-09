<?php

namespace App\Services\Payments;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    /** Amount to collect now: the full total, or the deposit. */
    public function amountDue(Registration $r): int
    {
        if ($r->payment_option === 'deposit' && $r->paid_amount === 0) {
            return (int) ceil($r->total_amount * config('marathon.deposit_percent') / 100);
        }

        return $r->balance();
    }

    /** Create a payment record and ask the gateway to start it. Returns the URL to send the runner to. */
    public function start(Registration $r): string
    {
        $payment = $r->payments()->create([
            'reference' => 'PAY-' . strtoupper(Str::random(10)),
            'method' => $r->payment_method,
            'currency' => $r->currency,
            'amount' => $this->amountDue($r),
        ]);

        $result = GatewayManager::driver()->initiate($payment);
        $payment->update(['gateway_reference' => $result['gateway_reference'] ?? null]);

        return $result['redirect_url'];
    }

    /** Safe to call twice: a confirmed payment is never counted again. */
    public function confirm(Payment $payment, ?string $gatewayReference = null, array $raw = []): void
    {
        DB::transaction(function () use ($payment, $gatewayReference, $raw) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();
            if ($payment->status === 'confirmed') {
                return;
            }

            $payment->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'gateway_reference' => $gatewayReference ?? $payment->gateway_reference,
                'raw' => $raw ?: null,
            ]);

            $payment->registration->refreshPaymentStatus();
            // TODO: queue confirmation email + SMS with the QR pass here.
        });
    }

    public function fail(Payment $payment, array $raw = []): void
    {
        if ($payment->status === 'initiated') {
            $payment->update(['status' => 'failed', 'raw' => $raw ?: null]);
        }
    }
}
