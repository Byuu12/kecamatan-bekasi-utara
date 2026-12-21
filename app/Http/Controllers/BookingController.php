<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
// Daftar booking milik user (Admin diarahkan ke kelola antrean)
public function myBookings()
{
    if (auth()->user()->isAdmin()) {
        return redirect()->route('booking.admin');
    }

    $bookings = Booking::with('service')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('services.bookings.my', compact('bookings'));
}

    // Proses booking nomor antrean
public function store(Request $request)
{
    if (auth()->user()->isAdmin()) {
        return back()->with('error', 'Akun Admin tidak diperbolehkan melakukan booking tiket antrean.');
    }

    if (empty(auth()->user()->nik)) {
    return redirect()->route('profile.edit')
        ->with('error', 'Anda wajib melengkapi NIK (16 digit) terlebih dahulu sebelum membooking layanan.');
}

    $validated = $request->validate([
        'service_id' => 'required|exists:services,id',
        'booking_date' => 'required|date|after_or_equal:today',
        'notes' => 'nullable|string|max:300',
    ]);

    $date = $validated['booking_date'];

    if (\Carbon\Carbon::parse($date)->isWeekend()) {
        return back()->with('error', 'Kantor Kecamatan Bekasi Utara tutup pada hari Sabtu dan Minggu. Silakan pilih hari Senin–Jumat.');
    }

        try {
            $booking = DB::transaction(function () use ($validated, $date) {
                $service = Service::lockForUpdate()->findOrFail($validated['service_id']);

                // Cek apakah user sudah punya booking aktif untuk layanan & tanggal yang sama
                $alreadyBooked = Booking::where('user_id', auth()->id())
                    ->where('service_id', $service->id)
                    ->whereDate('booking_date', $date)
                    ->whereIn('status', ['menunggu', 'dipanggil'])
                    ->exists();

                if ($alreadyBooked) {
                    throw new \RuntimeException('Anda sudah memiliki nomor antrean aktif untuk layanan ini pada tanggal tersebut.');
                }

                // Hitung kuota terpakai
                $activeCount = Booking::where('service_id', $service->id)
                    ->whereDate('booking_date', $date)
                    ->where('status', '!=', 'dibatalkan')
                    ->count();

                if ($activeCount >= $service->daily_quota) {
                    throw new \RuntimeException('Maaf, kuota antrean untuk layanan ini pada tanggal tersebut sudah penuh.');
                }

                // Ambil urutan terakhir (termasuk yang dibatalkan agar nomor tidak bentrok)
                $lastSeq = Booking::where('service_id', $service->id)
                    ->whereDate('booking_date', $date)
                    ->max('queue_sequence') ?? 0;

                $nextSeq = $lastSeq + 1;

                // Format kode loket, contoh: "Loket 1" -> "L1-001"
                $digits = preg_replace('/\D/', '', $service->counter_number);
                $prefix = $digits ? 'L' . $digits : 'L' . $service->id;
                $queueNumber = sprintf('%s-%03d', $prefix, $nextSeq);

                return Booking::create([
                    'user_id' => auth()->id(),
                    'service_id' => $service->id,
                    'booking_date' => $date,
                    'queue_sequence' => $nextSeq,
                    'queue_number' => $queueNumber,
                    'notes' => $validated['notes'] ?? null,
                    'status' => 'menunggu',
                ]);
            });

            return redirect()->route('booking.my')
                ->with('success', "Booking berhasil! Nomor antrean Anda: {$booking->queue_number} ({$booking->service->counter_number}).");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

// Batalkan booking oleh user (hanya jika status masih 'menunggu')
public function cancel(Booking $booking)
{
    if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
        abort(403);
    }

    if ($booking->status !== 'menunggu') {
        return back()->with('error', 'Antrean tidak dapat dibatalkan karena status sudah diperbarui oleh petugas.');
    }

    $booking->update(['status' => 'dibatalkan']);

    return back()->with('success', "Nomor antrean {$booking->queue_number} telah dibatalkan.");
}

    // Halaman Admin untuk mengelola seluruh antrean
    public function adminIndex(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        $month = $request->query('month');

        $bookings = Booking::with(['user', 'service'])
            ->when($month, fn($q) => $q->whereYear('booking_date', substr($month, 0, 4))->whereMonth('booking_date', substr($month, 5, 2)))
            ->when(!$month && $date, fn($q) => $q->whereDate('booking_date', $date))
            ->orderBy('booking_date')
            ->orderBy('service_id')
            ->orderBy('queue_sequence')
            ->get();

        return view('services.bookings.admin', compact('bookings', 'date', 'month'));
    }

    // Export Laporan Antrean ke CSV/Excel (Khusus Admin)
    public function exportCsv(Request $request)
    {
        $date = $request->query('date');
        $month = $request->query('month');

        $bookings = Booking::with(['user', 'service'])
            ->when($month, fn($q) => $q->whereYear('booking_date', substr($month, 0, 4))->whereMonth('booking_date', substr($month, 5, 2)))
            ->when(!$month && $date, fn($q) => $q->whereDate('booking_date', $date))
            ->orderBy('booking_date')
            ->orderBy('service_id')
            ->orderBy('queue_sequence')
            ->get();

        $suffix = $month ?: ($date ?: 'semua');
        $filename = "laporan-antrean-bekasi-utara-{$suffix}.csv";

        return response()->streamDownload(function () use ($bookings) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar karakter terbaca rapi di Microsoft Excel Windows
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nomor Antrean',
                'Tanggal Kunjungan',
                'Loket',
                'Layanan',
                'NIK Pemohon',
                'Nama Pemohon',
                'Email',
                'No. WhatsApp',
                'Kelurahan',
                'Catatan',
                'Status',
            ]);

            foreach ($bookings as $idx => $b) {
                $nik = $b->user->nik ? '="' . $b->user->nik . '"' : '-';
                $phone = $b->user->phone ? '="' . $b->user->phone . '"' : '-';

                fputcsv($handle, [
                    $idx + 1,
                    $b->queue_number,
                    $b->booking_date->format('d-m-Y'),
                    $b->service->counter_number,
                    $b->service->name,
                    $nik,
                    $b->user->name,
                    $b->user->email,
                    $phone,
                    $b->user->kelurahan ? 'Kel. ' . $b->user->kelurahan : '-',
                    $b->notes ?? '-',
                    strtoupper($b->status),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Update status antrean oleh Admin
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,dipanggil,selesai,dibatalkan',
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status antrean {$booking->queue_number} diperbarui.");
    }
}