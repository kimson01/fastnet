<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Add foreign key constraint for pppoe_customer_id if it exists but doesn't have constraint
            if (Schema::hasColumn('invoices', 'pppoe_customer_id')) {
                // First, we need to check if there's already a foreign key
                $foreignKeys = Schema::getConnection()->getDoctrineSchemaManager()->listTableForeignKeys('invoices');
                $hasForeignKey = false;
                foreach ($foreignKeys as $foreignKey) {
                    if (in_array('pppoe_customer_id', $foreignKey->getLocalColumns())) {
                        $hasForeignKey = true;
                        break;
                    }
                }

                if (!$hasForeignKey) {
                    $table->foreign('pppoe_customer_id')
                        ->references('id')
                        ->on('customers')
                        ->nullOnDelete();
                }
            }

            // Add paid_at column if it doesn't exist
            if (!Schema::hasColumn('invoices', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['pppoe_customer_id']);

            // Drop column
            $table->dropColumn('paid_at');
        });
    }
};