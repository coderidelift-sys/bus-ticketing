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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->enum('metode_pembayaran', ['transfer_bank', 'e_wallet', 'virtual_account']);
            $table->decimal('jumlah_pembayaran', 10, 2);
            $table->timestamp('tanggal_pembayaran');
            $table->string('bukti_pembayaran_url')->nullable();
            $table->enum('status_pembayaran', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by_admin_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index(['booking_id', 'status_pembayaran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};