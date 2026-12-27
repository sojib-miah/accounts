<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Account numbers only have to be unique inside one company.
     */
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropUnique(['account_number']);
            $table->unique(['company_id', 'account_number']);
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            // MySQL needs an index for the foreign key before the unique one goes.
            $table->index('company_id');
            $table->dropUnique(['company_id', 'account_number']);
            $table->unique('account_number');
        });
    }
};
