@extends('layouts.app')

@section('title', 'Kelola Info Masyarakat - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2 style="display:flex;align-items:center;gap:8px">
                <x-icon name="info" size="22" /> Kelola Informasi untuk Masyarakat
            </h2>
            <p>Ubah isi kartu panduan masyarakat yang tampil di halaman beranda.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">← Dashboard</a>
            <a href="{{ route('info-masyarakat.create') }}" class="btn">
                <x-icon name="plus" size="16" /> Tambah Kartu Info
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:70px">Urutan</th>
                        <th>Judul &amp; Poin Informasi</th>
                        <th>Ikon &amp; Warna</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($infos as $item)
                    @php
                        $badgeStyle = match($item->theme) {
                            'amber' => 'background:var(--amber-bg);color:var(--amber)',
                            'green' => 'background:var(--green-bg);color:var(--green)',
                            default => 'background:var(--sky);color:var(--blue)',
                        };
                    @endphp
                    <tr>
                        <td><strong style="color:var(--blue)">#{{ $item->sort_order }}</strong></td>
                        <td>
                            <strong style="color:var(--blue);font-size:15px">{{ $item->title }}</strong>
                            <ul style="margin:6px 0 0;padding-left:18px;font-size:13px;color:var(--muted)">
                                @foreach($item->points ?? [] as $pt)
                                    <li>{{ $pt }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <span class="info-badge" style="{{ $badgeStyle }};width:36px;height:36px">
                                <x-icon :name="$item->icon" size="18" />
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center">
                                <a href="{{ route('info-masyarakat.edit', $item) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('info-masyarakat.destroy', $item) }}" method="POST" style="margin:0" 
                                    data-confirm-title="Konfirmasi Hapus"
                                    data-confirm="Yakin ingin menghapus data ini?"
                                    data-confirm-btn="Ya, Hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:var(--muted);padding:26px">
                            Belum ada data informasi masyarakat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection