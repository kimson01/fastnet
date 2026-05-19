<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            

            $table->string('sync_status')
                  ->default('pending');

            $table->text('sync_error')
                  ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->dropColumn([

                

                'sync_status',

                'sync_error'

            ]);

        });
    }
};