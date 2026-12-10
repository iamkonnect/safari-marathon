<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('races', function (Blueprint $table) {
            $table->dropColumn('price_usd');
        });

        Schema::table('safari_addons', function (Blueprint $table) {
            $table->dropColumn('price_usd');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Deleted USD values cannot be restored; rollback recreates zero-valued fields.
        Schema::table('races', function (Blueprint $table) {
            $table->unsignedInteger('price_usd')->default(0);
        });

        Schema::table('safari_addons', function (Blueprint $table) {
            $table->unsignedInteger('price_usd')->default(0);
        });
    }
};
