<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\PaymentGatewayCredential;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PaymentGatewayControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_gateway_status_is_shown_without_exposing_the_webhook_secret(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        config(['marathon.gateway' => 'fake', 'marathon.webhook_secret' => 'private-test-secret']);

        $this->actingAs($admin)
            ->get(route('admin.settings.gateways'))
            ->assertOk()
            ->assertSee('fake')
            ->assertSee('Configured (value hidden)')
            ->assertDontSee('private-test-secret');
    }

    public function test_super_admin_can_save_encrypted_dpo_credentials_without_exposing_them(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.settings.gateways.store'), [
                'provider' => 'dpo',
                'environment' => 'sandbox',
                'merchant_id' => 'merchant-123',
                'api_key' => 'dpo-public-key',
                'api_secret' => 'private-dpo-secret',
                'webhook_secret' => 'private-dpo-webhook',
            ])
            ->assertRedirect(route('admin.settings.gateways'));

        $credential = PaymentGatewayCredential::query()->sole();

        $this->assertSame('dpo-public-key', $credential->api_key);
        $this->assertSame('private-dpo-secret', $credential->api_secret);
        $this->assertNotSame('private-dpo-secret', DB::table('payment_gateway_credentials')->value('api_secret'));

        $this->actingAs($admin)
            ->get(route('admin.settings.gateways'))
            ->assertOk()
            ->assertSee('DPO')
            ->assertSee('Saved (hidden)')
            ->assertDontSee('dpo-public-key')
            ->assertDontSee('private-dpo-secret')
            ->assertDontSee('private-dpo-webhook');
    }

    public function test_gateway_form_offers_dpo_and_other_providers(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.settings.gateways.create'))
            ->assertOk()
            ->assertSee('DPO')
            ->assertSee('Selcom')
            ->assertSee('Flutterwave')
            ->assertSee('Other');
    }

    public function test_custom_provider_and_merchant_names_are_escaped_in_the_gateway_list(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $this->actingAs($admin)
            ->post(route('admin.settings.gateways.store'), [
                'provider' => 'other',
                'custom_provider_name' => 'Gateway <img src=x onerror=alert(1)>',
                'environment' => 'sandbox',
                'merchant_id' => 'Merchant <script>alert(1)</script>',
                'api_key' => 'test-key',
            ])
            ->assertRedirect(route('admin.settings.gateways'));

        $response = $this->actingAs($admin)->get(route('admin.settings.gateways'));

        $response->assertOk();
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $response->getContent());
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $response->getContent());
        $this->assertStringNotContainsString('<script>alert(1)</script>', $response->getContent());
    }

    public function test_updating_gateway_settings_with_blank_secrets_keeps_saved_values(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);
        $credential = PaymentGatewayCredential::query()->create([
            'provider' => 'dpo',
            'environment' => 'sandbox',
            'api_key' => 'saved-api-key',
            'api_secret' => 'saved-api-secret',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.settings.gateways.update', $credential), [
                'provider' => 'dpo',
                'environment' => 'sandbox',
                'merchant_id' => 'updated-merchant',
                'api_key' => '',
                'api_secret' => '',
                'webhook_secret' => '',
            ])
            ->assertRedirect(route('admin.settings.gateways'));

        $credential->refresh();

        $this->assertSame('saved-api-key', $credential->api_key);
        $this->assertSame('saved-api-secret', $credential->api_secret);
        $this->assertSame('updated-merchant', $credential->merchant_id);
    }

    public function test_gateway_credentials_reject_an_unknown_provider(): void
    {
        $admin = User::factory()->create(['role' => UserRole::SuperAdmin, 'active' => true]);

        $response = $this->actingAs($admin)
            ->from(route('admin.settings.gateways.create'))
            ->post(route('admin.settings.gateways.store'), [
                'provider' => 'unknown-provider',
                'environment' => 'sandbox',
                'api_key' => 'private-test-key',
                'api_secret' => 'private-test-secret',
                'webhook_secret' => 'private-webhook-secret',
            ])
            ->assertSessionHasErrors('provider');

        $this->assertDatabaseCount('payment_gateway_credentials', 0);

        $oldInput = $response->getSession()->get('_old_input', []);

        $this->assertArrayNotHasKey('api_key', $oldInput);
        $this->assertArrayNotHasKey('api_secret', $oldInput);
        $this->assertArrayNotHasKey('webhook_secret', $oldInput);
    }
}
