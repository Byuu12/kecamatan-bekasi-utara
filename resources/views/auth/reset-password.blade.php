@extends('layouts.app')

@section('title', 'Reset Password - Kecamatan Bekasi Utara')

@section('content')
<div class="auth-wrap" style="max-width:460px;margin:48px auto">
    <div class="card" style="padding:30px;border-radius:20px;box-shadow:0 12px 32px #123b6612">
        <div style="text-align:center;margin-bottom:22px">
            <div style="width:60px;height:60px;margin:0 auto 12px;border-radius:16px;background:var(--sky);border:1px solid var(--line);display:grid;place-items:center;color:var(--blue)">
                <x-icon name="lock" size="26" />
            </div>
            <span class="tag">ATUR ULANG PASSWORD</span>
            <h2 style="margin:10px 0 4px;color:var(--blue);font-size:24px">Buat Password Baru</h2>
            <p style="margin:0;color:var(--muted);font-size:13.5px">
                Masukkan password baru untuk akun <strong>{{ $email }}</strong>.
            </p>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="form-group">
                <label>Password Baru</label>
                <div style="position:relative">
                    <input type="password" name="password" id="resetPass" class="form-control" placeholder="Minimal 8 karakter (kombinasi huruf & angka)" style="padding-right:44px" required autofocus>
                    <button type="button" onclick="toggleResetPass('resetPass', this)" title="Tampilkan/Sembunyikan"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                        <x-icon name="eye" size="18" />
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <div style="position:relative">
                    <input type="password" name="password_confirmation" id="resetPassConfirm" class="form-control" placeholder="Ulangi password baru" style="padding-right:44px" required>
                    <button type="button" onclick="toggleResetPass('resetPassConfirm', this)" title="Tampilkan/Sembunyikan"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                        <x-icon name="eye" size="18" />
                    </button>
                </div>
            </div>

            <button type="submit" class="btn" style="width:100%;padding:12px">Simpan Password Baru</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleResetPass(id, btn){
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.style.color = input.type === 'text' ? 'var(--blue2)' : 'var(--muted)';
}
</script>
@endpush