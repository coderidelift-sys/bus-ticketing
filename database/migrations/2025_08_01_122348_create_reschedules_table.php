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
        Schema::create('reschedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignId('old_schedule_id')->constrained('schedules')->onDelete('cascade');
            $table->foreignId('new_schedule_id')->constrained('schedules')->onDelete('cascade');
            $table->timestamp('request_date');
            $table->text('reason');
            $table->enum('status_reschedule', ['pending', 'approved', 'rejected'])->default('pending');
            $table->decimal('additional_cost', 10, 2)->default(0);
            $table->foreignId('processed_by_admin_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index(['booking_id', 'status_reschedule']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reschedules');
    }
};