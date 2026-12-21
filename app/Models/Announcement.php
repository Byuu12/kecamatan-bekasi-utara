<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',
        'show_in_ticker',
        'is_active',
    ];

    protected $casts = [
        'show_in_ticker' => 'boolean',
        'is_active' => 'boolean',
    ];
}