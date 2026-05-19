<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bandwidth_rules', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->string('upload_speed');
            $table->string('download_speed');

            $table->string('mikrotik_rate')->nullable();

            $table->integer('priority')->default(8);

            $table->boolean('is_active')->default(true);

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bandwidth_rules');
    }
};