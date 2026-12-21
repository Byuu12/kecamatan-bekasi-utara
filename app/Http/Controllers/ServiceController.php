<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private array $categories = [
        'Administrasi Kependudukan',
        'Surat Pengantar',
        'Pengaduan',
        'Informasi Umum',
    ];

public function home()
{
    $today = now()->toDateString();
    $activeDate = now()->isWeekend()
        ? \Carbon\Carbon::parse($today)->nextWeekday()->toDateString()
        : $today;

    // Siapkan 3 hari kerja ke depan (Senin–Jumat)
    $upcomingDates = [];
    $cursor = \Carbon\Carbon::parse($activeDate);
    for ($i = 0; $i < 3; $i++) {
        while ($cursor->isWeekend()) {
            $cursor->addDay();
        }
        $dateStr = $cursor->toDateString();
        $upcomingDates[] = [
            'date' => $dateStr,
            'label' => $dateStr === $today ? 'Hari ini' : $cursor->translatedFormat('D, d/m'),
        ];
        $cursor->addDay();
    }

    $dateStrings = array_column($upcomingDates, 'date');
    $usedCounts = \App\Models\Booking::whereIn('booking_date', $dateStrings)
        ->where('status', '!=', 'dibatalkan')
        ->selectRaw('service_id, DATE(booking_date) as bdate, COUNT(*) as total')
        ->groupBy('service_id', 'bdate')
        ->get()
        ->keyBy(fn($row) => $row->service_id . '|' . $row->bdate);

    $services = Service::latest()->get()->map(function ($s) use ($activeDate, $upcomingDates, $usedCounts) {
        $upcomingQuotas = array_map(function ($ud) use ($s, $usedCounts) {
            $used = (int) ($usedCounts[$s->id . '|' . $ud['date']]->total ?? 0);
            return [
                'date' => $ud['date'],
                'label' => $ud['label'],
                'remaining' => max(0, $s->daily_quota - $used),
                'daily' => $s->daily_quota,
            ];
        }, $upcomingDates);

        $firstRemaining = $upcomingQuotas[0]['remaining'] ?? $s->remainingQuotaOn($activeDate);

        return [
            'id' => $s->id,
            'name' => $s->name,
            'category' => $s->category,
            'counter_number' => $s->counter_number,
            'daily_quota' => $s->daily_quota,
            'remaining_quota' => $firstRemaining,
            'upcoming_quotas' => $upcomingQuotas,
            'icon' => $s->icon,
            'description' => $s->description,
            'requirements' => $s->requirements ?? [],
            'steps' => $s->steps ?? [],
        ];
    });

    $totalRemainingQuota = $services->sum('remaining_quota');

    $todayQueueCount = \App\Models\Booking::whereDate('booking_date', '>=', $today)
        ->whereIn('status', ['menunggu', 'dipanggil'])
        ->count();

    $myActiveBookings = collect();
    if (auth()->check() && !auth()->user()->isAdmin()) {
        $myActiveBookings = auth()->user()->bookings()
            ->with('service')
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->orderBy('booking_date')
            ->get();
    }

    $announcements = \App\Models\Announcement::where('is_active', true)
        ->latest()
        ->take(4)
        ->get();

    $publicInfos = \App\Models\PublicInfo::orderBy('sort_order')->orderBy('id')->get();

    return view('home', compact(
        'services',
        'today',
        'activeDate',
        'totalRemainingQuota',
        'todayQueueCount',
        'myActiveBookings',
        'announcements',
        'publicInfos'
    ));
}

    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%")
                    ->orWhere('counter_number', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $today = now()->toDateString();
        $services = $query->latest()->get();

        return view('services.index', compact('services', 'today'));
    }

    public function create()
    {
        $categories = $this->categories;
        return view('services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'counter_number' => 'required|string|max:50',
            'daily_quota' => 'required|integer|min:1|max:500',
            'icon' => 'nullable|string|max:20',
            'description' => 'required|string',
            'requirements_text' => 'required|string',
            'steps_text' => 'required|string',
        ]);

        Service::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'counter_number' => $validated['counter_number'],
            'daily_quota' => $validated['daily_quota'],
            'icon' => $validated['icon'] ?: '📄',
            'description' => $validated['description'],
            'requirements' => $this->linesToArray($validated['requirements_text']),
            'steps' => $this->linesToArray($validated['steps_text']),
        ]);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $layanan)
    {
        $categories = $this->categories;
        return view('services.edit', [
            'service' => $layanan,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Service $layanan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'counter_number' => 'required|string|max:50',
            'daily_quota' => 'required|integer|min:1|max:500',
            'icon' => 'nullable|string|max:20',
            'description' => 'required|string',
            'requirements_text' => 'required|string',
            'steps_text' => 'required|string',
        ]);

        $layanan->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'counter_number' => $validated['counter_number'],
            'daily_quota' => $validated['daily_quota'],
            'icon' => $validated['icon'] ?: '📄',
            'description' => $validated['description'],
            'requirements' => $this->linesToArray($validated['requirements_text']),
            'steps' => $this->linesToArray($validated['steps_text']),
        ]);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $layanan)
    {
        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    // Endpoint cek sisa kuota per tanggal (dipakai saat user ganti tanggal di modal)
    public function checkQuota(Request $request, Service $service)
    {
        $date = $request->query('date', now()->toDateString());
        return response()->json([
            'daily_quota' => $service->daily_quota,
            'remaining_quota' => $service->remainingQuotaOn($date),
            'counter_number' => $service->counter_number,
        ]);
    }

    public function checkMonthlyQuota(Request $request, Service $service)
    {
        $month = $request->query('month', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', (string) $month)) {
            $month = now()->format('Y-m');
        }

        [$year, $mon] = explode('-', $month);

        $usedByDate = \App\Models\Booking::where('service_id', $service->id)
            ->whereYear('booking_date', $year)
            ->whereMonth('booking_date', $mon)
            ->where('status', '!=', 'dibatalkan')
            ->selectRaw('DATE(booking_date) as bdate, COUNT(*) as total')
            ->groupBy('bdate')
            ->pluck('total', 'bdate');

        $daysInMonth = \Carbon\Carbon::createFromDate((int) $year, (int) $mon, 1)->daysInMonth;
        $quotas = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%04d-%02d-%02d', (int) $year, (int) $mon, $d);
            $used = (int) ($usedByDate[$dateStr] ?? 0);
            $quotas[$dateStr] = max(0, $service->daily_quota - $used);
        }

        return response()->json([
            'daily_quota' => $service->daily_quota,
            'quotas' => $quotas,
        ]);
    }

    private function linesToArray(string $text): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text))
        ));
    }
}