<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_terminal',
        'alamat',
        'kota',
        'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    // Relationship: Terminal memiliki banyak jadwal sebagai terminal keberangkatan
    public function schedulesAsOrigin()
    {
        return $this->hasMany(Schedule::class, 'terminal_keberangkatan_id');
    }

    // Relationship: Terminal memiliki banyak jadwal sebagai terminal kedatangan
    public function schedulesAsDestination()
    {
        return $this->hasMany(Schedule::class, 'terminal_kedatangan_id');
    }

    // Scope untuk terminal aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk filter berdasarkan kota
    public function scopeByCity($query, $city)
    {
        return $query->where('kota', $city);
    }
}