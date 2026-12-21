<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Jam Pelayanan Resmi Kecamatan Bekasi Utara',
                'content' => 'Pelayanan loket dibuka setiap Senin–Kamis pukul 08.00–16.00 WIB dan Jumat pukul 08.00–16.30 WIB (istirahat 12.00–13.00 WIB).',
                'type' => 'jadwal',
                'show_in_ticker' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Wajib Booking Antrean Sebelum Berkunjung',
                'content' => 'Warga dimohon melakukan booking nomor antrean secara online melalui portal ini sebelum datang ke loket pelayanan.',
                'type' => 'penting',
                'show_in_ticker' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Pelayanan Administrasi Bebas Pungli',
                'content' => 'Seluruh pelayanan surat pengantar dan administrasi kependudukan dilaksanakan sesuai ketentuan resmi tanpa pungutan liar.',
                'type' => 'info',
                'show_in_ticker' => true,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}