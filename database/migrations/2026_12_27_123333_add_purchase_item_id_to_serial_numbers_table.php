<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remember which purchase item a serial came from. "receipt_item_id" moves
     * to the sales order when the serial is sold, so the purchase lost it.
     */
    public function up(): void
    {
        Schema::table('serial_numbers', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_item_id')->nullable()->after('receipt_item_id')->index();
        });

        DB::table('serial_numbers')
            ->whereIn('receipt_id', DB::table('receipts')->select('id')->where('type', 'Purchase-Order'))
            ->update(['purchase_item_id' => DB::raw('receipt_item_id')]);
    }

    public function down(): void
    {
        Schema::table('serial_numbers', function (Blueprint $table) {
            $table->dropIndex(['purchase_item_id']);
            $table->dropColumn('purchase_item_id');
        });
    }
};
