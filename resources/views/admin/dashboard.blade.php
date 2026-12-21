@extends('layouts.app')

@section('title', 'Dashboard Admin - Kecamatan Bekasi Utara')

@section('content')
{{-- Banner Header Admin --}}
<section class="hero-modern" style="margin-top:24px">
    <div class="hero-inner" style="grid-template-columns:1.3fr .7fr;padding:32px 36px">
        <div>
            <div class="eyebrow-pill">
                <span class="dot-live"></span>
                Panel Pengelola Kecamatan · Sesi sejak {{ session('login_at', '-') }}
            </div>
            <h1 style="font-size:clamp(24px,3.2vw,34px);margin:12px 0 8px">Dashboard Admin Pelayanan</h1>
            <p class="hero-desc" style="font-size:14px">
                Pantau antrean warga hari ini ({{ \Carbon\Carbon::parse($today)->format('d M Y') }}), status penggunaan kuota loket per tanggal, dan kelola layanan publik Kecamatan Bekasi Utara.
            </p>
        </div>

        <div class="hero-glass" style="display:flex;flex-direction:column;gap:9px">
            <a href="{{ route('layanan.create') }}" class="btn" style="width:100%">
                <x-icon name="plus" size="16" /> Tambah Layanan Baru
            </a>
            <a href="{{ route('booking.admin') }}" class="glass-link glass-link-white">
                <span style="display:inline-flex;align-items:center;gap:6px"><x-icon name="clipboard" size="15" /> Kelola Semua Antrean</span>
                <span>→</span>
            </a>
            <a href="{{ route('admins.index') }}" class="glass-link" style="background:#ffffff20;color:#fff;border:1px solid #ffffff30">
                <span style="display:inline-flex;align-items:center;gap:6px"><x-icon name="user" size="15" /> Kelola Akun Admin</span>
                <span>→</span>
            </a>
            <a href="{{ route('logs.index') }}" class="glass-link" style="background:#ffffff20;color:#fff;border:1px solid #ffffff30">
                <span style="display:inline-flex;align-items:center;gap:6px"><x-icon name="shield" size="15" /> Log Login &amp; Logout</span>
                <span>→</span>
            </a>
        </div>
    </div>
</section>

{{-- 4 Kartu KPI Ringkas --}}
<section class="admin-grid-4">
    <div class="kpi-card" style="box-shadow:0 3px 12px #123b6608">
        <div>
            <small>Antrean Aktif &amp; Mendatang</small>
            <strong>{{ $todayTotal }}</strong>
        </div>
        <div class="kpi-icon" style="color:var(--blue)"><x-icon name="ticket" size="22" /></div>
    </div>

    <div class="kpi-card" style="box-shadow:0 3px 12px #123b6608">
        <div>
            <small>Menunggu / Dipanggil</small>
            <strong style="color:var(--amber)">{{ $todayWaiting }}</strong>
        </div>
        <div class="kpi-icon" style="background:var(--amber-bg);color:var(--amber)"><x-icon name="clock" size="22" /></div>
    </div>

    <div class="kpi-card" style="box-shadow:0 3px 12px #123b6608">
        <div>
            <small>Selesai Hari Ini</small>
            <strong style="color:var(--green)">{{ $todayCompleted }}</strong>
        </div>
        <div class="kpi-icon" style="background:var(--green-bg);color:var(--green)"><x-icon name="check" size="22" /></div>
    </div>

    <div class="kpi-card" style="box-shadow:0 3px 12px #123b6608">
        <div>
            <small>Layanan &amp; Warga Terdaftar</small>
            <strong>{{ $totalServices }} <span style="font-size:13px;font-weight:600;color:var(--muted)">/ {{ $totalUsers }} warga</span></strong>
        </div>
        <div class="kpi-icon" style="color:var(--blue)"><x-icon name="building" size="22" /></div>
    </div>
</section>

{{-- 2 Kolom: Kiri = Antrean Aktif, Kanan = Monitor Kuota Loket --}}
<section class="admin-grid-2">
    {{-- Kolom Kiri: Antrean Aktif --}}
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:10px;flex-wrap:wrap">
            <div>
                <h3 style="margin:0;color:var(--blue);font-size:17px;display:flex;align-items:center;gap:8px">
                    <x-icon name="megaphone" size="18" /> Antrean Aktif (Hari Ini &amp; Mendatang)
                </h3>
                <small style="color:var(--muted)">Klik tombol aksi untuk memanggil atau menyelesaikan antrean.</small>
            </div>
            <a href="{{ route('booking.admin') }}" class="btn-secondary" style="padding:7px 12px;font-size:12.5px">Lihat semua →</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor &amp; Tanggal</th>
                        <th>Pemohon (NIK) &amp; Layanan</th>
                        <th>Status</th>
                        <th>Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeQueues as $q)
                        <tr>
                            <td>
                                <strong style="font-size:16px;color:var(--blue)">{{ $q->queue_number }}</strong><br>
                                <small style="color:var(--muted)">{{ $q->service->counter_number }} · {{ $q->booking_date->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <strong>{{ $q->user->name }}</strong><br>
                                <small style="color:var(--blue2);font-weight:700">NIK: {{ $q->user->nik ?? 'Belum diisi' }}</small><br>
                                <small style="color:var(--muted)">{{ $q->service->name }}</small>
                            </td>
                            <td>
                                <span class="tag" style="background:{{ $q->status === 'dipanggil' ? 'var(--green-bg)' : 'var(--amber-bg)' }};color:{{ $q->status === 'dipanggil' ? 'var(--green)' : 'var(--amber)' }}">
                                    {{ strtoupper($q->status) }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap">
                                    @if($q->status === 'menunggu')
                                        <form action="{{ route('booking.status', $q) }}" method="POST" style="margin:0">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="dipanggil">
                                            <button type="submit" class="btn-xs" style="background:var(--sky);color:var(--blue2)">Panggil</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('booking.status', $q) }}" method="POST" style="margin:0">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn-xs" style="background:var(--green-bg);color:var(--green)">Selesai</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--muted);padding:26px">
                                Belum ada antrean aktif untuk hari ini maupun jadwal mendatang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kolom Kanan: Monitor Kuota Loket dengan Filter Tanggal --}}
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;gap:10px;flex-wrap:wrap">
            <div>
                <h3 style="margin:0;color:var(--blue);font-size:17px;display:flex;align-items:center;gap:8px">
                    <x-icon name="building" size="18" /> Kuota Loket
                </h3>
                <small style="color:var(--muted)">
                    Tanggal: <strong>{{ \Carbon\Carbon::parse($quotaDate)->translatedFormat('l, d M Y') }}</strong>
                </small>
            </div>
            <a href="{{ route('layanan.index') }}" class="btn-secondary" style="padding:7px 12px;font-size:12.5px">Atur kuota →</a>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex;gap:8px;align-items:center;margin-bottom:14px;flex-wrap:wrap">
            <input type="date" name="quota_date" value="{{ $quotaDate }}" class="form-control" style="width:auto;padding:7px 10px;font-size:13px">
            <button type="submit" class="btn-secondary" style="padding:7px 12px;font-size:13px">Cek Tanggal</button>
            @if($quotaDate !== $defaultQuotaDate)
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary" style="padding:7px 12px;font-size:13px">Reset</a>
            @endif
        </form>

        @if(\Carbon\Carbon::parse($quotaDate)->isWeekend())
            <div class="notice" style="margin-bottom:12px;font-size:12.5px">
                Tanggal yang dipilih adalah hari libur akhir pekan (Sabtu/Minggu) — loket pelayanan tutup.
            </div>
        @endif

        <div style="display:flex;flex-direction:column;gap:12px">
            @foreach($services as $svc)
                @php
                    $used = $svc->usedQuotaOn($quotaDate);
                    $remaining = $svc->remainingQuotaOn($quotaDate);
                    $pct = $svc->daily_quota > 0 ? min(100, round(($used / $svc->daily_quota) * 100)) : 0;
                @endphp
                <div style="padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:#fafcfe">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:13.5px">
                        <strong style="color:var(--blue)">{{ $svc->name }}</strong>
                        <span class="tag tag-loket">{{ $svc->counter_number }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--muted);margin-top:6px">
                        <span>Terpakai: <strong>{{ $used }}</strong> / {{ $svc->daily_quota }}</span>
                        <span style="color:{{ $remaining > 0 ? 'var(--green)' : 'var(--red)' }};font-weight:700">
                            Sisa: {{ $remaining }}
                        </span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection