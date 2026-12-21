<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $today = now()->toDateString();
        $defaultQuotaDate = now()->isWeekend()
            ? Carbon::parse($today)->nextWeekday()->toDateString()
            : $today;

        $quotaDate = $request->query('quota_date', $defaultQuotaDate);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $quotaDate)) {
            $quotaDate = $defaultQuotaDate;
        }

        $totalServices = Service::count();
        $totalUsers = User::where('role', 'user')->count();

        $todayTotal = Booking::whereDate('booking_date', '>=', $today)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $todayWaiting = Booking::whereDate('booking_date', '>=', $today)
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->count();

        $todayCompleted = Booking::whereDate('booking_date', $today)
            ->where('status', 'selesai')
            ->count();

        $services = Service::orderBy('counter_number')->get();

        $activeQueues = Booking::with(['user', 'service'])
            ->whereDate('booking_date', '>=', $today)
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->orderBy('booking_date')
            ->orderBy('queue_sequence')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'today',
            'quotaDate',
            'defaultQuotaDate',
            'totalServices',
            'totalUsers',
            'todayTotal',
            'todayWaiting',
            'todayCompleted',
            'services',
            'activeQueues'
        ));
    }
}