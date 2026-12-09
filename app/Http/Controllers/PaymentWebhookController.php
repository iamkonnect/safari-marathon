<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\Payments\GatewayManager;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    /** The gateway calls this. A runner is only marked paid after this succeeds. */
    public function handle(Request $request, PaymentService $payments)
    {
        $gateway = GatewayManager::driver();
        abort_unless($gateway->verifyWebhook($request), 401);

        $event = $gateway->parseWebhook($request);
        $payment = Payment::where('reference', $event['reference'])->firstOrFail();

        $event['status'] === 'confirmed'
            ? $payments->confirm($payment, $event['gateway_reference'] ?? null, $request->all())
            : $payments->fail($payment, $request->all());

        return response()->json(['ok' => true]);
    }

    /** Local only: approve a fake payment and send the runner to the thank-you page. */
    public function simulate(Payment $payment, PaymentService $payments)
    {
        abort_unless(app()->isLocal(), 404);
        $payments->confirm($payment, 'FAKE-' . $payment->reference);

        return redirect()->route('registration.thanks', $payment->registration->reference);
    }
}
