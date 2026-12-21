<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->latest()->get();
        return view('admin.users.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar pada sistem.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.letters' => 'Password wajib mengandung huruf.',
            'password.numbers' => 'Password wajib mengandung angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'nik' => null, // Admin login pakai Email, tanpa NIK
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('admins.index')
            ->with('success', 'Akun Admin baru (' . $validated['email'] . ') berhasil ditambahkan.');
    }

    public function destroy(User $admin)
    {
        if ($admin->role !== 'admin') {
            abort(404);
        }

        if ($admin->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Admin yang sedang digunakan.');
        }

        if (User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada 1 akun Admin yang aktif.');
        }

        $admin->delete();

        return redirect()->route('admins.index')
            ->with('success', 'Akun Admin berhasil dihapus.');
    }
}