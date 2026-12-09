<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentGatewayProvider;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentGatewayCredentialRequest;
use App\Models\PaymentGatewayCredential;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentGatewayController extends Controller
{
    public function index(): View
    {
        $webhookSecret = config('marathon.webhook_secret');

        return view('admin.settings.gateways', [
            'gatewayDriver' => config('marathon.gateway'),
            'webhookSecretConfigured' => is_string($webhookSecret) && $webhookSecret !== '',
            'supportedDrivers' => ['fake' => 'Local payment simulation'],
            'credentials' => PaymentGatewayCredential::query()
                ->orderBy('provider')
                ->orderBy('environment')
                ->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.gateway-form', [
            'credential' => new PaymentGatewayCredential(['environment' => 'sandbox']),
            'providers' => PaymentGatewayProvider::cases(),
        ]);
    }

    public function store(PaymentGatewayCredentialRequest $request): RedirectResponse
    {
        PaymentGatewayCredential::query()->create($request->validated());

        return redirect()->route('admin.settings.gateways')
            ->with('status', 'Gateway credentials saved encrypted. They are not active until a provider integration is implemented.');
    }

    public function edit(PaymentGatewayCredential $gatewayCredential): View
    {
        return view('admin.settings.gateway-form', [
            'credential' => $gatewayCredential,
            'providers' => PaymentGatewayProvider::cases(),
        ]);
    }

    public function update(
        PaymentGatewayCredentialRequest $request,
        PaymentGatewayCredential $gatewayCredential,
    ): RedirectResponse {
        $validated = $request->validated();

        foreach (['api_key', 'api_secret', 'webhook_secret'] as $secretField) {
            if (blank($validated[$secretField] ?? null)) {
                unset($validated[$secretField]);
            }
        }

        $gatewayCredential->update($validated);

        return redirect()->route('admin.settings.gateways')
            ->with('status', 'Gateway settings updated. Blank secret fields kept their existing values.');
    }

    public function destroy(PaymentGatewayCredential $gatewayCredential): RedirectResponse
    {
        $gatewayCredential->delete();

        return redirect()->route('admin.settings.gateways')
            ->with('status', 'Gateway credentials deleted.');
    }
}
