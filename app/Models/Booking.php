<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'schedule_id',
        'kode_booking',
        'tanggal_pemesanan',
        'jumlah_penumpang',
        'total_harga',
        'status_pemesanan',
        'catatan_tambahan'
    ];

    protected $casts = [
        'tanggal_pemesanan' => 'datetime',
        'jumlah_penumpang' => 'integer',
        'total_harga' => 'decimal:2'
    ];

    // Auto generate booking code saat create
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($booking) {
            if (empty($booking->kode_booking)) {
                $booking->kode_booking = static::generateBookingCode();
            }
            if (empty($booking->tanggal_pemesanan)) {
                $booking->tanggal_pemesanan = now();
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function bookedSeats()
    {
        return $this->hasMany(BookedSeat::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function ticket()
    {
        return $this->hasOne(Ticket::class);
    }

    public function cancellation()
    {
        return $this->hasOne(Cancellation::class);
    }

    public function reschedule()
    {
        return $this->hasOne(Reschedule::class);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status_pemesanan', $status);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePending($query)
    {
        return $query->where('status_pemesanan', 'pending_payment');
    }

    public function scopePaid($query)
    {
        return $query->where('status_pemesanan', 'paid');
    }

    // Accessors
    public function getFormattedTotalPriceAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status_pemesanan) {
            'pending_payment' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'canceled' => 'Dibatalkan',
            'rescheduled' => 'Dijadwal Ulang',
            'completed' => 'Selesai',
            default => 'Unknown'
        };
    }

    // Methods
    public static function generateBookingCode()
    {
        do {
            $code = 'BK' . date('Ymd') . strtoupper(Str::random(4));
        } while (static::where('kode_booking', $code)->exists());
        
        return $code;
    }

    public function canBeCanceled()
    {
        return in_array($this->status_pemesanan, ['pending_payment', 'paid']) 
               && $this->schedule->tanggal_keberangkatan > now()->addHours(24);
    }

    public function canBeRescheduled()
    {
        return $this->status_pemesanan === 'paid' 
               && $this->schedule->tanggal_keberangkatan > now()->addHours(24);
    }

    public function updateStatus($status)
    {
        $this->update(['status_pemesanan' => $status]);
        
        // Update seat count di schedule
        $this->schedule->updateSeatCount();
    }
}