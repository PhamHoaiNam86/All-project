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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // single, double, suite, etc.
            $table->decimal('price_per_night', 10, 2);
            $table->integer('capacity'); // số người tối đa
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->text('amenities')->nullable(); // JSON hoặc text
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
