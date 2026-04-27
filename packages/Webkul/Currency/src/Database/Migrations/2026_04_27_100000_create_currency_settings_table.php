<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currency_settings', function (Blueprint $table) {
            $table->id();
            $table->string('context_code', 64)->unique();
            $table->foreignId('base_currency_id')->constrained('currencies')->restrictOnDelete();
            $table->foreignId('default_currency_id')->constrained('currencies')->restrictOnDelete();
            $table->json('allowed_currency_ids');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        if (! Schema::hasTable('currencies')) {
            return;
        }

        if (DB::table('currency_settings')->exists()) {
            return;
        }

        if (! DB::table('currencies')->exists()) {
            return;
        }

        $ids = DB::table('currencies')->orderBy('id')->pluck('id')->all();
        $configId = null;
        if (Schema::hasTable('core_config')) {
            $raw = DB::table('core_config')
                ->where('code', 'general.general.currency_settings.default_currency_id')
                ->value('value');
            if ($raw !== null && $raw !== '' && in_array((int) $raw, $ids, true)) {
                $configId = (int) $raw;
            }
        }

        $base = $configId ?? (int) $ids[0];
        $allowed = array_values(array_map('intval', $ids));
        if (! in_array($base, $allowed, true) && $allowed !== []) {
            $base = (int) $allowed[0];
        }

        DB::table('currency_settings')->insert([
            'context_code' => 'default',
            'base_currency_id' => $base,
            'default_currency_id' => $base,
            'allowed_currency_ids' => json_encode($allowed),
            'status' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_settings');
    }
};
