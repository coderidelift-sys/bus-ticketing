<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'schedule_id',
        'nomor_tiket',
        'qr_code_data',
        'status_tiket',
        'issued_at',
        'used_at'
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'used_at' => 'datetime'
    ];

    // Auto generate ticket number dan QR code saat create
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($ticket) {
            if (empty($ticket->nomor_tiket)) {
                $ticket->nomor_tiket = static::generateTicketNumber();
            }
            if (empty($ticket->qr_code_data)) {
                $ticket->qr_code_data = static::generateQRData($ticket);
            }
            if (empty($ticket->issued_at)) {
                $ticket->issued_at = now();
            }
        });
    }

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status_tiket', 'active');
    }

    public function scopeUsed($query)
    {
        return $query->where('status_tiket', 'used');
    }

    public function scopeByBooking($query, $bookingId)
    {
        return $query->where('booking_id', $bookingId);
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status_tiket) {
            'active' => 'Aktif',
            'used' => 'Sudah Digunakan',
            'canceled' => 'Dibatalkan',
            'rescheduled' => 'Dijadwal Ulang',
            default => 'Unknown'
        };
    }

    // Methods
    public static function generateTicketNumber()
    {
        do {
            $number = 'TK' . date('Ymd') . strtoupper(Str::random(6));
        } while (static::where('nomor_tiket', $number)->exists());
        
        return $number;
    }

    public static function generateQRData($ticket)
    {
        // Generate QR code data dengan format JSON
        return json_encode([
            'ticket_number' => $ticket->nomor_tiket ?? static::generateTicketNumber(),
            'booking_code' => $ticket->booking->kode_booking ?? '',
            'schedule_id' => $ticket->schedule_id,
            'issued_at' => now()->toISOString(),
            'verification_code' => Str::random(16)
        ]);
    }

    public function markAsUsed()
    {
        $this->update([
            'status_tiket' => 'used',
            'used_at' => now()
        ]);

        return $this;
    }

    public function cancel()
    {
        $this->update(['status_tiket' => 'canceled']);
        return $this;
    }

    public function reschedule()
    {
        $this->update(['status_tiket' => 'rescheduled']);
        return $this;
    }

    public function isValid()
    {
        return $this->status_tiket === 'active' 
               && $this->schedule->tanggal_keberangkatan >= now()->toDateString();
    }

    public function getQRCodeUrl()
    {
        // Generate QR code URL (akan diimplementasi dengan library QR code)
        return route('ticket.qr', $this->nomor_tiket);
    }

    public function getFormattedQRData()
    {
        return json_decode($this->qr_code_data, true);
    }
}