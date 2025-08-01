<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'metode_pembayaran',
        'jumlah_pembayaran',
        'tanggal_pembayaran',
        'bukti_pembayaran_url',
        'status_pembayaran',
        'verified_by_admin_id',
        'verified_at',
        'catatan_admin'
    ];

    protected $casts = [
        'jumlah_pembayaran' => 'decimal:2',
        'tanggal_pembayaran' => 'datetime',
        'verified_at' => 'datetime'
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifiedByAdmin()
    {
        return $this->belongsTo(User::class, 'verified_by_admin_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_pembayaran', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status_pembayaran', 'verified');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_pembayaran', 'rejected');
    }

    public function scopeByMethod($query, $method)
    {
        return $query->where('metode_pembayaran', $method);
    }

    // Accessors
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->jumlah_pembayaran, 0, ',', '.');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status_pembayaran) {
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            default => 'Unknown'
        };
    }

    public function getMethodLabelAttribute()
    {
        return match($this->metode_pembayaran) {
            'transfer_bank' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'virtual_account' => 'Virtual Account',
            default => 'Unknown'
        };
    }

    // Methods
    public function verify($adminId, $notes = null)
    {
        $this->update([
            'status_pembayaran' => 'verified',
            'verified_by_admin_id' => $adminId,
            'verified_at' => now(),
            'catatan_admin' => $notes
        ]);

        // Update booking status
        $this->booking->updateStatus('paid');

        return $this;
    }

    public function reject($adminId, $notes)
    {
        $this->update([
            'status_pembayaran' => 'rejected',
            'verified_by_admin_id' => $adminId,
            'verified_at' => now(),
            'catatan_admin' => $notes
        ]);

        return $this;
    }

    public function hasProof()
    {
        return !empty($this->bukti_pembayaran_url);
    }

    public function getProofUrl()
    {
        return $this->bukti_pembayaran_url ? asset('storage/' . $this->bukti_pembayaran_url) : null;
    }
}