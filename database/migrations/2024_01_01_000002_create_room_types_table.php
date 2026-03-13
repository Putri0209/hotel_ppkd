<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Standard, Deluxe, Suite, dll
            $table->text('description')->nullable();
            $table->decimal('price_per_night', 12, 2);
            $table->integer('max_occupancy')->default(2);
            $table->json('facilities')->nullable(); // AC, TV, WiFi, dll
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
