@extends('layouts.app')

@section('title', 'Edit Pengumuman - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:740px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2><x-icon name="edit" size="20" /> Edit Pengumuman</h2>
            <p>Perbarui isi dan status pengumuman.</p>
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
        <form action="{{ route('pengumuman.update', $announcement) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Judul Pengumuman</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Pengumuman</label>
                <select name="type" class="form-control" required>
                    <option value="info" {{ old('type', $announcement->type) === 'info' ? 'selected' : '' }}>Informasi Umum (Biru)</option>
                    <option value="jadwal" {{ old('type', $announcement->type) === 'jadwal' ? 'selected' : '' }}>Jadwal Pelayanan (Kuning)</option>
                    <option value="penting" {{ old('type', $announcement->type) === 'penting' ? 'selected' : '' }}>Pengumuman Penting (Merah)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Isi Pengumuman</label>
                <textarea name="content" rows="3" class="form-control" required>{{ old('content', $announcement->content) }}</textarea>
            </div>

            <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:20px;font-size:14px">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="show_in_ticker" value="1" {{ old('show_in_ticker', $announcement->show_in_ticker) ? 'checked' : '' }}>
                    Tampilkan di Running Text (Topbar)
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}>
                    Status Aktif
                </label>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('pengumuman.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection