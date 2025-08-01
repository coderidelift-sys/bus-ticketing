<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'no_telepon'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => 'string'
    ];

    protected $appends = ['avatar_url'];

    /**
     * Get the user's avatar.
     *
     * @param string $value
     * @return string
     */
    public function getAvatarUrlAttribute($value): string
    {
        return $this->avatar ? asset($this->avatar) : asset('/materialize/assets/img/avatars/1.png');
    }

    // Bus Ticketing System Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function paymentsVerified()
    {
        return $this->hasMany(Payment::class, 'verified_by_admin_id');
    }

    public function cancellationsProcessed()
    {
        return $this->hasMany(Cancellation::class, 'processed_by_admin_id');
    }

    public function reschedulesProcessed()
    {
        return $this->hasMany(Reschedule::class, 'processed_by_admin_id');
    }

    // Role Management Methods
    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function getRoleLabelAttribute()
    {
        return match($this->role) {
            'user' => 'Pengguna',
            'admin' => 'Administrator',
            'owner' => 'Owner',
            default => 'Unknown'
        };
    }

    // Scopes
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeUsers($query)
    {
        return $query->where('role', 'user');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeOwners($query)
    {
        return $query->where('role', 'owner');
    }
}
