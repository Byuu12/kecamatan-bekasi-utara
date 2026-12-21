<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LoginLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'user_identifier',
        'role',
        'action',
        'method',
        'ip_address',
        'user_agent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(?User $user, string $action, string $method, Request $request, ?string $fallbackIdentifier = null, ?string $fallbackRole = null): void
    {
        $identifier = $fallbackIdentifier
            ?? ($user?->nik ?: $user?->email)
            ?? '-';

        static::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Tidak Dikenal',
            'user_identifier' => $identifier,
            'role' => $user?->role ?? ($fallbackRole ?? 'unknown'),
            'action' => $action,
            'method' => $method,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
        ]);
    }
}