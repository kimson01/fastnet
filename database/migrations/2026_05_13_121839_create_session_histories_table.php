<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('session_histories', function (Blueprint $table) {

        $table->id();

        $table->string('voucher_code');

        $table->string('ip_address')
            ->nullable();

        $table->string('mac_address')
            ->nullable();

        $table->string('uptime')
            ->nullable();

        $table->bigInteger('bytes_in')
            ->default(0);

        $table->bigInteger('bytes_out')
            ->default(0);

        $table->timestamp('login_time')
            ->nullable();

        $table->timestamp('logout_time')
            ->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_histories');
    }
};
