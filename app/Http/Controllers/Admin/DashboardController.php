<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Race;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $firstWeek = now()->startOfWeek(Carbon::MONDAY)->subWeeks(7);
        $weekStarts = collect(range(0, 7))
            ->map(fn (int $week): Carbon => $firstWeek->copy()->addWeeks($week));

        $registrationsByWeek = Registration::query()
            ->where('created_at', '>=', $weekStarts->first())
            ->get(['created_at'])
            ->groupBy(fn (Registration $registration): string => $registration->created_at
                ->copy()
                ->startOfWeek(Carbon::MONDAY)
                ->toDateString());

        $weeklyRegistrationCounts = $weekStarts->map(function (Carbon $weekStart) use ($registrationsByWeek): array {
            return [
                'label' => $weekStart->format('M j'),
                'count' => $registrationsByWeek->get($weekStart->toDateString(), collect())->count(),
            ];
        });

        $maximumWeeklyRegistrations = max(1, $weeklyRegistrationCounts->max('count'));

        $weeklyRegistrations = $weeklyRegistrationCounts
            ->map(fn (array $week): array => $week + [
                'height' => $week['count'] === 0 ? 0 : (int) round($week['count'] / $maximumWeeklyRegistrations * 100),
            ])
            ->all();

        $revenueTzs = Payment::query()
            ->where('status', 'confirmed')
            ->where('currency', 'TZS')
            ->sum('amount');

        return view('admin.dashboard', [
            'registrationCount' => Registration::query()->count(),
            'activeRaceCount' => Race::query()->where('active', true)->count(),
            'revenueTzs' => $revenueTzs,
            'pendingPaymentCount' => Payment::query()->where('status', 'initiated')->count(),
            'weeklyRegistrations' => $weeklyRegistrations,
        ]);
    }
}
