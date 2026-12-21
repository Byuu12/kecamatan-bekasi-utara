@extends('layouts.app')

@section('title', 'Tambah Akun Admin - Kecamatan Bekasi Utara')

@section('content')
<section class="section" style="max-width:640px;margin:34px auto">
    <div class="section-head">
        <div>
            <h2>Tambah Akun Admin Baru</h2>
            <p>Buat akun pengelola baru untuk mengakses Panel Admin Kecamatan Bekasi Utara.</p>
        </div>
        <a href="{{ route('admins.index') }}" class="btn-secondary">← Kembali</a>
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
        <form action="{{ route('admins.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Pengelola / Petugas</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Petugas Loket 1" required autofocus>
            </div>

            <div class="form-group">
                <label>Email Login Admin</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="petugas@bekasiutara.go.id" required>
                <span class="form-hint">Email ini digunakan untuk masuk melalui tab Login Admin.</span>
            </div>

            <div class="form-group">
                <label>Nomor Kontak / WhatsApp (Opsional)</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
            </div>

            <div class="form-group">
                <label>Password</label>
                <div style="position:relative">
                    <input type="password" name="password" id="newAdminPass" class="form-control" placeholder="Minimal 8 karakter (huruf & angka)" style="padding-right:44px" required>
                    <button type="button" onclick="toggleAdminPass('newAdminPass', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                        <x-icon name="eye" size="18" />
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <div style="position:relative">
                    <input type="password" name="password_confirmation" id="newAdminPassConf" class="form-control" placeholder="Ulangi password" style="padding-right:44px" required>
                    <button type="button" onclick="toggleAdminPass('newAdminPassConf', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                        <x-icon name="eye" size="18" />
                    </button>
                </div>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <button type="submit" class="btn">Simpan Akun Admin</button>
                <a href="{{ route('admins.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
function toggleAdminPass(id, btn){
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.style.color = input.type === 'text' ? 'var(--blue2)' : 'var(--muted)';
}
</script>
@endpush