@extends('layouts.app')

@section('title', 'Tambah Info Masyarakat - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:740px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2>Tambah Kartu Informasi Masyarakat</h2>
            <p>Tambahkan panduan baru untuk ditampilkan pada halaman beranda.</p>
        </div>
        <a href="{{ route('info-masyarakat.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('info-masyarakat.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Judul Kartu Informasi</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Ketentuan Sebelum Berkunjung" required>
            </div>

            <div class="info-grid">
                <div class="form-group">
                    <label>Ikon Kartu</label>
                    <select name="icon" class="form-control" required>
                        @foreach($iconOptions as $key => $label)
                            <option value="{{ $key }}" {{ old('icon') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Warna Aksen Ikon</label>
                    <select name="theme" class="form-control" required>
                        <option value="blue" {{ old('theme') === 'blue' ? 'selected' : '' }}>Biru</option>
                        <option value="amber" {{ old('theme') === 'amber' ? 'selected' : '' }}>Kuning / Amber</option>
                        <option value="green" {{ old('theme') === 'green' ? 'selected' : '' }}>Hijau</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Urutan Tampil</label>
                <input type="number" name="sort_order" class="form-control" min="1" max="99" value="{{ old('sort_order', 1) }}" required>
            </div>

            <div class="form-group">
                <label>Poin-Poin Informasi</label>
                <textarea name="points_text" rows="5" class="form-control" placeholder="Tulis 1 poin per baris..." required>{{ old('points_text') }}</textarea>
                <span class="form-hint">Tulis 1 poin informasi per baris (tekan Enter untuk poin baru).</span>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn">Simpan Informasi</button>
                <a href="{{ route('info-masyarakat.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection