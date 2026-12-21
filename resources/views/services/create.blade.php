@extends('layouts.app')

@section('title', 'Tambah Layanan - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:780px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2>Tambah Layanan Baru</h2>
            <p>Isi informasi layanan, nomor loket, kuota harian, persyaratan, dan alur pengurusan.</p>
        </div>
        <a href="{{ route('layanan.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <ul style="margin:0;padding-left:18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('layanan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="icon" value="service">

            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Surat Pengantar Nikah" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="info-grid">
                <div class="form-group">
                    <label>Nomor Loket</label>
                    <input type="text" name="counter_number" class="form-control" value="{{ old('counter_number', 'Loket 1') }}" placeholder="Contoh: Loket 1" required>
                </div>

                <div class="form-group">
                    <label>Kuota Harian</label>
                    <input type="number" name="daily_quota" class="form-control" min="1" max="500" value="{{ old('daily_quota', 30) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="form-control" required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>Persyaratan</label>
                <textarea name="requirements_text" rows="4" class="form-control" placeholder="Fotokopi KTP&#10;Fotokopi Kartu Keluarga&#10;Surat pengantar RT/RW" required>{{ old('requirements_text') }}</textarea>
                <span class="form-hint">Tulis 1 poin persyaratan per baris (tekan Enter untuk baris baru).</span>
            </div>

            <div class="form-group">
                <label>Alur / Langkah Pengurusan</label>
                <textarea name="steps_text" rows="4" class="form-control" placeholder="Booking nomor antrean online&#10;Datang ke loket kecamatan&#10;Verifikasi berkas oleh petugas" required>{{ old('steps_text') }}</textarea>
                <span class="form-hint">Tulis 1 langkah per baris.</span>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <button type="submit" class="btn">Simpan Layanan</button>
                <a href="{{ route('layanan.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection