<?php

namespace Database\Seeders;

use App\Models\PublicInfo;
use Illuminate\Database\Seeder;

class PublicInfoSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Ketentuan Sebelum Berkunjung',
                'icon' => 'clipboard',
                'theme' => 'blue',
                'sort_order' => 1,
                'points' => [
                    'Lakukan booking nomor antrean terlebih dahulu melalui portal ini.',
                    'Siapkan dokumen asli dan fotokopi sesuai daftar persyaratan layanan.',
                    'Datang minimal 15 menit lebih awal sebelum jam panggilan loket Anda.',
                ],
            ],
            [
                'title' => 'Jam Operasional Pelayanan',
                'icon' => 'clock',
                'theme' => 'amber',
                'sort_order' => 2,
                'points' => [
                    'Senin – Kamis: 08.00 – 16.00 WIB',
                    'Jumat: 08.00 – 16.30 WIB',
                    'Jam Istirahat: 12.00 – 13.00 WIB (Sabtu, Minggu & Libur Nasional tutup)',
                ],
            ],
            [
                'title' => 'Layanan Transparan & Bebas Pungli',
                'icon' => 'shield',
                'theme' => 'green',
                'sort_order' => 3,
                'points' => [
                    'Seluruh pelayanan administrasi kecamatan dilaksanakan sesuai standar operasional resmi.',
                    'Pemantauan kuota harian dan nomor loket dilakukan secara transparan dan real-time.',
                ],
            ],
            [
                'title' => 'Ramah Warga & Mudah Diakses',
                'icon' => 'accessibility',
                'theme' => 'blue',
                'sort_order' => 4,
                'points' => [
                    'Portal dapat diakses dengan nyaman melalui komputer, tablet, maupun ponsel.',
                    'Tersedia loket prioritas bagi lansia, ibu hamil, dan penyandang disabilitas di kantor kecamatan.',
                ],
            ],
        ];

        foreach ($items as $item) {
            PublicInfo::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}