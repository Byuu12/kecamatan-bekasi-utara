@extends('layouts.app')

@section('title', 'Masuk - Kecamatan Bekasi Utara')

@section('content')
@php
    $tab = $activeTab ?? (old('email') || $errors->has('email') ? 'admin' : 'user');
@endphp

<div class="auth-wrap" style="max-width:470px;margin:44px auto">
    <div class="card" style="padding:30px;border-radius:20px;box-shadow:0 12px 32px #123b6612">
        <div style="text-align:center;margin-bottom:20px">
            <div style="width:60px;height:60px;margin:0 auto 12px;border-radius:16px;background:var(--sky);border:1px solid var(--line);display:grid;place-items:center">
                <x-logo size="42" />
            </div>
            <span class="tag">AKSES PORTAL KECAMATAN</span>
            <h2 style="margin:10px 0 4px;color:var(--blue);font-size:24px" id="loginHeading">
                {{ $tab === 'admin' ? 'Masuk Panel Admin' : 'Masuk Akun Warga' }}
            </h2>
            <p style="margin:0;color:var(--muted);font-size:13.5px" id="loginSubheading">
                {{ $tab === 'admin' ? 'Khusus pengelola kecamatan menggunakan Email resmi.' : 'Masuk menggunakan NIK (16 digit) atau akun Google Anda.' }}
            </p>
        </div>

        {{-- Pemisah Tab Warga vs Admin --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;background:#f4f8fc;border:1px solid #e4eef7;padding:4px;border-radius:12px;margin-bottom:20px">
            <button type="button" id="tabBtnUser" onclick="switchLoginTab('user')"
                    style="border:0;padding:9px 12px;border-radius:9px;font-size:13px;font-weight:800;cursor:pointer;transition:.18s;{{ $tab === 'user' ? 'background:#fff;color:var(--blue);box-shadow:0 2px 8px #123b6616' : 'background:transparent;color:var(--muted)' }}">
                Login Warga (NIK)
            </button>
            <button type="button" id="tabBtnAdmin" onclick="switchLoginTab('admin')"
                    style="border:0;padding:9px 12px;border-radius:9px;font-size:13px;font-weight:800;cursor:pointer;transition:.18s;{{ $tab === 'admin' ? 'background:#fff;color:var(--blue);box-shadow:0 2px 8px #123b6616' : 'background:transparent;color:var(--muted)' }}">
                Login Admin (Email)
            </button>
        </div>

        @if($errors->any())
            <div class="alert-error" style="margin:0 0 16px">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- FORM 1: LOGIN WARGA (PAKAI NIK) --}}
        <div id="panelUserLogin" style="{{ $tab === 'user' ? '' : 'display:none' }}">
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>NIK (16 Digit)</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik') }}"
                           maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
                           placeholder="Contoh: 3275031205950001" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div style="position:relative">
                        <input type="password" name="password" id="userLoginPass" class="form-control" placeholder="Masukkan password Anda" style="padding-right:44px" required>
                        <button type="button" onclick="togglePass('userLoginPass', this)" title="Tampilkan/Sembunyikan"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                            <x-icon name="eye" size="18" />
                        </button>
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;font-size:13px">
                    <label style="display:flex;align-items:center;gap:7px;color:var(--muted);cursor:pointer;margin:0">
                        <input type="checkbox" name="remember"> Ingat sesi saya
                    </label>
                    <a href="{{ route('password.request', ['role' => 'user']) }}" style="color:var(--blue2);font-weight:700">Lupa password?</a>
                </div>

                <button type="submit" class="btn" style="width:100%;padding:12px">Masuk sebagai Warga</button>
            </form>

            <div style="display:flex;align-items:center;gap:12px;margin:18px 0">
                <span style="flex:1;height:1px;background:var(--line)"></span>
                <span style="font-size:12px;color:var(--muted);font-weight:700">ATAU</span>
                <span style="flex:1;height:1px;background:var(--line)"></span>
            </div>

            <a href="{{ route('auth.google') }}"
               style="display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:11px 16px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--ink);font-weight:700;font-size:14px;box-shadow:0 2px 6px #123b660a">
                <svg width="18" height="18" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6.1 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.7-.4-3.9z"/>
                    <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                    <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                    <path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.3-2.3 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.7-.4-3.9z"/>
                </svg>
                <span>Masuk dengan Akun Google</span>
            </a>

            <p style="text-align:center;font-size:13.5px;color:var(--muted);margin:18px 0 14px">
                Belum punya akun warga?
                <a href="{{ route('register') }}" style="color:var(--blue2);font-weight:800">Daftar di sini</a>
            </p>

            <div class="notice" style="font-size:12.5px;line-height:1.6">
                <strong>Akun Warga uji coba (Seeder):</strong><br>
                NIK: <code>3275031205950001</code> · Password: <code>user123</code>
            </div>
        </div>

        {{-- FORM 2: LOGIN ADMIN (PAKAI EMAIL, TANPA NIK) --}}
        <div id="panelAdminLogin" style="{{ $tab === 'admin' ? '' : 'display:none' }}">
            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email Admin</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                           placeholder="admin@bekasiutara.go.id" required>
                </div>

                <div class="form-group">
                    <label>Password Admin</label>
                    <div style="position:relative">
                        <input type="password" name="password" id="adminLoginPass" class="form-control" placeholder="Masukkan password admin" style="padding-right:44px" required>
                        <button type="button" onclick="togglePass('adminLoginPass', this)" title="Tampilkan/Sembunyikan"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                            <x-icon name="eye" size="18" />
                        </button>
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;font-size:13px">
                    <label style="display:flex;align-items:center;gap:7px;color:var(--muted);cursor:pointer;margin:0">
                        <input type="checkbox" name="remember"> Ingat sesi saya
                    </label>
                    <a href="{{ route('password.request', ['role' => 'admin']) }}" style="color:var(--blue2);font-weight:700">Lupa password?</a>
                </div>

                <button type="submit" class="btn" style="width:100%;padding:12px;background:var(--blue);color:#fff">
                    Masuk ke Panel Admin
                </button>
            </form>

            <div class="notice" style="font-size:12.5px;line-height:1.6;margin-top:16px">
                <strong>Akun Admin uji coba (Seeder):</strong><br>
                Email: <code>admin@bekasiutara.go.id</code> · Password: <code>admin123</code>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function switchLoginTab(mode){
    const isAdmin = mode === 'admin';
    document.getElementById('panelUserLogin').style.display = isAdmin ? 'none' : 'block';
    document.getElementById('panelAdminLogin').style.display = isAdmin ? 'block' : 'none';

    const btnU = document.getElementById('tabBtnUser');
    const btnA = document.getElementById('tabBtnAdmin');

    btnU.style.background = isAdmin ? 'transparent' : '#fff';
    btnU.style.color = isAdmin ? 'var(--muted)' : 'var(--blue)';
    btnU.style.boxShadow = isAdmin ? 'none' : '0 2px 8px #123b6616';

    btnA.style.background = isAdmin ? '#fff' : 'transparent';
    btnA.style.color = isAdmin ? 'var(--blue)' : 'var(--muted)';
    btnA.style.boxShadow = isAdmin ? '0 2px 8px #123b6616' : 'none';

    document.getElementById('loginHeading').textContent = isAdmin ? 'Masuk Panel Admin' : 'Masuk Akun Warga';
    document.getElementById('loginSubheading').textContent = isAdmin
        ? 'Khusus pengelola kecamatan menggunakan Email resmi.'
        : 'Masuk menggunakan NIK (16 digit) atau akun Google Anda.';
}

function togglePass(id, btn){
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.style.color = input.type === 'text' ? 'var(--blue2)' : 'var(--muted)';
}
</script>
@endpush