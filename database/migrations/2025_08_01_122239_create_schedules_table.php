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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('armada_id')->constrained('armadas')->onDelete('cascade');
            $table->foreignId('route_id')->constrained('routes')->onDelete('cascade');
            $table->date('tanggal_keberangkatan');
            $table->time('waktu_keberangkatan');
            $table->time('waktu_kedatangan');
            $table->decimal('harga_tiket', 10, 2);
            $table->foreignId('terminal_keberangkatan_id')->constrained('terminals')->onDelete('cascade');
            $table->foreignId('terminal_kedatangan_id')->constrained('terminals')->onDelete('cascade');
            $table->integer('kuota_kursi');
            $table->integer('kursi_terisi')->default(0);
            $table->enum('status', ['tersedia', 'penuh', 'dibatalkan', 'selesai'])->default('tersedia');
            $table->timestamps();
            
            // Index untuk optimasi pencarian jadwal
            $table->index(['tanggal_keberangkatan', 'status']);
            $table->index(['route_id', 'tanggal_keberangkatan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};