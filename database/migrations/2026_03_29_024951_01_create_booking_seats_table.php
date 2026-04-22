<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('schedule_id')->constrained()->onDelete('restrict');
            $table->foreignId('seat_id')->constrained()->onDelete('restrict');
            $table->string('passenger_name');
            $table->string('passenger_id_number', 50)->nullable();
            $table->decimal('price', 12, 2);
            $table->timestamps();

            // ⚠️ Kunci utama anti double booking
            $table->unique(['schedule_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
    }
};
