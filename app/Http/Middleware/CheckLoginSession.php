<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\LoginLog;

class CheckLoginSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $timeoutSeconds = 30 * 60; // 30 menit tanpa aktivitas
            $lastActivity = session('last_activity');

            if ($lastActivity && (time() - $lastActivity) > $timeoutSeconds) {
                LoginLog::record(Auth::user(), 'timeout', 'Auto-Timeout', $request);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Sesi login Anda telah berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
            }

            session(['last_activity' => time()]);

            if (!session()->has('login_at')) {
                session(['login_at' => now()->format('d M Y, H:i') . ' WIB']);
            }
        }

        return $next($request);
    }
}