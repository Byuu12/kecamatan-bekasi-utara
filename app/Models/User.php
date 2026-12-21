<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

protected $fillable = [
    'nik',
    'name',
    'email',
    'password',
    'role',
    'phone',
    'kelurahan',
    'google_id',
    'avatar',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function bookings()
{
    return $this->hasMany(Booking::class);
}

public function getAvatarUrlAttribute(): ?string
{
    if (!$this->avatar) {
        return null;
    }

    if (str_starts_with($this->avatar, 'http')) {
        return $this->avatar;
    }

    return asset('storage/' . $this->avatar);
}

}