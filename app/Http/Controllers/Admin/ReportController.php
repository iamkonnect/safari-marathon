<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $confirmedPaymentTotals = Payment::query()
            ->where('status', 'confirmed')
            ->select('currency', DB::raw('SUM(amount) as total'))
            ->groupBy('currency')
            ->pluck('total', 'currency');

        return view('admin.settings.reports', [
            'registrationCount' => Registration::query()->count(),
            'paidRegistrationCount' => Registration::query()->where('payment_status', 'paid')->count(),
            'pendingPaymentCount' => Payment::query()->where('status', 'initiated')->count(),
            'confirmedPaymentTotals' => $confirmedPaymentTotals,
        ]);
    }

    public function registrations(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            fputcsv($output, ['Reference', 'Name', 'Email', 'Phone', 'Race', 'Currency', 'Total', 'Paid', 'Status', 'Registered at']);

            Registration::query()
                ->with('race')
                ->orderBy('id')
                ->chunkById(500, function ($registrations) use ($output): void {
                    foreach ($registrations as $registration) {
                        fputcsv($output, [
                            $this->csvValue($registration->reference),
                            $this->csvValue($registration->full_name),
                            $this->csvValue($registration->email),
                            $this->csvValue($registration->phone),
                            $this->csvValue($registration->race->name),
                            $registration->currency,
                            $registration->total_amount,
                            $registration->paid_amount,
                            $registration->payment_status->value,
                            $registration->created_at->toIso8601String(),
                        ]);
                    }
                });

            fclose($output);
        }, 'registrations.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function payments(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            fputcsv($output, ['Reference', 'Registration', 'Name', 'Email', 'Method', 'Currency', 'Amount', 'Status', 'Confirmed at']);

            Payment::query()
                ->with(['registration:id,reference,full_name,email'])
                ->orderBy('id')
                ->chunkById(500, function ($payments) use ($output): void {
                    foreach ($payments as $payment) {
                        fputcsv($output, [
                            $this->csvValue($payment->reference),
                            $this->csvValue($payment->registration->reference),
                            $this->csvValue($payment->registration->full_name),
                            $this->csvValue($payment->registration->email),
                            $this->csvValue($payment->method),
                            $payment->currency,
                            $payment->amount,
                            $this->csvValue($payment->status),
                            $payment->confirmed_at?->toIso8601String(),
                        ]);
                    }
                });

            fclose($output);
        }, 'payments.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csvValue(string $value): string
    {
        return preg_match('/^[\t\r\n ]*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }
}
