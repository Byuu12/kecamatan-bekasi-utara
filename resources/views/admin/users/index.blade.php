@extends('layouts.app')

@section('title', 'Kelola Akun Admin - Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2 style="display:flex;align-items:center;gap:8px">
                <x-icon name="shield" size="22" /> Kelola Akun Admin
            </h2>
            <p>Daftar pengelola sistem Kecamatan Bekasi Utara (login menggunakan Email, tanpa NIK).</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('admin.dashboard') }}" class="btn-secondary">← Dashboard</a>
            <a href="{{ route('admins.create') }}" class="btn">
                <x-icon name="plus" size="16" /> Tambah Akun Admin
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pengelola</th>
                        <th>Email Login</th>
                        <th>No. Kontak / WA</th>
                        <th>Dibuat</th>
                        <th style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $adm)
                    <tr>
                        <td>
                            <strong style="color:var(--blue)">{{ $adm->name }}</strong>
                            @if($adm->id === auth()->id())
                                <span class="tag" style="margin-left:6px">Akun Anda</span>
                            @endif
                        </td>
                        <td>{{ $adm->email }}</td>
                        <td>{{ $adm->phone ?: '-' }}</td>
                        <td>{{ $adm->created_at->format('d M Y') }}</td>
                        <td>
                            @if($adm->id !== auth()->id())
                                <form action="{{ route('admins.destroy', $adm) }}" method="POST" style="margin:0"
                                      data-confirm-title="Hapus Akun Admin?"
                                      data-confirm="Akun {{ $adm->email }} akan dihapus dan tidak dapat login lagi."
                                      data-confirm-btn="Ya, Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            @else
                                <span style="font-size:12px;color:var(--muted)">Sedang aktif</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection