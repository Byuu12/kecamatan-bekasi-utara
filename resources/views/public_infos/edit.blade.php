@extends('layouts.app')

@section('title', 'Edit Info Masyarakat - Admin Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:740px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2>Edit Kartu Informasi Masyarakat</h2>
            <p>Perbarui isi kartu <strong>{{ $info->title }}</strong>.</p>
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
        <form action="{{ route('info-masyarakat.update', $info) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Judul Kartu Informasi</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $info->title) }}" required>
            </div>

            <div class="info-grid">
                <div class="form-group">
                    <label>Ikon Kartu</label>
                    <select name="icon" class="form-control" required>
                        @foreach($iconOptions as $key => $label)
                            <option value="{{ $key }}" {{ old('icon', $info->icon) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Warna Aksen Ikon</label>
                    <select name="theme" class="form-control" required>
                        <option value="blue" {{ old('theme', $info->theme) === 'blue' ? 'selected' : '' }}>Biru</option>
                        <option value="amber" {{ old('theme', $info->theme) === 'amber' ? 'selected' : '' }}>Kuning / Amber</option>
                        <option value="green" {{ old('theme', $info->theme) === 'green' ? 'selected' : '' }}>Hijau</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Urutan Tampil</label>
                <input type="number" name="sort_order" class="form-control" min="1" max="99" value="{{ old('sort_order', $info->sort_order) }}" required>
            </div>

            <div class="form-group">
                <label>Poin-Poin Informasi</label>
                <textarea name="points_text" rows="5" class="form-control" required>{{ old('points_text', implode("\n", $info->points ?? [])) }}</textarea>
                <span class="form-hint">Tulis 1 poin informasi per baris.</span>
            </div>

            <div style="display:flex;gap:10px">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('info-masyarakat.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection