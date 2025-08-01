<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'armada_id',
        'route_id',
        'tanggal_keberangkatan',
        'waktu_keberangkatan',
        'waktu_kedatangan',
        'harga_tiket',
        'terminal_keberangkatan_id',
        'terminal_kedatangan_id',
        'kuota_kursi',
        'kursi_terisi',
        'status'
    ];

    protected $casts = [
        'tanggal_keberangkatan' => 'date',
        'waktu_keberangkatan' => 'datetime:H:i',
        'waktu_kedatangan' => 'datetime:H:i',
        'harga_tiket' => 'decimal:2',
        'kuota_kursi' => 'integer',
        'kursi_terisi' => 'integer'
    ];

    // Relationships
    public function armada()
    {
        return $this->belongsTo(Armada::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function terminalKeberangkatan()
    {
        return $this->belongsTo(Terminal::class, 'terminal_keberangkatan_id');
    }

    public function terminalKedatangan()
    {
        return $this->belongsTo(Terminal::class, 'terminal_kedatangan_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'tersedia');
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('tanggal_keberangkatan', $date);
    }

    public function scopeByRoute($query, $origin, $destination)
    {
        return $query->whereHas('route', function($q) use ($origin, $destination) {
            $q->where('kota_asal', $origin)
              ->where('kota_tujuan', $destination);
        });
    }

    public function scopeWithAvailableSeats($query)
    {
        return $query->whereRaw('kursi_terisi < kuota_kursi');
    }

    // Accessors
    public function getAvailableSeatsAttribute()
    {
        return $this->kuota_kursi - $this->kursi_terisi;
    }

    public function getFullDateTimeAttribute()
    {
        return Carbon::parse($this->tanggal_keberangkatan->format('Y-m-d') . ' ' . $this->waktu_keberangkatan);
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->harga_tiket, 0, ',', '.');
    }

    // Methods
    public function hasAvailableSeats($requestedSeats = 1)
    {
        return $this->available_seats >= $requestedSeats;
    }

    public function updateSeatCount()
    {
        $this->kursi_terisi = $this->bookings()
            ->whereIn('status_pemesanan', ['paid', 'completed'])
            ->sum('jumlah_penumpang');
        
        // Update status jika penuh
        if ($this->kursi_terisi >= $this->kuota_kursi) {
            $this->status = 'penuh';
        } elseif ($this->status === 'penuh' && $this->kursi_terisi < $this->kuota_kursi) {
            $this->status = 'tersedia';
        }
        
        $this->save();
    }

    public function getBookedSeatNumbers()
    {
        return $this->bookings()
            ->whereIn('status_pemesanan', ['paid', 'completed'])
            ->with('bookedSeats')
            ->get()
            ->flatMap(function($booking) {
                return $booking->bookedSeats->pluck('nomor_kursi');
            })
            ->unique()
            ->sort()
            ->values();
    }
}