<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

/** Local development only: a page that lets you "approve" a payment. */
class FakeGateway implements PaymentGateway
{
    public function initiate(Payment $payment): array
    {
        return [
            'redirect_url' => route('dev.pay', $payment->reference),
            'gateway_reference' => 'FAKE-' . $payment->reference,
        ];
    }

    public function verifyWebhook(Request $request): bool
    {
        return app()->isLocal();
    }

    public function parseWebhook(Request $request): array
    {
        return [
            'reference' => $request->input('reference'),
            'gateway_reference' => $request->input('gateway_reference'),
            'status' => $request->input('status', 'confirmed'),
        ];
    }
}
