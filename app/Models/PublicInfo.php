<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'icon',
        'theme',
        'points',
        'sort_order',
    ];

    protected $casts = [
        'points' => 'array',
        'sort_order' => 'integer',
    ];
}