<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->string('username')
                ->nullable();

            $table->string('password')
                ->nullable();

            $table->foreignId('pppoe_package_id')
                ->nullable()
                ->constrained('pppoe_packages')
                ->nullOnDelete();

            $table->string('router_name')
                ->nullable();

            $table->boolean('pppoe_active')
                ->default(true);

            $table->boolean('mikrotik_synced')
                ->default(false);

        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->dropColumn([
                'username',
                'password',
                'router_name',
                'pppoe_active',
                'mikrotik_synced'
            ]);

            $table->dropConstrainedForeignId(
                'pppoe_package_id'
            );

        });
    }
};