<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * For databases that already ran the previous migration using column `item_number`.
     */
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        if (Schema::hasColumn('products', 'item_number') && ! Schema::hasColumn('products', 'product_number')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasIndex('products', ['item_number'], 'unique')) {
                    $table->dropUnique(['item_number']);
                }
            });

            Schema::table('products', function (Blueprint $table) {
                $table->renameColumn('item_number', 'product_number');
            });

            if (! Schema::hasIndex('products', ['product_number'], 'unique')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->unique('product_number');
                });
            }
        }

        if (Schema::hasTable('attributes')) {
            DB::table('attributes')
                ->where('entity_type', 'products')
                ->where('code', 'item_number')
                ->update([
                    'code' => 'product_number',
                    'name' => 'Product Number',
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
