<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['siap', 'menunggu', 'berangkat', 'kendala', 'istirahat'])->default('menunggu');
            $table->string('location')->nullable(); // Nama lokasi teks
            $table->decimal('latitude', 10, 8)->nullable(); // Koordinat GPS latitude
            $table->decimal('longitude', 11, 8)->nullable(); // Koordinat GPS longitude
            $table->timestamp('last_reported_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
