<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Product codes, SKUs, model numbers and serial numbers only have to be
     * unique inside one company, so two companies may use the same values.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['product_code']);
            $table->unique(['company_id', 'product_code']);
            $table->unique(['company_id', 'sku']);
            $table->unique(['company_id', 'model_no']);
        });

        Schema::table('serial_numbers', function (Blueprint $table) {
            $table->dropUnique(['serial_no']);
            $table->unique(['company_id', 'serial_no']);
        });
    }

    /**
     * Reverse the migrations. This fails if two companies already share a value.
     */
    public function down(): void
    {
        // MySQL needs an index on company_id for the foreign key at all times.
        Schema::table('products', function (Blueprint $table) {
            $table->index('company_id', 'products_company_id_rollback_index');
            $table->dropUnique(['company_id', 'product_code']);
            $table->dropUnique(['company_id', 'sku']);
            $table->dropUnique(['company_id', 'model_no']);
            $table->unique('product_code');
        });

        Schema::table('serial_numbers', function (Blueprint $table) {
            $table->index('company_id', 'serial_numbers_company_id_rollback_index');
            $table->dropUnique(['company_id', 'serial_no']);
            $table->unique('serial_no');
        });
    }
};
