<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shuttle_vehicle', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->integer('size');
            $table->string('active_status');
            $table->decimal('current_lat', 10, 7);
            $table->decimal('current_long', 10, 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shuttle_vehicle');
    }
};