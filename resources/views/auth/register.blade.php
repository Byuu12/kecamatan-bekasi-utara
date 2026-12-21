@extends('layouts.app')

@section('title', 'Daftar Akun Warga - Kecamatan Bekasi Utara')

@section('content')
<div class="auth-wrap" style="max-width:480px;margin:48px auto">
    <div class="card" style="padding:30px;border-radius:20px;box-shadow:0 12px 32px #123b6612">
        <div style="text-align:center;margin-bottom:22px">
            <div style="width:60px;height:60px;margin:0 auto 12px;border-radius:16px;background:var(--sky);border:1px solid var(--line);display:grid;place-items:center">
                <x-logo size="42" />
            </div>
            <span class="tag">REGISTRASI AKUN WARGA</span>
            <h2 style="margin:10px 0 4px;color:var(--blue);font-size:24px">Buat Akun dengan NIK</h2>
            <p style="margin:0;color:var(--muted);font-size:13.5px">
                Daftarkan NIK Anda untuk melakukan booking nomor antrean layanan.
            </p>
        </div>

        @if($errors->any())
            <div class="alert-error" style="margin:0 0 16px">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="registerForm" action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>NIK (16 Digit)</label>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <input type="text" name="nik" id="regNik" class="form-control" value="{{ old('nik') }}"
                           maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
                           placeholder="Masukkan 16 digit NIK sesuai KTP"
                           style="flex:1;min-width:200px"
                           oninput="onRegNikTyped()" required autofocus>
                    <button type="button" id="verifyRegNikBtn"
                            onclick="verifyNikAction('regNik', 'verifyRegNikBtn', 'regNikLen', 'registerForm')"
                            class="btn-secondary" style="padding:10px 14px;white-space:nowrap">
                        Verifikasi NIK
                    </button>
                </div>
                <small id="regNikLen" style="display:block;font-size:12px;margin-top:5px;color:var(--muted)">
                    Terisi: 0 / 16 digit · Klik tombol Verifikasi NIK sebelum daftar.
                </small>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama lengkap sesuai KTP" required>
            </div>

            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div style="position:relative">
                    <input type="password" name="password" id="regPassword" class="form-control" placeholder="Minimal 8 karakter (kombinasi huruf & angka)" style="padding-right:44px" required>
                    <button type="button" onclick="togglePass('regPassword', this)" title="Tampilkan/Sembunyikan"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                        <x-icon name="eye" size="18" />
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <div style="position:relative">
                    <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="Ulangi password" style="padding-right:44px" required>
                    <button type="button" onclick="togglePass('regPasswordConfirm', this)" title="Tampilkan/Sembunyikan"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                        <x-icon name="eye" size="18" />
                    </button>
                </div>
            </div>

            <button type="submit" class="btn" style="width:100%;padding:12px;margin-top:4px">Daftar Sekarang</button>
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
            <span>Daftar dengan Akun Google</span>
        </a>

        <p style="text-align:center;font-size:13.5px;color:var(--muted);margin:18px 0 0">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:var(--blue2);font-weight:800">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePass(id, btn){
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.style.color = input.type === 'text' ? 'var(--blue2)' : 'var(--muted)';
}

function onRegNikTyped(){
    const nikEl = document.getElementById('regNik');
    const lenHint = document.getElementById('regNikLen');
    const btn = document.getElementById('verifyRegNikBtn');
    const form = document.getElementById('registerForm');
    if (!nikEl) return;

    nikEl.value = nikEl.value.replace(/\D/g, '').slice(0, 16);
    if (form) form.dataset.nikVerified = '0';

    if (btn) {
        btn.textContent = 'Verifikasi NIK';
        btn.style.background = '#eef4f8';
        btn.style.color = 'var(--blue)';
        btn.style.borderColor = 'var(--line)';
    }

    lenHint.textContent = `Terisi: ${nikEl.value.length} / 16 digit · Klik tombol Verifikasi NIK sebelum daftar.`;
    lenHint.style.color = nikEl.value.length === 16 ? 'var(--blue2)' : 'var(--muted)';
}

function parseNikInfo(nik){
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const ddRaw = parseInt(nik.slice(6, 8), 10);
    const mm = parseInt(nik.slice(8, 10), 10);
    const yy = parseInt(nik.slice(10, 12), 10);

    const isFemale = ddRaw > 40;
    const day = isFemale ? ddRaw - 40 : ddRaw;
    const curYY = new Date().getFullYear() % 100;
    const year = yy > curYY ? 1900 + yy : 2000 + yy;

    let dobText = 'Format tanggal pada NIK tidak valid — cek kembali angka ke-7 s.d. 12!';
    let dobValid = false;
    if (day >= 1 && day <= 31 && mm >= 1 && mm <= 12) {
        dobText = `${day} ${months[mm - 1]} ${year} (${isFemale ? 'Perempuan' : 'Laki-laki'})`;
        dobValid = true;
    }

    const prefix6 = nik.slice(0, 6);
    const prefix4 = nik.slice(0, 4);
    let wilayah = `Kode Wilayah ${prefix6}`;
    if (prefix6 === '327503') wilayah = 'Kec. Bekasi Utara, Kota Bekasi';
    else if (prefix4 === '3275') wilayah = 'Kota Bekasi, Jawa Barat';

    return { dobText, dobValid, wilayah, formatted: nik.replace(/(\d{4})(?=\d)/g, '$1 ') };
}

async function verifyNikAction(inputId, btnId, hintId, formId){
    const nikEl = document.getElementById(inputId);
    const btn = document.getElementById(btnId);
    const hint = document.getElementById(hintId);
    const form = document.getElementById(formId);
    const nik = (nikEl.value || '').replace(/\D/g, '');

    if (nik.length !== 16) {
        Swal.fire({ icon: 'warning', title: 'NIK Belum Lengkap', text: 'NIK harus terdiri dari tepat 16 digit angka.', confirmButtonColor: '#123b66' });
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Memeriksa...';

    try {
        const res = await fetch(`/api/cek-nik?nik=${encodeURIComponent(nik)}`);
        const data = await res.json();

        if (!res.ok || !data.ok) {
            btn.disabled = false;
            btn.textContent = 'Verifikasi NIK';
            Swal.fire({ icon: 'error', title: 'NIK Tidak Dapat Digunakan', text: data.message || 'NIK tidak valid.', confirmButtonColor: '#123b66' });
            return;
        }

        const info = parseNikInfo(nik);
        btn.disabled = false;
        btn.textContent = 'Verifikasi NIK';

        const result = await Swal.fire({
            title: 'Verifikasi Data NIK',
            html: `
                <div style="text-align:left;background:#f4f8fc;border:1px solid #dce7f0;border-radius:12px;padding:14px;font-size:13.5px;line-height:1.7">
                    <div><span style="color:#65788a">Nomor NIK:</span><br><strong style="font-size:18px;letter-spacing:1.2px;color:#123b66">${info.formatted}</strong></div>
                    <div style="margin-top:6px"><span style="color:#65788a">Perkiraan Wilayah:</span> <strong>${info.wilayah}</strong></div>
                    <div><span style="color:#65788a">Tgl Lahir / Gender:</span> <strong style="color:${info.dobValid ? '#1e7e34' : '#c0392b'}">${info.dobText}</strong></div>
                </div>
                <p style="font-size:12.5px;color:#65788a;margin:12px 0 0">Pastikan seluruh angka sudah benar sesuai KTP Anda.</p>
            `,
            icon: info.dobValid ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonColor: '#123b66',
            cancelButtonColor: '#65788a',
            confirmButtonText: 'Ya, NIK Sudah Benar',
            cancelButtonText: 'Perbaiki Angka',
            reverseButtons: true
        });

        if (result.isConfirmed) {
            if (form) form.dataset.nikVerified = '1';
            btn.textContent = 'Terverifikasi';
            btn.style.background = 'var(--green-bg)';
            btn.style.color = 'var(--green)';
            btn.style.borderColor = '#b7e4c7';
            hint.textContent = 'NIK terverifikasi dan siap didaftarkan.';
            hint.style.color = 'var(--green)';
        }
    } catch (e) {
        btn.disabled = false;
        btn.textContent = 'Verifikasi NIK';
        Swal.fire({ icon: 'error', title: 'Gagal Memeriksa', text: 'Terjadi gangguan jaringan. Silakan coba lagi.', confirmButtonColor: '#123b66' });
    }
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e){
        if (registerForm.dataset.nikVerified !== '1') {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Verifikasi NIK Dulu',
                text: 'Silakan klik tombol "Verifikasi NIK" di sebelah kolom NIK untuk memastikan tidak ada salah ketik.',
                confirmButtonColor: '#123b66'
            });
        }
    });
}
</script>
@endpush