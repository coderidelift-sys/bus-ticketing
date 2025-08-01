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
        Schema::create('booked_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('nomor_kursi');
            $table->string('nama_penumpang');
            $table->enum('gender_penumpang', ['L', 'P']); // L = Laki-laki, P = Perempuan
            $table->timestamps();
            
            // Pastikan tidak ada duplikasi kursi untuk booking yang sama
            $table->unique(['booking_id', 'nomor_kursi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booked_seats');
    }
};