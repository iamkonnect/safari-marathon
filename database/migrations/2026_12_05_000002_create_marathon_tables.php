<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('races', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('distance_km', 5, 1);
            $t->unsignedBigInteger('price_tzs');     // resident price
            $t->unsignedInteger('price_usd');        // international price
            $t->unsignedInteger('entry_cap')->nullable();
            $t->boolean('active')->default(true);
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('safari_addons', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedBigInteger('price_tzs');
            $t->unsignedInteger('price_usd');
            $t->string('partner_operator')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('registrations', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            // Same fields as the public registration form
            $t->string('full_name');
            $t->string('email')->index();
            $t->string('phone');
            $t->foreignId('race_id')->constrained();
            $t->string('runner_type');                       // resident | international
            $t->foreignId('safari_addon_id')->nullable()->constrained();
            $t->string('payment_option')->default('full');   // full | deposit
            $t->string('payment_method');                    // mpesa, tigopesa, airtel, mixx, card
            // Money and status
            $t->string('currency', 3);                       // TZS | USD
            $t->unsignedBigInteger('total_amount');
            $t->unsignedBigInteger('paid_amount')->default(0);
            $t->string('payment_status')->default('pending'); // pending | partial | paid
            $t->string('bib_number')->nullable()->unique();
            $t->timestamp('checked_in_at')->nullable();
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $t->string('reference')->unique();               // our reference sent to the gateway
            $t->string('gateway_reference')->nullable()->unique();
            $t->string('method');
            $t->string('currency', 3);
            $t->unsignedBigInteger('amount');
            $t->string('status')->default('initiated');       // initiated | confirmed | failed
            $t->timestamp('confirmed_at')->nullable();
            $t->json('raw')->nullable();
            $t->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->string('label');
            $t->string('url');
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('visible')->default(true);
            $t->timestamps();
        });

        Schema::create('sections', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();                      // about, how, terms, footer ...
            $t->string('title');
            $t->text('body')->nullable();
            $t->boolean('visible')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['sections', 'menu_items', 'payments', 'registrations', 'safari_addons', 'races'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
