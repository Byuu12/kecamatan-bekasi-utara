<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
    ['email' => 'admin@bekasiutara.go.id'],
    [
        'nik' => null,
        'name' => 'Admin Kecamatan',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
    ]
);

User::updateOrCreate(
    ['email' => 'warga@bekasiutara.go.id'],
    [
        'nik' => '3275031205950001',
        'name' => 'Warga Bekasi Utara',
        'password' => Hash::make('user123'),
        'role' => 'user',
    ]
    );
    }
}