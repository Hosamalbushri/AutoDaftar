<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        if (Schema::hasColumn('products', 'sku')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'product_number')) {
                    $table->string('product_number')->nullable()->after('id');
                }
            });

            DB::table('products')->whereNotNull('sku')->update([
                'product_number' => DB::raw('sku'),
            ]);

            foreach (DB::table('products')->select('id', 'product_number')->get() as $row) {
                if ($row->product_number === null || $row->product_number === '') {
                    DB::table('products')->where('id', $row->id)->update([
                        'product_number' => 'PN-'.$row->id,
                    ]);
                }
            }

            Schema::table('products', function (Blueprint $table) {
                $table->dropUnique(['sku']);
                $table->dropColumn(['sku', 'quantity']);
            });
        } elseif (Schema::hasColumn('products', 'quantity')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('quantity');
            });
        }

        if (Schema::hasColumn('products', 'product_number')
            && ! Schema::hasIndex('products', ['product_number'], 'unique')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unique('product_number');
            });
        }

        if (! Schema::hasTable('attributes')) {
            return;
        }

        $quantityAttributeId = DB::table('attributes')
            ->where('entity_type', 'products')
            ->where('code', 'quantity')
            ->value('id');

        if ($quantityAttributeId) {
            DB::table('attribute_values')->where('attribute_id', $quantityAttributeId)->delete();
            DB::table('attributes')->where('id', $quantityAttributeId)->delete();
        }

        DB::table('attributes')
            ->where('entity_type', 'products')
            ->where('code', 'sku')
            ->update([
                'code' => 'product_number',
                'name' => 'Product Number',
                'sort_order' => '3',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
