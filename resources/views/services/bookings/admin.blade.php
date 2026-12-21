@extends('layouts.app')

@section('title', 'Kelola Antrean - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2 style="display:flex;align-items:center;gap:8px"><x-icon name="clipboard" size="22" /> Kelola Antrean Layanan</h2>
            <p>Pantau, filter per hari/bulan, ubah status, dan unduh laporan antrean warga.</p>
        </div>

        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <form method="GET" action="{{ route('booking.admin') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:0">
                <input type="date" name="date" value="{{ $date }}" class="form-control" style="width:auto">
                <button type="submit" class="btn-secondary">Filter Hari</button>
            </form>

            <form method="GET" action="{{ route('booking.admin') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:0">
                <input type="month" name="month" value="{{ $month }}" class="form-control" style="width:auto">
                <button type="submit" class="btn-secondary">Filter Bulan</button>
            </form>

            <a href="{{ route('booking.export', $month ? ['month' => $month] : ['date' => $date]) }}" class="btn" style="padding:10px 15px;font-size:13.5px">
                <x-icon name="download" size="15" /> Unduh Excel (CSV)
            </a>

            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">← Dashboard</a>
        </div>
    </div>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px">
            <span class="tag">
    @if(!empty($month))
        Bulan: {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}
    @else
        Tanggal: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
    @endif
    · {{ $bookings->count() }} antrean
</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>Loket &amp; Layanan</th>
                        <th>Data Pemohon (NIK)</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    @php
                        $badgeBg = match($b->status) {
                            'dipanggil' => 'var(--sky)',
                            'selesai' => 'var(--green-bg)',
                            'dibatalkan' => 'var(--red-bg)',
                            default => 'var(--amber-bg)',
                        };
                        $badgeColor = match($b->status) {
                            'dipanggil' => 'var(--blue2)',
                            'selesai' => 'var(--green)',
                            'dibatalkan' => 'var(--red)',
                            default => 'var(--amber)',
                        };
                    @endphp
                    <tr>
                        <td><strong style="font-size:17px;color:var(--blue)">{{ $b->queue_number }}</strong></td>
                        <td>
                            <span class="tag tag-loket" style="margin-bottom:4px">{{ $b->service->counter_number }}</span><br>
                            <strong>{{ $b->service->name }}</strong>
                            @if($b->notes)<br><small style="color:var(--muted)">Catatan: {{ $b->notes }}</small>@endif
                        </td>
                        <td>
                            <strong>{{ $b->user->name }}</strong><br>
                            <small style="color:var(--blue);font-weight:700">NIK: {{ $b->user->nik ?? 'Belum dilengkapi' }}</small><br>
                            <small style="color:var(--muted)">{{ $b->user->email }}</small>
                            @if($b->user->phone || $b->user->kelurahan)
                                <br><small style="color:var(--blue2);font-weight:600">
                                    {{ $b->user->phone ? 'WA: ' . $b->user->phone : '' }}
                                    {{ $b->user->kelurahan ? ' · Kel. ' . $b->user->kelurahan : '' }}
                                </small>
                            @endif
                        </td>
                        <td>{{ $b->booking_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="tag" style="background:{{ $badgeBg }};color:{{ $badgeColor }}">
                                {{ strtoupper($b->status) }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('booking.status', $b) }}" method="POST" style="display:flex;gap:6px;align-items:center;margin:0">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-control" style="padding:6px 10px;width:auto;font-size:13px">
                                    @foreach(['menunggu','dipanggil','selesai','dibatalkan'] as $st)
                                        <option value="{{ $st }}" {{ $b->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-edit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:var(--muted);padding:26px">
                            Belum ada antrean pada tanggal {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection