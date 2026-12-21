<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    private array $kelurahanList = [
        'Harapan Baru',
        'Harapan Jaya',
        'Kaliabang Tengah',
        'Marga Mulya',
        'Perwira',
        'Teluk Pucung',
    ];

    public function edit()
    {
        $user = auth()->user();
        $kelurahanList = $this->kelurahanList;

        return view('profile.edit', compact('user', 'kelurahanList'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'kelurahan' => ['nullable', 'string', Rule::in($this->kelurahanList)],
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        // NIK hanya boleh diisi jika belum ada (misal user Google baru), tidak bisa diubah jika sudah terdaftar
        $canSetNik = !$user->isAdmin() && empty($user->nik);
if ($canSetNik) {
    $rules['nik'] = [
        'required',
        'digits:16',
        'not_regex:/^(\d)\1{15}$/',
        Rule::unique('users', 'nik'),
    ];
}

        $validated = $request->validate($rules, [
            'nik.required' => 'NIK wajib diisi untuk melengkapi akun warga.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK tersebut sudah terdaftar pada akun lain.',
            'nik.confirmed' => 'Konfirmasi ulang NIK tidak cocok. Periksa kembali ketikan NIK Anda.',
            'nik.not_regex' => 'Format NIK tidak valid (tidak boleh semua angka sama).',
            'avatar.image' => 'File foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        // Jangan biarkan NIK diubah jika sudah ada
        if (!$canSetNik) {
            unset($validated['nik']);
        }

        // Upload foto profil baru jika ada
        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($validated['avatar']);
        }

        // Admin tidak memakai field kelurahan
        if ($user->isAdmin()) {
            unset($validated['kelurahan']);
        }

        $user->update($validated);

        return back()->with('success', 'Pengaturan profil Anda berhasil disimpan.');
    }

    public function removeAvatar()
    {
        $user = auth()->user();

        if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->update(['avatar' => null]);

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
    ], [
        'current_password.required' => 'Password saat ini wajib diisi.',
        'password.min' => 'Password baru minimal harus 8 karakter.',
        'password.letters' => 'Password baru wajib mengandung huruf.',
        'password.numbers' => 'Password baru wajib mengandung angka.',
        'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
    ]);

    $user = auth()->user();

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors([
            'current_password' => 'Password lama tidak sesuai.',
        ]);
    }

    $user->update([
        'password' => Hash::make($request->password),
    ]);

    return back()->with('success', 'Password akun Anda berhasil diubah.');
}

}