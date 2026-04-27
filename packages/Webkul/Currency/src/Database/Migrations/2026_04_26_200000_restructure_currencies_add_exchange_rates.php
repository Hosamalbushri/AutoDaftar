<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Replaces per-currency exchange rates with Bagisto-style columns and a dedicated exchange-rates table.
     */
    public function up(): void
    {
        if (! Schema::hasTable('currencies')) {
            return;
        }

        Schema::table('currencies', function (Blueprint $table) {
            if (! Schema::hasColumn('currencies', 'decimals')) {
                $table->unsignedTinyInteger('decimals')->default(2)->after('symbol');
                $table->string('group_separator', 8)->default(',');
                $table->string('decimal_separator', 8)->default('.');
                $table->boolean('status')->default(true);
            }
        });

        if (Schema::hasColumn('currencies', 'is_active') && Schema::hasColumn('currencies', 'status')) {
            DB::table('currencies')->orderBy('id')->each(function (object $row) {
                DB::table('currencies')->where('id', $row->id)->update([
                    'status' => (bool) ($row->is_active ?? true),
                ]);
            });
        }

        if (! Schema::hasTable('currency_exchange_rates')) {
            Schema::create('currency_exchange_rates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('source_currency_id');
                $table->unsignedBigInteger('target_currency_id');
                $table->decimal('rate', 24, 12);
                $table->timestamps();

                $table->unique(['source_currency_id', 'target_currency_id'], 'cur_exch_rate_pair_unique');
                $table->foreign('source_currency_id', 'cur_exch_rate_source_fk')
                    ->references('id')
                    ->on('currencies')
                    ->onDelete('restrict');
                $table->foreign('target_currency_id', 'cur_exch_rate_target_fk')
                    ->references('id')
                    ->on('currencies')
                    ->onDelete('restrict');
            });
        }

        if (Schema::hasColumn('currencies', 'exchange_rate') && Schema::hasTable('currency_exchange_rates')) {
            $baseId = null;
            if (Schema::hasColumn('currencies', 'is_default')) {
                $baseId = (int) (DB::table('currencies')->where('is_default', true)->value('id') ?? 0) ?: null;
            }

            if ($baseId) {
                $rows = DB::table('currencies')->orderBy('id')->get();
                foreach ($rows as $row) {
                    if ((int) $row->id === $baseId) {
                        continue;
                    }
                    if ((float) $row->exchange_rate <= 0) {
                        continue;
                    }
                    $exists = DB::table('currency_exchange_rates')
                        ->where('source_currency_id', $baseId)
                        ->where('target_currency_id', $row->id)
                        ->exists();
                    if ($exists) {
                        continue;
                    }
                    DB::table('currency_exchange_rates')->insert([
                        'source_currency_id' => $baseId,
                        'target_currency_id' => $row->id,
                        'rate' => (float) $row->exchange_rate,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (Schema::hasColumn('currencies', 'exchange_rate')) {
            Schema::table('currencies', function (Blueprint $table) {
                $toDrop = [];
                foreach (['exchange_rate', 'is_default', 'is_active'] as $col) {
                    if (Schema::hasColumn('currencies', $col)) {
                        $toDrop[] = $col;
                    }
                }
                if ($toDrop !== []) {
                    $table->dropColumn($toDrop);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('currency_exchange_rates')) {
            Schema::dropIfExists('currency_exchange_rates');
        }

        if (! Schema::hasTable('currencies')) {
            return;
        }

        Schema::table('currencies', function (Blueprint $table) {
            if (! Schema::hasColumn('currencies', 'exchange_rate')) {
                $table->decimal('exchange_rate', 24, 8)->default(1)->after('symbol');
                $table->boolean('is_default')->default(false);
                $table->boolean('is_active')->default(true);
            }
        });

        Schema::table('currencies', function (Blueprint $table) {
            foreach (['group_separator', 'decimal_separator', 'status', 'decimals'] as $col) {
                if (Schema::hasColumn('currencies', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
