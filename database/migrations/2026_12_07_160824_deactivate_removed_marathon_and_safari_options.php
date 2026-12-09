<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('races')
            ->where('name', 'Full Marathon')
            ->update(['active' => false]);

        DB::table('safari_addons')
            ->whereIn('name', ['Tarangire day trip', 'Ngorongoro day trip', 'Serengeti 3-day'])
            ->update(['active' => false]);

        DB::table('sections')
            ->where('key', 'how')
            ->where('body', 'Register, add a safari, pay your way, get your pass.')
            ->update(['body' => 'Register, choose your distance, pay your way, get your pass.']);
    }

    public function down(): void
    {
        DB::table('races')
            ->where('name', 'Full Marathon')
            ->update(['active' => true]);

        DB::table('safari_addons')
            ->whereIn('name', ['Tarangire day trip', 'Ngorongoro day trip', 'Serengeti 3-day'])
            ->update(['active' => true]);

        DB::table('sections')
            ->where('key', 'how')
            ->where('body', 'Register, choose your distance, pay your way, get your pass.')
            ->update(['body' => 'Register, add a safari, pay your way, get your pass.']);
    }
};
