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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade');
            $table->string('kode_booking')->unique();
            $table->timestamp('tanggal_pemesanan');
            $table->integer('jumlah_penumpang');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status_pemesanan', [
                'pending_payment', 
                'paid', 
                'canceled', 
                'rescheduled', 
                'completed'
            ])->default('pending_payment');
            $table->text('catatan_tambahan')->nullable();
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index(['user_id', 'status_pemesanan']);
            $table->index(['kode_booking']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};