<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Informasi Administrasi Kependudukan',
                'category' => 'Administrasi Kependudukan',
                'counter_number' => 'Loket 1',
                'daily_quota' => 30,
                'icon' => '🪪',
                'description' => 'Layanan pengurusan dokumen kependudukan seperti KTP-el, Kartu Keluarga (KK), dan surat pindah datang.',
                'requirements' => [
                    'Surat pengantar dari RT/RW setempat.',
                    'Kartu Keluarga (KK) asli dan fotokopi.',
                    'KTP-el asli atau surat keterangan perekaman dari kelurahan.',
                    'Dokumen pendukung perubahan data (akta lahir/buku nikah/ijazah) jika ada.',
                ],
                'steps' => [
                    'Lakukan booking nomor antrean secara online melalui portal ini.',
                    'Datang ke Kantor Kecamatan Bekasi Utara sesuai tanggal kunjungan dengan berkas asli.',
                    'Menuju Loket 1 saat nomor antrean Anda dipanggil.',
                    'Petugas melakukan verifikasi berkas dan pemrosesan dokumen.',
                ],
            ],
            [
                'name' => 'Surat Pengantar',
                'category' => 'Surat Pengantar',
                'counter_number' => 'Loket 2',
                'daily_quota' => 25,
                'icon' => '📄',
                'description' => 'Pengurusan surat pengantar resmi kecamatan untuk keperluan domisili, pengantar nikah, maupun pindah keluar.',
                'requirements' => [
                    'Surat pengantar dari RT/RW dan Kelurahan setempat.',
                    'Fotokopi KTP-el pemohon yang masih berlaku.',
                    'Fotokopi Kartu Keluarga (KK).',
                    'Pas foto 3x4 sebanyak 2 lembar (khusus pengantar nikah/keperluan tertentu).',
                ],
                'steps' => [
                    'Booking nomor antrean terlebih dahulu di portal dan simpan kode antrean.',
                    'Serahkan seluruh berkas ke petugas Loket 2 saat nomor antrean dipanggil.',
                    'Petugas memeriksa kelengkapan dan keabsahan surat dari kelurahan.',
                    'Surat pengantar ditandatangani pejabat berwenang dan diserahkan ke pemohon.',
                ],
            ],
            [
                'name' => 'Informasi Surat Keterangan',
                'category' => 'Surat Pengantar',
                'counter_number' => 'Loket 2',
                'daily_quota' => 25,
                'icon' => '📝',
                'description' => 'Layanan legalisasi dan penerbitan surat keterangan umum seperti SKTM, keterangan usaha, dan ahli waris.',
                'requirements' => [
                    'Surat pengantar RT/RW dan surat keterangan awal dari Kelurahan.',
                    'Fotokopi KTP-el dan Kartu Keluarga (KK) pemohon.',
                    'Surat pernyataan bermeterai Rp10.000 sesuai jenis keterangan.',
                    'Bukti pendukung terkait (foto usaha atau akta kematian untuk ahli waris).',
                ],
                'steps' => [
                    'Pilih tanggal kunjungan dan lakukan booking nomor antrean.',
                    'Bawa berkas persyaratan lengkap ke Loket 2 Kecamatan Bekasi Utara.',
                    'Petugas melakukan verifikasi berkas dan pencatatan registrasi surat.',
                    'Ambil surat keterangan yang telah disahkan setelah proses verifikasi selesai.',
                ],
            ],
            [
                'name' => 'Pengaduan dan Aspirasi',
                'category' => 'Pengaduan',
                'counter_number' => 'Loket 3',
                'daily_quota' => 20,
                'icon' => '💬',
                'description' => 'Layanan penyampaian pengaduan, kritik, saran, serta aspirasi warga terkait pelayanan dan wilayah kecamatan.',
                'requirements' => [
                    'Identitas pelapor (KTP-el dan nomor HP/email yang aktif).',
                    'Uraian kronologi pengaduan atau aspirasi secara jelas.',
                    'Bukti pendukung berupa foto, dokumen, atau titik lokasi (jika ada).',
                ],
                'steps' => [
                    'Booking nomor antrean layanan pengaduan melalui portal.',
                    'Datang ke Loket 3 dan sampaikan laporan kepada petugas penerima aduan.',
                    'Petugas mencatat aduan dan memberikan nomor bukti tindak lanjut.',
                    'Laporan diteruskan kepada seksi terkait untuk ditindaklanjuti.',
                ],
            ],
            [
                'name' => 'Informasi Kegiatan Kecamatan',
                'category' => 'Informasi Umum',
                'counter_number' => 'Loket 4',
                'daily_quota' => 40,
                'icon' => '📢',
                'description' => 'Pusat informasi jadwal kegiatan, sosialisasi, pembinaan warga, serta agenda resmi Kecamatan Bekasi Utara.',
                'requirements' => [
                    'Membawa KTP-el untuk keperluan konsultasi atau pendataan tamu.',
                    'Surat permohonan informasi/kegiatan (jika mewakili lembaga/komunitas).',
                ],
                'steps' => [
                    'Lakukan booking antrean jika ingin berkonsultasi langsung di kantor kecamatan.',
                    'Kunjungi Loket 4 Informasi Umum sesuai nomor antrean Anda.',
                    'Petugas memberikan penjelasan jadwal kegiatan dan program kecamatan.',
                ],
            ],
            [
                'name' => 'Kontak dan Jam Pelayanan',
                'category' => 'Informasi Umum',
                'counter_number' => 'Loket 4',
                'daily_quota' => 30,
                'icon' => '☎️',
                'description' => 'Layanan konsultasi informasi kontak resmi, alur administrasi umum, serta jadwal operasional loket kecamatan.',
                'requirements' => [
                    'Identitas diri pemohon (KTP-el).',
                    'Dokumen awal atau catatan keperluan yang ingin dikonsultasikan.',
                ],
                'steps' => [
                    'Booking nomor antrean pada tanggal kunjungan yang tersedia.',
                    'Datang ke Loket 4 pada jam pelayanan (Senin–Jumat, 08.00–16.00 WIB).',
                    'Petugas memberikan arahan prosedur, estimasi waktu, dan kanal resmi lanjutan.',
                ],
            ],
        ];

        foreach ($services as $item) {
            Service::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}