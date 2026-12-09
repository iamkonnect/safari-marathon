<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Race;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_csv_export_escapes_spreadsheet_formulas(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $race = Race::query()->create([
            'name' => 'City Run',
            'distance_km' => 10,
            'price_tzs' => 50000,
            'price_usd' => 50,
            'active' => true,
            'sort' => 2,
        ]);
        Registration::query()->create([
            'reference' => 'REG-REPORT-001',
            'full_name' => '=HYPERLINK("https://example.com")',
            'email' => 'report@example.com',
            'phone' => '+255700000000',
            'race_id' => $race->id,
            'runner_type' => 'resident',
            'payment_option' => 'full',
            'payment_method' => 'mpesa',
            'currency' => 'TZS',
            'total_amount' => 50000,
            'paid_amount' => 0,
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.settings.reports.registrations'));

        $response->assertOk()->assertDownload('registrations.csv');

        $content = $response->streamedContent();

        $this->assertStringContainsString('REG-REPORT-001', $content);
        $this->assertStringContainsString("'=HYPERLINK", $content);
    }
}
