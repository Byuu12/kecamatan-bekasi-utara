@extends('layouts.app')

@section('title', 'Tambah Pengumuman - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:740px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2><input type="hidden" name="icon" value="{{ old('icon', $service->icon ?? 'service') }}"> <x-icon name="plus" size="20" /> Tambah Pengumuman Baru</h2>
            <p>Buat pengumuman baru untuk tampil di running text dan halaman beranda.</p>
        </div>
        <a href="{{ route('pengumuman.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('pengumuman.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Judul Pengumuman</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Jadwal Pelayanan Keliling" required>
            </div>

            <div class="form-group">
                <label>Jenis Pengumuman</label>
                <select name="type" class="form-control" required>
                    <option value="info" {{ old('type') === 'info' ? 'selected' : '' }}>Informasi Umum (Biru)</option>
                    <option value="jadwal" {{ old('type') === 'jadwal' ? 'selected' : '' }}>Jadwal Pelayanan (Kuning)</option>
                    <option value="penting" {{ old('type') === 'penting' ? 'selected' : '' }}>Pengumuman Penting (Merah)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Isi Pengumuman (Maks. 500 karakter)</label>
                <textarea name="content" rows="3" class="form-control" placeholder="Tulis isi pengumuman yang jelas dan singkat..." required>{{ old('content') }}</textarea>
            </div>

            <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:20px;font-size:14px">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="show_in_ticker" value="1" checked> Tampilkan di Running Text (Topbar)
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" checked> Status Aktif
                </label>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn">Simpan Pengumuman</button>
                <a href="{{ route('pengumuman.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection