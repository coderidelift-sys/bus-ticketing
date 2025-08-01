<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'kota_asal',
        'kota_tujuan',
        'estimasi_waktu_tempuh',
        'harga_dasar',
        'status'
    ];

    protected $casts = [
        'estimasi_waktu_tempuh' => 'decimal:2',
        'harga_dasar' => 'decimal:2',
        'status' => 'string'
    ];

    // Relationship: Route memiliki banyak jadwal
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Scope untuk rute aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk pencarian rute berdasarkan kota asal dan tujuan
    public function scopeByOriginDestination($query, $origin, $destination)
    {
        return $query->where('kota_asal', $origin)
                    ->where('kota_tujuan', $destination);
    }

    // Accessor untuk mendapatkan nama rute lengkap
    public function getFullRouteNameAttribute()
    {
        return $this->kota_asal . ' - ' . $this->kota_tujuan;
    }

    // Accessor untuk estimasi waktu dalam format jam:menit
    public function getFormattedDurationAttribute()
    {
        $hours = floor($this->estimasi_waktu_tempuh);
        $minutes = ($this->estimasi_waktu_tempuh - $hours) * 60;
        
        return sprintf('%d jam %d menit', $hours, $minutes);
    }

    // Method untuk mendapatkan daftar kota unik
    public static function getUniqueCities()
    {
        $origins = static::distinct()->pluck('kota_asal');
        $destinations = static::distinct()->pluck('kota_tujuan');
        
        return $origins->merge($destinations)->unique()->sort()->values();
    }
}