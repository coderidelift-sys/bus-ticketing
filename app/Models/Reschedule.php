<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reschedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'old_schedule_id',
        'new_schedule_id',
        'request_date',
        'reason',
        'status_reschedule',
        'additional_cost',
        'processed_by_admin_id',
        'processed_at',
        'admin_notes'
    ];

    protected $casts = [
        'request_date' => 'datetime',
        'processed_at' => 'datetime',
        'additional_cost' => 'decimal:2'
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function oldSchedule()
    {
        return $this->belongsTo(Schedule::class, 'old_schedule_id');
    }

    public function newSchedule()
    {
        return $this->belongsTo(Schedule::class, 'new_schedule_id');
    }

    public function processedByAdmin()
    {
        return $this->belongsTo(User::class, 'processed_by_admin_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_reschedule', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status_reschedule', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_reschedule', 'rejected');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status_reschedule) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => 'Unknown'
        };
    }

    public function getFormattedAdditionalCostAttribute()
    {
        return $this->additional_cost > 0 
            ? 'Rp ' . number_format($this->additional_cost, 0, ',', '.') 
            : 'Gratis';
    }

    // Methods
    public function approve($adminId, $notes = null)
    {
        $this->update([
            'status_reschedule' => 'approved',
            'processed_by_admin_id' => $adminId,
            'processed_at' => now(),
            'admin_notes' => $notes
        ]);

        // Update booking schedule
        $this->booking->update(['schedule_id' => $this->new_schedule_id]);
        $this->booking->updateStatus('rescheduled');

        // Update ticket
        if ($this->booking->ticket) {
            $this->booking->ticket->update(['schedule_id' => $this->new_schedule_id]);
            $this->booking->ticket->reschedule();
        }

        // Update seat count di kedua schedule
        $this->oldSchedule->updateSeatCount();
        $this->newSchedule->updateSeatCount();

        return $this;
    }

    public function reject($adminId, $notes)
    {
        $this->update([
            'status_reschedule' => 'rejected',
            'processed_by_admin_id' => $adminId,
            'processed_at' => now(),
            'admin_notes' => $notes
        ]);

        return $this;
    }

    public function calculateAdditionalCost()
    {
        $oldPrice = $this->oldSchedule->harga_tiket;
        $newPrice = $this->newSchedule->harga_tiket;
        $passengerCount = $this->booking->jumlah_penumpang;
        
        $priceDifference = ($newPrice - $oldPrice) * $passengerCount;
        
        return max(0, $priceDifference); // Tidak ada refund jika jadwal baru lebih murah
    }

    public function hasAdditionalCost()
    {
        return $this->additional_cost > 0;
    }

    public function canBeProcessed()
    {
        // Cek apakah jadwal baru masih tersedia
        return $this->newSchedule->hasAvailableSeats($this->booking->jumlah_penumpang)
               && $this->newSchedule->status === 'tersedia'
               && $this->newSchedule->tanggal_keberangkatan > now();
    }
}