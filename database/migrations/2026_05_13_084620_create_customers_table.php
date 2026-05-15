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
    Schema::create('customers', function (Blueprint $table) {

        $table->id();

        $table->string('full_name');

        $table->string('phone')->nullable();

        $table->string('email')->nullable();

        $table->string('location')->nullable();

        $table->foreignId('package_id')
              ->nullable()
              ->constrained()
              ->nullOnDelete();

        $table->enum('account_type', [
            'hotspot',
            'pppoe'
        ])->default('hotspot');

        $table->enum('status', [
            'active',
            'inactive',
            'suspended'
        ])->default('active');

        $table->timestamp('expires_at')
              ->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
