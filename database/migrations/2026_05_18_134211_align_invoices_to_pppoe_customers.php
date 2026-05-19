<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            if (
                Schema::hasColumn(
                    'invoices',
                    'customer_id'
                )
            )
            {
                $table->dropColumn(
                    'customer_id'
                );
            }

            $table->unsignedBigInteger(
                'pppoe_customer_id'
            )->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->dropColumn(
                'pppoe_customer_id'
            );

        });
    }
};