@extends('layouts.app')

@section('title', 'Kelola Layanan - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2> <x-icon name="settings" size="22" /> Kelola Informasi Layanan</h2>
            <p>Tambah, ubah, dan hapus data layanan, nomor loket, serta kuota harian.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">← Dashboard</a>
            <a href="{{ route('layanan.create') }}" class="btn">+ Tambah Layanan</a>
        </div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('layanan.index') }}" style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:340px" placeholder="Cari nama, kategori, atau loket...">
            <button type="submit" class="btn-secondary">Cari</button>
            @if(request('q'))
                <a href="{{ route('layanan.index') }}" class="btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th>Loket &amp; Kuota</th>
                        <th>Persyaratan / Alur</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    @php $rem = $service->remainingQuotaOn($today); @endphp
                    <tr>
                        <td>
                            <strong style="color:var(--blue)">{{ $service->name }}</strong><br>
                            <small style="color:var(--muted)">{{ $service->description }}</small>
                        </td>
                        <td><span class="tag">{{ $service->category }}</span></td>
                        <td>
                            <span class="tag tag-loket" style="margin-bottom:4px">{{ $service->counter_number }}</span><br>
                            <small style="color:{{ $rem > 0 ? 'var(--green)' : 'var(--red)' }};font-weight:700">
                                Sisa hari ini: {{ $rem }} / {{ $service->daily_quota }}
                            </small>
                        </td>
                        <td style="font-size:13px;color:var(--muted)">
                            {{ count($service->requirements ?? []) }} syarat<br>
                            {{ count($service->steps ?? []) }} langkah
                        </td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center">
                                <a href="{{ route('layanan.edit', $service) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('layanan.destroy', $service) }}" method="POST" style="margin:0"
                                    data-confirm-title="Hapus Layanan?"
                                    data-confirm="Data layanan ini akan dihapus permanen."
                                    data-confirm-btn="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--muted);padding:26px">
                            Belum ada data layanan. Klik <strong>+ Tambah Layanan</strong> untuk membuat data baru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection