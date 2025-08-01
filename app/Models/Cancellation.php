<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'request_date',
        'reason',
        'status_cancellation',
        'refund_amount',
        'processed_by_admin_id',
        'processed_at',
        'admin_notes'
    ];

    protected $casts = [
        'request_date' => 'datetime',
        'processed_at' => 'datetime',
        'refund_amount' => 'decimal:2'
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function processedByAdmin()
    {
        return $this->belongsTo(User::class, 'processed_by_admin_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_cancellation', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status_cancellation', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_cancellation', 'rejected');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status_cancellation) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => 'Unknown'
        };
    }

    public function getFormattedRefundAttribute()
    {
        return $this->refund_amount ? 'Rp ' . number_format($this->refund_amount, 0, ',', '.') : '-';
    }

    // Methods
    public function approve($adminId, $refundAmount, $notes = null)
    {
        $this->update([
            'status_cancellation' => 'approved',
            'refund_amount' => $refundAmount,
            'processed_by_admin_id' => $adminId,
            'processed_at' => now(),
            'admin_notes' => $notes
        ]);

        // Update booking dan ticket status
        $this->booking->updateStatus('canceled');
        if ($this->booking->ticket) {
            $this->booking->ticket->cancel();
        }

        return $this;
    }

    public function reject($adminId, $notes)
    {
        $this->update([
            'status_cancellation' => 'rejected',
            'processed_by_admin_id' => $adminId,
            'processed_at' => now(),
            'admin_notes' => $notes
        ]);

        return $this;
    }

    public function calculateRefund()
    {
        $totalAmount = $this->booking->total_harga;
        $departureDate = $this->booking->schedule->tanggal_keberangkatan;
        $requestDate = $this->request_date;
        
        $daysDifference = $departureDate->diffInDays($requestDate);
        
        // Kebijakan refund berdasarkan waktu pembatalan
        if ($daysDifference >= 7) {
            return $totalAmount * 0.9; // 90% refund
        } elseif ($daysDifference >= 3) {
            return $totalAmount * 0.75; // 75% refund
        } elseif ($daysDifference >= 1) {
            return $totalAmount * 0.5; // 50% refund
        } else {
            return 0; // No refund
        }
    }
}