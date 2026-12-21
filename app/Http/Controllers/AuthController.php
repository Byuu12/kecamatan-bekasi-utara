<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;
use App\Models\LoginLog;
class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $activeTab = $request->query('tab') === 'admin' ? 'admin' : 'user';
        return view('auth.login', compact('activeTab'));
    }

    // Login Khusus Warga (Wajib NIK 16 Digit + Anti Brute-Force + Puzzle 2FA)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nik' => 'required|digits:16',
            'password' => 'required',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
        ]);

        $throttleKey = 'login-user:' . $request->ip() . '|' . $credentials['nik'];

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->route('login')
                ->with('error', "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.")
                ->onlyInput('nik');
        }

        $user = User::where('nik', $credentials['nik'])->where('role', 'user')->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            $remaining = RateLimiter::remaining($throttleKey, 5);
            $msg = $remaining > 0
                ? "NIK warga atau password tidak sesuai. Sisa percobaan: {$remaining} kali."
                : 'Terlalu banyak percobaan gagal. Akun dikunci sementara selama 60 detik.';

                LoginLog::record($user, 'failed', 'NIK', $request, $credentials['nik'], 'user');

            return redirect()->route('login')
                ->withErrors(['nik' => $msg])
                ->onlyInput('nik');
        }

        RateLimiter::clear($throttleKey);

        return $this->redirectToPuzzleStep($user, $request->boolean('remember'));
    }

    public function checkNik(Request $request)
{
    $nik = preg_replace('/\D/', '', (string) $request->query('nik'));

    if (strlen($nik) !== 16) {
        return response()->json(['ok' => false, 'message' => 'NIK harus tepat 16 digit angka.'], 422);
    }

    if (preg_match('/^(\d)\1{15}$/', $nik)) {
        return response()->json(['ok' => false, 'message' => 'Format NIK tidak valid (angka tidak boleh sama semua).'], 422);
    }

    $exists = User::where('nik', $nik)
        ->when(auth()->check(), fn($q) => $q->where('id', '!=', auth()->id()))
        ->exists();

    if ($exists) {
        return response()->json(['ok' => false, 'message' => 'NIK ini sudah terdaftar pada akun lain.'], 422);
    }

    return response()->json(['ok' => true, 'message' => 'NIK tersedia dan dapat digunakan.']);
}

    public function showAdminLogin()
    {
        $activeTab = 'admin';
        return view('auth.login', compact('activeTab'));
    }

    // Login Khusus Admin (Wajib Email + Anti Brute-Force + Puzzle 2FA)
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $throttleKey = 'login-admin:' . $request->ip() . '|' . strtolower($credentials['email']);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->route('admin.login')
                ->with('error', "Terlalu banyak percobaan login admin gagal. Coba lagi dalam {$seconds} detik.")
                ->onlyInput('email');
        }

        $user = User::where('email', $credentials['email'])->where('role', 'admin')->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            $remaining = RateLimiter::remaining($throttleKey, 5);
            $msg = $remaining > 0
                ? "Email admin atau password tidak sesuai. Sisa percobaan: {$remaining} kali."
                : 'Terlalu banyak percobaan gagal. Coba lagi dalam 60 detik.';

                LoginLog::record($user, 'failed', 'Email Admin', $request, $credentials['email'], 'admin');

            return redirect()->route('admin.login')
                ->withErrors(['email' => $msg])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);

        return $this->redirectToPuzzleStep($user, $request->boolean('remember'));
    }

    protected function redirectToPuzzleStep(User $user, bool $remember)
    {
        session([
            '2fa:user_id' => $user->id,
            '2fa:remember' => $remember,
            '2fa:puzzle_x' => random_int(100, 245),
            '2fa:puzzle_y' => random_int(25, 72),
        ]);

        return redirect()->route('puzzle.verify');
    }

    public function showPuzzleVerify(Request $request)
    {
        $userId = session('2fa:user_id');
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Sesi verifikasi tidak ditemukan. Silakan masuk kembali.');
        }

        $user = User::findOrFail($userId);

        if ($request->boolean('refresh') || !session()->has('2fa:puzzle_x')) {
            session([
                '2fa:puzzle_x' => random_int(100, 245),
                '2fa:puzzle_y' => random_int(25, 72),
            ]);
        }

        $targetX = (int) session('2fa:puzzle_x');
        $targetY = (int) session('2fa:puzzle_y');

        return view('auth.puzzle-verify', compact('user', 'targetX', 'targetY'));
    }

    public function verifyPuzzle(Request $request)
    {
        $request->validate([
            'puzzle_x' => 'required|integer',
        ]);

        $userId = session('2fa:user_id');
        $targetX = session('2fa:puzzle_x');

        if (!$userId || $targetX === null) {
            return redirect()->route('login')->with('error', 'Sesi verifikasi kedaluwarsa. Silakan login kembali.');
        }

        $submittedX = (int) $request->puzzle_x;

        // Toleransi jarak 8px agar nyaman digeser
        if (abs($submittedX - (int) $targetX) > 8) {
            // Acak ulang posisi puzzle agar tidak bisa ditebak paksa
            session([
                '2fa:puzzle_x' => random_int(100, 245),
                '2fa:puzzle_y' => random_int(25, 72),
            ]);

            return redirect()->route('puzzle.verify')
                ->with('error', 'Posisi potongan puzzle belum tepat. Silakan geser ulang.');
        }

        $user = User::findOrFail($userId);
        $remember = (bool) session('2fa:remember', false);

        session()->forget(['2fa:user_id', '2fa:remember', '2fa:puzzle_x', '2fa:puzzle_y']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        LoginLog::record($user, 'login', $user->isAdmin() ? 'Email Admin' : 'NIK', $request);

        session([
            'login_at' => now()->format('d M Y, H:i') . ' WIB',
            'last_activity' => time(),
        ]);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Verifikasi puzzle berhasil. Selamat datang di Dashboard Admin.');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Verifikasi puzzle berhasil. Selamat datang, ' . $user->name);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|digits:16|unique:users,nik',
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar pada sistem.',
            'nik' => ['required', 'digits:16', 'not_regex:/^(\d)\1{15}$/', 'unique:users,nik'],
            'nik.not_regex' => 'Format NIK tidak valid (tidak boleh semua angka sama).',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.letters' => 'Password wajib mengandung huruf.',
            'password.numbers' => 'Password wajib mengandung angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'nik' => ['required', 'digits:16', 'confirmed', 'not_regex:/^(\d)\1{15}$/', 'unique:users,nik'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        session([
            'login_at' => now()->format('d M Y, H:i') . ' WIB',
            'last_activity' => time(),
        ]);

        return redirect()->route('home')
            ->with('success', 'Pendaftaran berhasil. Selamat datang, ' . $user->name);
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            $detail = config('app.debug') ? ' (' . class_basename($e) . ': ' . $e->getMessage() . ')' : '';
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal.' . $detail);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $user->avatar ?: $googleUser->getAvatar(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: 'Warga Bekasi Utara',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(24)),
                'role' => 'user',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        LoginLog::record($user, 'login', 'Google', $request);

        session([
            'login_at' => now()->format('d M Y, H:i') . ' WIB',
            'last_activity' => time(),
        ]);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang di Dashboard Admin.');
        }

        return redirect()->route('home')
            ->with('success', 'Berhasil masuk dengan akun Google sebagai ' . $user->name);
    }

    // --- FITUR LUPA & RESET PASSWORD ---
    public function showForgotPassword(Request $request)
    {
        $activeTab = $request->query('role') === 'admin' ? 'admin' : 'user';
        return view('auth.forgot-password', compact('activeTab'));
    }

    public function sendResetLink(Request $request)
    {
        $role = $request->input('role') === 'admin' ? 'admin' : 'user';
        $throttleKey = 'forgot-pass:' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->route('password.request', ['role' => $role])
                ->with('error', "Terlalu banyak permintaan reset password. Coba lagi dalam {$seconds} detik.");
        }

        RateLimiter::hit($throttleKey, 60);

        if ($role === 'admin') {
            $request->validate([
                'email' => 'required|email',
            ], [
                'email.required' => 'Email admin wajib diisi.',
                'email.email' => 'Format email tidak valid.',
            ]);

            $user = User::where('email', trim($request->email))
                ->where('role', 'admin')
                ->first();

            if (!$user) {
                return redirect()->route('password.request', ['role' => 'admin'])
                    ->withErrors(['email' => 'Akun Admin dengan email tersebut tidak ditemukan.'])
                    ->withInput();
            }
        } else {
            $request->validate([
                'nik' => 'required|digits:16',
            ], [
                'nik.required' => 'NIK warga wajib diisi.',
                'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            ]);

            $user = User::where('nik', trim($request->nik))
                ->where('role', 'user')
                ->first();

            if (!$user) {
                return redirect()->route('password.request', ['role' => 'user'])
                    ->withErrors(['nik' => 'Akun Warga dengan NIK tersebut tidak ditemukan.'])
                    ->withInput();
            }
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        try {
            Mail::raw(
                "Halo {$user->name},\n\nKlik tautan berikut untuk mereset password akun Portal Kecamatan Bekasi Utara Anda:\n{$resetUrl}\n\nTautan berlaku selama 60 menit.",
                function ($msg) use ($user) {
                    $msg->to($user->email)->subject('Reset Password - Kecamatan Bekasi Utara');
                }
            );
        } catch (\Throwable $e) {
            // Fallback jika SMTP lokal belum dikonfigurasi
        }

        if (config('mail.default') === 'log' || app()->environment('local')) {
            session()->flash('dev_reset_url', $resetUrl);
        }

        return redirect()->route('password.request', ['role' => $role])
            ->with('success', 'Tautan reset password telah dikirim ke email terdaftar (' . $user->email . ').');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'password.min' => 'Password baru minimal harus 8 karakter.',
            'password.letters' => 'Password baru wajib mengandung huruf.',
            'password.numbers' => 'Password baru wajib mengandung angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (
            !$record ||
            !Hash::check($request->token, $record->token) ||
            now()->subMinutes(60)->greaterThan($record->created_at)
        ) {
            return back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route($user->isAdmin() ? 'admin.login' : 'login')
            ->with('success', 'Password berhasil diperbarui. Silakan masuk dengan password baru Anda.');
    }

    public function logout(Request $request)
    {

    if (auth()->check()) {
    $user = auth()->user();
    LoginLog::record($user, 'logout', 'Manual', $request);
}
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}