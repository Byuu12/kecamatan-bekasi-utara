@extends('layouts.app')

@section('title', 'Lupa Password - Kecamatan Bekasi Utara')

@section('content')
@php
    $tab = $activeTab ?? (old('email') || $errors->has('email') ? 'admin' : 'user');
@endphp

<div class="auth-wrap" style="max-width:470px;margin:48px auto">
    <div class="card" style="padding:30px;border-radius:20px;box-shadow:0 12px 32px #123b6612">
        <div style="text-align:center;margin-bottom:20px">
            <div style="width:60px;height:60px;margin:0 auto 12px;border-radius:16px;background:var(--sky);border:1px solid var(--line);display:grid;place-items:center">
                <x-logo size="42" />
            </div>
            <span class="tag">PEMULIHAN AKUN</span>
            <h2 style="margin:10px 0 4px;color:var(--blue);font-size:24px" id="forgotHeading">
                {{ $tab === 'admin' ? 'Lupa Password Admin' : 'Lupa Password Warga' }}
            </h2>
            <p style="margin:0;color:var(--muted);font-size:13.5px" id="forgotSubheading">
                {{ $tab === 'admin'
                    ? 'Masukkan Email Admin resmi untuk menerima tautan reset password.'
                    : 'Masukkan NIK (16 digit) Anda untuk menerima tautan reset password ke email terdaftar.' }}
            </p>
        </div>

        {{-- Pemisah Tab Warga vs Admin --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;background:#f4f8fc;border:1px solid #e4eef7;padding:4px;border-radius:12px;margin-bottom:20px">
            <button type="button" id="forgotTabUser" onclick="switchForgotTab('user')"
                    style="border:0;padding:9px 12px;border-radius:9px;font-size:13px;font-weight:800;cursor:pointer;transition:.18s;{{ $tab === 'user' ? 'background:#fff;color:var(--blue);box-shadow:0 2px 8px #123b6616' : 'background:transparent;color:var(--muted)' }}">
                Warga (NIK)
            </button>
            <button type="button" id="forgotTabAdmin" onclick="switchForgotTab('admin')"
                    style="border:0;padding:9px 12px;border-radius:9px;font-size:13px;font-weight:800;cursor:pointer;transition:.18s;{{ $tab === 'admin' ? 'background:#fff;color:var(--blue);box-shadow:0 2px 8px #123b6616' : 'background:transparent;color:var(--muted)' }}">
                Admin (Email)
            </button>
        </div>

        @if(session('dev_reset_url'))
            <div class="notice" style="margin-bottom:16px;word-break:break-all">
                <strong>Mode Uji Coba Lokal (Laragon):</strong><br>
                Klik tautan berikut untuk reset password:<br>
                <a href="{{ session('dev_reset_url') }}" style="color:var(--blue2);font-weight:800;text-decoration:underline">
                    {{ session('dev_reset_url') }}
                </a>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error" style="margin:0 0 16px">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- FORM 1: LUPA PASSWORD WARGA (NIK) --}}
        <div id="forgotPanelUser" style="{{ $tab === 'user' ? '' : 'display:none' }}">
            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="user">

                <div class="form-group">
                    <label>NIK Warga (16 Digit)</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik') }}"
                           maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
                           placeholder="Contoh: 3275031205950001" required>
                </div>

                <button type="submit" class="btn" style="width:100%;padding:12px">Kirim Reset Password Warga</button>
            </form>

            <p style="text-align:center;font-size:13.5px;color:var(--muted);margin:18px 0 0">
                Ingat password Anda?
                <a href="{{ route('login') }}" style="color:var(--blue2);font-weight:800">Kembali ke Login Warga</a>
            </p>
        </div>

        {{-- FORM 2: LUPA PASSWORD ADMIN (EMAIL) --}}
        <div id="forgotPanelAdmin" style="{{ $tab === 'admin' ? '' : 'display:none' }}">
            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="admin">

                <div class="form-group">
                    <label>Email Admin Terdaftar</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                           placeholder="Contoh: admin@bekasiutara.go.id" required>
                </div>

                <button type="submit" class="btn" style="width:100%;padding:12px;background:var(--blue);color:#fff">
                    Kirim Reset Password Admin
                </button>
            </form>

            <p style="text-align:center;font-size:13.5px;color:var(--muted);margin:18px 0 0">
                Ingat password Anda?
                <a href="{{ route('admin.login') }}" style="color:var(--blue2);font-weight:800">Kembali ke Login Admin</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function switchForgotTab(mode){
    const isAdmin = mode === 'admin';
    document.getElementById('forgotPanelUser').style.display = isAdmin ? 'none' : 'block';
    document.getElementById('forgotPanelAdmin').style.display = isAdmin ? 'block' : 'none';

    const btnU = document.getElementById('forgotTabUser');
    const btnA = document.getElementById('forgotTabAdmin');

    btnU.style.background = isAdmin ? 'transparent' : '#fff';
    btnU.style.color = isAdmin ? 'var(--muted)' : 'var(--blue)';
    btnU.style.boxShadow = isAdmin ? 'none' : '0 2px 8px #123b6616';

    btnA.style.background = isAdmin ? '#fff' : 'transparent';
    btnA.style.color = isAdmin ? 'var(--blue)' : 'var(--muted)';
    btnA.style.boxShadow = isAdmin ? '0 2px 8px #123b6616' : 'none';

    document.getElementById('forgotHeading').textContent = isAdmin ? 'Lupa Password Admin' : 'Lupa Password Warga';
    document.getElementById('forgotSubheading').textContent = isAdmin
        ? 'Masukkan Email Admin resmi untuk menerima tautan reset password.'
        : 'Masukkan NIK (16 digit) Anda untuk menerima tautan reset password ke email terdaftar.';
}
</script>
@endpush