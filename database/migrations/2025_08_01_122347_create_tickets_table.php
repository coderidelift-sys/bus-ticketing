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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade');
            $table->string('nomor_tiket')->unique();
            $table->text('qr_code_data'); // Data untuk generate QR Code
            $table->enum('status_tiket', ['active', 'used', 'canceled', 'rescheduled'])->default('active');
            $table->timestamp('issued_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index(['nomor_tiket']);
            $table->index(['booking_id', 'status_tiket']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};