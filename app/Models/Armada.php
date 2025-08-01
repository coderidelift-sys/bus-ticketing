<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_armada',
        'jenis_bus',
        'plat_nomor',
        'kapasitas_kursi',
        'status'
    ];

    protected $casts = [
        'kapasitas_kursi' => 'integer',
        'status' => 'string',
        'jenis_bus' => 'string'
    ];

    // Relationship: Armada memiliki banyak jadwal
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // Scope untuk armada aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk filter berdasarkan jenis bus
    public function scopeByType($query, $type)
    {
        return $query->where('jenis_bus', $type);
    }

    // Accessor untuk mendapatkan status dalam format yang lebih readable
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'aktif' => 'Aktif',
            'nonaktif' => 'Non Aktif',
            'maintenance' => 'Maintenance',
            default => 'Unknown'
        };
    }

    // Method untuk cek apakah armada tersedia
    public function isAvailable()
    {
        return $this->status === 'aktif';
    }
}