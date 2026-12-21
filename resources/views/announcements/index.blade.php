@extends('layouts.app')

@section('title', 'Kelola Pengumuman - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2><x-icon name="megaphone" size="20" /> Kelola Pengumuman &amp; Running Text</h2>
            <p>Pengumuman yang aktif dan dicentang akan otomatis tampil di teks berjalan (topbar) &amp; halaman beranda.</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">← Dashboard</a>
            <a href="{{ route('pengumuman.create') }}" class="btn">+ Tambah Pengumuman</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul &amp; Isi Pengumuman</th>
                        <th>Jenis</th>
                        <th>Tampil di Running Text</th>
                        <th>Status</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $item)
                    <tr>
                        <td>
                            <strong style="color:var(--blue)">{{ $item->title }}</strong><br>
                            <small style="color:var(--muted)">{{ $item->content }}</small>
                        </td>
                        <td><span class="tag">{{ strtoupper($item->type) }}</span></td>
                        <td>
                            <span class="tag" style="background:{{ $item->show_in_ticker ? 'var(--sky)' : '#f1f5f9' }};color:{{ $item->show_in_ticker ? 'var(--blue2)' : 'var(--muted)' }}">
                                {{ $item->show_in_ticker ? 'YA' : 'TIDAK' }}
                            </span>
                        </td>
                        <td>
                            <span class="tag" style="background:{{ $item->is_active ? 'var(--green-bg)' : 'var(--red-bg)' }};color:{{ $item->is_active ? 'var(--green)' : 'var(--red)' }}">
                                {{ $item->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center">
                                <a href="{{ route('pengumuman.edit', $item) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('pengumuman.destroy', $item) }}" method="POST" style="margin:0" 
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
                        <td colspan="5" style="text-align:center;color:var(--muted);padding:26px">
                            Belum ada pengumuman. Klik <strong>+ Tambah Pengumuman</strong> untuk membuat informasi baru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection