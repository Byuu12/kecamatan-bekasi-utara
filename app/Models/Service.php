<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'counter_number',
        'daily_quota',
        'icon',
        'description',
        'requirements',
        'steps',
    ];

    protected $casts = [
        'requirements' => 'array',
        'steps' => 'array',
        'daily_quota' => 'integer',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function usedQuotaOn(string $date): int
    {
        return $this->bookings()
            ->whereDate('booking_date', $date)
            ->where('status', '!=', 'dibatalkan')
            ->count();
    }

    public function remainingQuotaOn(string $date): int
    {
        return max(0, $this->daily_quota - $this->usedQuotaOn($date));
    }
}