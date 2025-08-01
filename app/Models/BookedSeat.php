<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookedSeat extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'nomor_kursi',
        'nama_penumpang',
        'gender_penumpang'
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Accessors
    public function getGenderLabelAttribute()
    {
        return $this->gender_penumpang === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    // Scopes
    public function scopeByBooking($query, $bookingId)
    {
        return $query->where('booking_id', $bookingId);
    }

    public function scopeBySeat($query, $seatNumber)
    {
        return $query->where('nomor_kursi', $seatNumber);
    }

    // Methods
    public static function getSeatsBySchedule($scheduleId)
    {
        return static::whereHas('booking', function($query) use ($scheduleId) {
            $query->where('schedule_id', $scheduleId)
                  ->whereIn('status_pemesanan', ['paid', 'completed']);
        })->pluck('nomor_kursi')->unique()->sort()->values();
    }
}