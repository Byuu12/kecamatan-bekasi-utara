@extends('layouts.app')

@section('title', 'Edit Layanan - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:780px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2>Edit Layanan</h2>
            <p>Perbarui informasi layanan <strong>{{ $service->name }}</strong>.</p>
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
        <form action="{{ route('layanan.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="icon" value="{{ old('icon', $service->icon ?? 'service') }}">

            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $service->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="info-grid">
                <div class="form-group">
                    <label>Nomor Loket</label>
                    <input type="text" name="counter_number" class="form-control" value="{{ old('counter_number', $service->counter_number) }}" required>
                </div>

                <div class="form-group">
                    <label>Kuota Harian</label>
                    <input type="number" name="daily_quota" class="form-control" min="1" max="500" value="{{ old('daily_quota', $service->daily_quota) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="form-control" required>{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Persyaratan</label>
                <textarea name="requirements_text" rows="4" class="form-control" required>{{ old('requirements_text', implode("\n", $service->requirements ?? [])) }}</textarea>
                <span class="form-hint">Tulis 1 poin persyaratan per baris.</span>
            </div>

            <div class="form-group">
                <label>Alur / Langkah Pengurusan</label>
                <textarea name="steps_text" rows="4" class="form-control" required>{{ old('steps_text', implode("\n", $service->steps ?? [])) }}</textarea>
                <span class="form-hint">Tulis 1 langkah per baris.</span>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('layanan.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection