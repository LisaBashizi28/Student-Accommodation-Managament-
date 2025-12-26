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
            $table->foreignId('floor_id')->constrained()->onDelete('cascade');
            $table->string('room_number');
            $table->enum('room_type', ['single', 'sharing'])->default('single');
            $table->integer('capacity')->default(1); // 1 or 2
            $table->decimal('price_per_month', 10, 2)->default(0);
            $table->enum('status', ['vacant', 'occupied', 'vacate', 'locked', 'maintenance'])->default('vacant');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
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
