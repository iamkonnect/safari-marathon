<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\RaceController as AdminRaceController;
use App\Http\Controllers\Admin\RaceDayController;
use App\Http\Controllers\Admin\RaceDayEventController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RequirementController;
use App\Http\Controllers\Admin\SectionController as AdminSectionController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\RegistrationController;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware('throttle:admin-login')
    ->name('admin.authenticate');

Route::middleware(['auth', EnsureSuperAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/race-day', [RaceDayController::class, 'index'])->name('race-day.index');
        Route::resource('race-day/events', RaceDayEventController::class)
            ->except(['show'])
            ->parameters(['events' => 'event'])
            ->names('race-day.events');
        Route::resource('race-day/partners', PartnerController::class)
            ->except(['show'])
            ->names('race-day.partners');
        Route::resource('requirements', RequirementController::class)->except(['show']);
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::get('/settings/reports', [ReportController::class, 'index'])->name('settings.reports');
        Route::get('/settings/reports/registrations.csv', [ReportController::class, 'registrations'])
            ->name('settings.reports.registrations');
        Route::get('/settings/reports/payments.csv', [ReportController::class, 'payments'])
            ->name('settings.reports.payments');
        Route::get('/settings/payment-gateways', [PaymentGatewayController::class, 'index'])
            ->name('settings.gateways');
        Route::get('/settings/payment-gateways/create', [PaymentGatewayController::class, 'create'])
            ->name('settings.gateways.create');
        Route::post('/settings/payment-gateways', [PaymentGatewayController::class, 'store'])
            ->name('settings.gateways.store');
        Route::get('/settings/payment-gateways/{gatewayCredential}/edit', [PaymentGatewayController::class, 'edit'])
            ->name('settings.gateways.edit');
        Route::put('/settings/payment-gateways/{gatewayCredential}', [PaymentGatewayController::class, 'update'])
            ->name('settings.gateways.update');
        Route::delete('/settings/payment-gateways/{gatewayCredential}', [PaymentGatewayController::class, 'destroy'])
            ->name('settings.gateways.destroy');
        Route::resource('settings/users', AdminUserController::class)
            ->except(['show', 'destroy'])
            ->names('settings.users');
        Route::resource('races', AdminRaceController::class)->except(['destroy', 'show']);
        Route::resource('sections', AdminSectionController::class)->only(['index', 'edit', 'update']);
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
    });

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/register', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/register/thanks/{registration:reference}', [RegistrationController::class, 'thanks'])->name('registration.thanks');

// Excluded from CSRF in bootstrap/app.php (see README).
Route::post('/webhooks/payments', [PaymentWebhookController::class, 'handle'])->name('webhooks.payments');

if (app()->isLocal()) {
    Route::get('/dev/pay/{payment:reference}', [PaymentWebhookController::class, 'simulate'])->name('dev.pay');
}
