<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('currency_settings') || ! Schema::hasColumn('currency_settings', 'default_currency_id')) {
            return;
        }

        DB::table('currency_settings')->get()->each(function ($row) {
            DB::table('currency_settings')
                ->where('id', $row->id)
                ->update(['default_currency_id' => $row->base_currency_id]);
        });

        Schema::table('currency_settings', function (Blueprint $table) {
            $table->dropForeign(['default_currency_id']);
        });

        Schema::table('currency_settings', function (Blueprint $table) {
            $table->dropColumn('default_currency_id');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('currency_settings') || Schema::hasColumn('currency_settings', 'default_currency_id')) {
            return;
        }

        Schema::table('currency_settings', function (Blueprint $table) {
            $table->foreignId('default_currency_id')
                ->after('base_currency_id')
                ->constrained('currencies')
                ->restrictOnDelete();
        });

        DB::table('currency_settings')->get()->each(function ($row) {
            DB::table('currency_settings')
                ->where('id', $row->id)
                ->update(['default_currency_id' => $row->base_currency_id]);
        });
    }
};
