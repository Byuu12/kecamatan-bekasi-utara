@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Pengaturan Akun Admin - Kecamatan Bekasi Utara' : 'Pengaturan Akun Warga - Kecamatan Bekasi Utara')

@section('content')
<section class="section">
    <div class="section-head">
        <div>
            <h2 style="display:flex;align-items:center;gap:8px">
                <x-icon :name="$user->isAdmin() ? 'settings' : 'user'" size="22" />
                {{ $user->isAdmin() ? 'Pengaturan Akun & Keamanan Admin' : 'Pengaturan Akun Warga' }}
            </h2>
            <p>
                {{ $user->isAdmin()
                    ? 'Kelola identitas pengelola, email login admin, kontak tugas, dan keamanan password.'
                    : 'Kelola foto profil, verifikasi NIK, data kontak, kelurahan, dan keamanan akun warga Kecamatan Bekasi Utara.' }}
            </p>
        </div>
        <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('home') }}" class="btn-secondary">← Kembali</a>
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

    <div class="info-grid">
        {{-- Kartu 1: Foto Profil & Identitas --}}
        <div class="card">
            <h3 style="margin:0 0 6px;color:var(--blue);display:flex;align-items:center;gap:8px">
                <x-icon :name="$user->isAdmin() ? 'shield' : 'clipboard'" size="18" />
                {{ $user->isAdmin() ? 'Identitas Pengelola Admin' : 'Foto Profil & Data Warga' }}
            </h3>
            <p style="margin:0 0 18px;font-size:13px;color:var(--muted)">
                {{ $user->isAdmin()
                    ? 'Email di bawah digunakan untuk login ke Panel Admin Kecamatan Bekasi Utara.'
                    : 'Data ini digunakan saat Anda melakukan booking nomor antrean pelayanan.' }}
            </p>

            @if($user->avatar)
                <form id="removeAvatarForm" action="{{ route('profile.avatar.remove') }}" method="POST" style="display:none">
                    @csrf
                    @method('DELETE')
                </form>
            @endif

            <form id="profileUpdateForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Upload Foto Profil --}}
                <div style="display:flex;align-items:center;gap:16px;padding:14px;border:1px solid var(--line);border-radius:14px;background:#f8fbfe;margin-bottom:18px;flex-wrap:wrap">
                    <div id="avatarPreviewBox" style="width:70px;height:70px;border-radius:50%;overflow:hidden;border:2px solid var(--blue2);background:linear-gradient(135deg,var(--blue),var(--blue2));color:#fff;display:grid;place-items:center;font-size:26px;font-weight:800;flex-shrink:0">
                        @if($user->avatar_url)
                            <img id="avatarPreviewImg" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
                        @else
                            <span id="avatarInitial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div style="flex:1;min-width:190px">
                        <strong style="display:block;font-size:13.5px;color:var(--blue);margin-bottom:4px">Foto Profil</strong>
                        <input type="file" name="avatar" id="avatarInput" accept="image/png,image/jpeg,image/webp"
                               onchange="previewAvatar(this)" style="font-size:12.5px;max-width:100%">
                        <small style="display:block;color:var(--muted);font-size:11.5px;margin-top:4px">
                            Format JPG, PNG, atau WEBP (maks. 2 MB).
                        </small>
                        @if($user->avatar)
                            <button type="button" onclick="confirmRemoveAvatar()"
                                    style="margin-top:6px;border:0;background:none;padding:0;color:var(--red);font-size:12px;font-weight:700;cursor:pointer">
                                Hapus Foto Saat Ini
                            </button>
                        @endif
                    </div>
                </div>

                @if($user->isAdmin())
                    <div class="form-group">
                        <label>Hak Akses Akun</label>
                        <div class="form-control" style="background:#f8fbfe;color:var(--blue);font-weight:700;display:flex;justify-content:space-between;align-items:center">
                            <span>Administrator Pelayanan Kecamatan</span>
                            <span class="tag tag-loket">ADMIN</span>
                        </div>
                    </div>
                @else
                    @if(!empty($user->nik))
                        <div class="form-group">
                            <label style="display:flex;align-items:center;gap:6px">
                                <span>NIK (16 Digit)</span>
                                <span class="tag" style="font-size:10px;padding:2px 8px;display:inline-flex;align-items:center;gap:4px">
                                    <x-icon name="lock" size="11" /> Terkunci
                                </span>
                            </label>
                            <input type="text" class="form-control" value="{{ $user->nik }}" readonly disabled
                                   style="background:#f1f5f9;color:var(--blue);font-weight:700;cursor:not-allowed">
                            <span class="form-hint">NIK sudah terdaftar dan tidak dapat diubah demi keamanan data.</span>
                        </div>
                    @else
                        <div class="form-group">
                            <label>NIK (16 Digit)</label>
                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                                <input type="text" name="nik" id="nikInput" class="form-control" value="{{ old('nik') }}"
                                       maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
                                       placeholder="Masukkan 16 digit NIK sesuai KTP"
                                       style="flex:1;min-width:200px"
                                       oninput="onNikTyped()" required>
                                <button type="button" id="verifyNikBtn"
                                        onclick="verifyNikAction('nikInput', 'verifyNikBtn', 'nikLengthHint', 'profileUpdateForm')"
                                        class="btn-secondary" style="padding:10px 15px;white-space:nowrap">
                                    Verifikasi NIK
                                </button>
                            </div>
                            <small id="nikLengthHint" style="display:block;font-size:12px;margin-top:5px;color:var(--muted)">
                                Terisi: 0 / 16 digit · Klik tombol <strong>Verifikasi NIK</strong> sebelum menyimpan.
                            </small>
                            <span class="form-hint">Perhatian: Setelah disimpan, NIK dikunci permanen dan tidak dapat diubah kembali.</span>
                        </div>
                    @endif
                @endif

                <div class="form-group">
                    <label>{{ $user->isAdmin() ? 'Nama Pengelola / Petugas' : 'Nama Lengkap Sesuai KTP' }}</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label>{{ $user->isAdmin() ? 'Email Login Admin' : 'Alamat Email' }}</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label>{{ $user->isAdmin() ? 'Nomor Kontak Petugas / WhatsApp' : 'Nomor HP / WhatsApp Aktif' }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                </div>

                @if(!$user->isAdmin())
                    <div class="form-group">
                        <label>Kelurahan Domisili (Kecamatan Bekasi Utara)</label>
                        <select name="kelurahan" class="form-control">
                            <option value="">-- Pilih Kelurahan --</option>
                            @foreach($kelurahanList as $kel)
                                <option value="{{ $kel }}" {{ old('kelurahan', $user->kelurahan) === $kel ? 'selected' : '' }}>
                                    Kel. {{ $kel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <button type="submit" class="btn">
                    {{ $user->isAdmin() ? 'Simpan Pengaturan Admin' : 'Simpan Pengaturan Warga' }}
                </button>
            </form>
        </div>

        {{-- Kartu 2: Keamanan & Ganti Password --}}
        <div class="card" style="display:flex;flex-direction:column;justify-content:space-between">
            <div>
                <h3 style="margin:0 0 6px;color:var(--blue);display:flex;align-items:center;gap:8px">
                    <x-icon name="lock" size="18" />
                    {{ $user->isAdmin() ? 'Keamanan & Password Admin' : 'Keamanan & Ubah Password' }}
                </h3>
                <p style="margin:0 0 18px;font-size:13px;color:var(--muted)">
                    Gunakan minimal 8 karakter (kombinasi huruf &amp; angka) agar keamanan akun Anda tetap terjaga.
                </p>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <div style="position:relative">
                            <input type="password" name="current_password" id="curPass" class="form-control" placeholder="Masukkan password lama" style="padding-right:44px" required>
                            <button type="button" onclick="toggleProfilePass('curPass', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                                <x-icon name="eye" size="18" />
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <div style="position:relative">
                            <input type="password" name="password" id="newPass" class="form-control" placeholder="Minimal 8 karakter (huruf & angka)" style="padding-right:44px" required>
                            <button type="button" onclick="toggleProfilePass('newPass', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                                <x-icon name="eye" size="18" />
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <div style="position:relative">
                            <input type="password" name="password_confirmation" id="confPass" class="form-control" placeholder="Ulangi password baru" style="padding-right:44px" required>
                            <button type="button" onclick="toggleProfilePass('confPass', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted);display:grid;place-items:center">
                                <x-icon name="eye" size="18" />
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-secondary" style="background:var(--blue);color:#fff;border-color:var(--blue)">
                        Perbarui Password
                    </button>
                </form>
            </div>

            <div class="notice" style="margin-top:20px;font-size:12.5px;display:flex;align-items:center;gap:8px">
                <x-icon name="clock" size="16" />
                <span>Sesi aktif sejak <strong>{{ session('login_at', '-') }}</strong> (otomatis keluar jika tidak aktif {{ config('session.lifetime', 30) }} menit).</span>
            </div>
        </div>
    </div>

    {{-- Pintasan Pengelolaan Khusus Admin --}}
    @if($user->isAdmin())
        <div class="card" style="margin-top:18px">
            <h3 style="margin:0 0 6px;color:var(--blue);display:flex;align-items:center;gap:8px">
                <x-icon name="grid" size="18" /> Pintasan Pengelolaan Layanan Kecamatan
            </h3>
            <p style="margin:0 0 16px;font-size:13px;color:var(--muted)">
                Akses cepat ke menu pengaturan utama Admin Kecamatan Bekasi Utara.
            </p>
            <div class="steps-grid" style="margin:0">
                <a href="{{ route('layanan.index') }}" class="step-card">
                    <span class="step-num"><x-icon name="settings" size="18" /></span>
                    <div>
                        <strong>Kelola Layanan &amp; Kuota</strong>
                        <small>Atur jenis layanan, nomor loket, &amp; kuota harian.</small>
                    </div>
                </a>
                <a href="{{ route('booking.admin') }}" class="step-card">
                    <span class="step-num"><x-icon name="clipboard" size="18" /></span>
                    <div>
                        <strong>Kelola Antrean Warga</strong>
                        <small>Panggil, selesaikan, atau filter antrean harian.</small>
                    </div>
                </a>
                <a href="{{ route('pengumuman.index') }}" class="step-card">
                    <span class="step-num" style="background:var(--amber-bg);color:var(--amber)"><x-icon name="megaphone" size="18" /></span>
                    <div>
                        <strong>Kelola Pengumuman</strong>
                        <small>Atur pengumuman &amp; teks berjalan (topbar).</small>
                    </div>
                </a>
                <a href="{{ route('admins.index') }}" class="step-card">
                    <span class="step-num" style="background:var(--green-bg);color:var(--green)"><x-icon name="user" size="18" /></span>
                    <div>
                        <strong>Kelola Akun Admin</strong>
                        <small>Tambah atau hapus akun petugas pengelola sistem.</small>
                    </div>
                </a>
            </div>
        </div>
    @endif

    {{-- Zona Berbahaya Khusus Warga: Hapus Akun Permanen --}}
    @if(!$user->isAdmin())
        <div class="card" style="margin-top:20px;border:1px solid #f5c6cb;background:#fffafa">
            <h3 style="margin:0 0 6px;color:var(--red);display:flex;align-items:center;gap:8px">
                <x-icon name="alert" size="18" /> Hapus Akun Permanen
            </h3>
            <p style="margin:0 0 16px;font-size:13.5px;color:var(--muted)">
                Menghapus akun akan menghapus data profil dan riwayat antrean Anda secara permanen dan tidak dapat dipulihkan kembali.
            </p>

            <form action="{{ route('profile.destroy') }}" method="POST"
                  data-confirm-title="Hapus Akun Permanen?"
                  data-confirm="Semua data profil dan riwayat booking Anda akan dihapus permanen. Lanjutkan?"
                  data-confirm-btn="Ya, Hapus Akun Saya"
                  style="max-width:420px">
                @csrf
                @method('DELETE')

                @if(empty($user->google_id))
                    <div class="form-group">
                        <label style="color:var(--red)">Konfirmasi Password Akun</label>
                        <input type="password" name="delete_password" class="form-control" placeholder="Masukkan password Anda" required>
                    </div>
                @else
                    <div class="form-group">
                        <label style="color:var(--red)">Ketik <strong>HAPUS</strong> untuk Konfirmasi</label>
                        <input type="text" name="delete_confirm_text" class="form-control" placeholder="Ketik HAPUS" required>
                    </div>
                @endif

                <button type="submit" class="btn-danger" style="padding:10px 16px">
                    <x-icon name="trash" size="15" /> Hapus Akun Saya
                </button>
            </form>
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
function toggleProfilePass(id, btn){
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.style.color = input.type === 'text' ? 'var(--blue2)' : 'var(--muted)';
}

function previewAvatar(input){
    const file = input.files && input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e){
        const box = document.getElementById('avatarPreviewBox');
        box.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:100%;height:100%;object-fit:cover">`;
    };
    reader.readAsDataURL(file);
}

function confirmRemoveAvatar(){
    if (typeof Swal === 'undefined') {
        if (confirm('Hapus foto profil saat ini?')) document.getElementById('removeAvatarForm').submit();
        return;
    }
    Swal.fire({
        title: 'Hapus Foto Profil?',
        text: 'Foto profil Anda akan dihapus dan diganti inisial nama.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#c0392b',
        cancelButtonColor: '#65788a',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((res) => {
        if (res.isConfirmed) document.getElementById('removeAvatarForm').submit();
    });
}

function onNikTyped(){
    const nikEl = document.getElementById('nikInput');
    const lenHint = document.getElementById('nikLengthHint');
    const btn = document.getElementById('verifyNikBtn');
    const form = document.getElementById('profileUpdateForm');
    if (!nikEl) return;

    nikEl.value = nikEl.value.replace(/\D/g, '').slice(0, 16);
    if (form) form.dataset.nikVerified = '0';

    if (btn) {
        btn.textContent = 'Verifikasi NIK';
        btn.style.background = '#eef4f8';
        btn.style.color = 'var(--blue)';
        btn.style.borderColor = 'var(--line)';
    }

    lenHint.textContent = `Terisi: ${nikEl.value.length} / 16 digit · Klik tombol Verifikasi NIK sebelum menyimpan.`;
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
            hint.textContent = 'NIK terverifikasi dan siap disimpan.';
            hint.style.color = 'var(--green)';
        }
    } catch (e) {
        btn.disabled = false;
        btn.textContent = 'Verifikasi NIK';
        Swal.fire({ icon: 'error', title: 'Gagal Memeriksa', text: 'Terjadi gangguan jaringan. Silakan coba lagi.', confirmButtonColor: '#123b66' });
    }
}

const profileForm = document.getElementById('profileUpdateForm');
if (profileForm) {
    profileForm.addEventListener('submit', function(e){
        const nikEl = document.getElementById('nikInput');
        if (!nikEl) return;

        if (profileForm.dataset.nikVerified !== '1') {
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