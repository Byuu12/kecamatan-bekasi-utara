@extends('layouts.app')

@section('title', 'Kecamatan Bekasi Utara - Portal Informasi & Layanan')

@section('content')
@php
    $isLoggedIn = auth()->check();
    $isAdminView = $isLoggedIn && auth()->user()->isAdmin();
    $isUserView = $isLoggedIn && !auth()->user()->isAdmin();
@endphp

<style>
.cal-box{background:#fff;border:1px solid var(--line);border-radius:12px;padding:12px;margin-top:6px}
.cal-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.cal-nav{border:1px solid var(--line);background:#f4f8fc;color:var(--blue);border-radius:8px;width:30px;height:30px;cursor:pointer;font-weight:800}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:5px;text-align:center}
.cal-dow{font-size:11px;font-weight:800;color:var(--muted);padding:4px 0}
.cal-dow.weekend{color:var(--red)}
.cal-day{border:1px solid #e2ecf5;background:#f4f8fc;color:var(--blue);border-radius:9px;padding:6px 2px;font-size:12.5px;font-weight:800;cursor:pointer;transition:.15s;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;line-height:1.15}
.cal-day:hover{background:var(--sky);color:var(--blue2);border-color:#9fc5e8}
.cal-quota{font-size:9.5px;font-weight:700;color:var(--green)}
.cal-day.cal-selected{background:var(--blue);color:#fff;border-color:var(--blue)}
.cal-day.cal-selected .cal-quota{color:var(--gold)}
.cal-day.cal-disabled{border-color:transparent;background:transparent;color:#cbd5e1;cursor:not-allowed;pointer-events:none;text-decoration:line-through}
.cal-day.cal-full{background:var(--red-bg);border-color:#f5c6cb;color:var(--red);cursor:not-allowed;pointer-events:none}
.cal-day.cal-full .cal-quota{color:var(--red)}
</style>

{{-- 1. HERO PROTOTYPE (Seragam untuk Tamu, User, dan Admin - Tanpa Emoji) --}}
<section class="hero" id="beranda">
    <div class="hero-copy">
        <div class="eyebrow">
            @if($isAdminView)
                Portal informasi kecamatan · Mode Admin
            @elseif($isUserView)
                Portal informasi kecamatan · Halo, {{ auth()->user()->name }}
            @else
                Portal informasi kecamatan
            @endif
        </div>
        <h1>Informasi layanan, lebih mudah dijangkau.</h1>
        <p>Temukan informasi layanan, persyaratan, nomor loket, kuota tersedia, dan langkah yang perlu diketahui sebelum mengurus keperluan Anda.</p>

        <div class="searchbox">
            <div class="searchbox-input-wrap" style="color:var(--muted)">
                <x-icon name="search" size="16" />
                <input id="searchInput"
                       placeholder="Cari layanan, misalnya surat pengantar..."
                       oninput="renderServices()"
                       onkeydown="if(event.key==='Enter'){event.preventDefault();document.getElementById('layanan').scrollIntoView({behavior:'smooth'});}">
            </div>
            <button class="btn" onclick="document.getElementById('layanan').scrollIntoView({behavior:'smooth'})">Cari layanan ↗</button>
        </div>
    </div>

    <div class="hero-art" aria-hidden="true">
        <svg viewBox="0 0 120 120" width="132" height="132" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="60" cy="60" r="52" fill="#ffffff" fill-opacity="0.08" stroke="#f3bd52" stroke-opacity="0.45" stroke-width="1.5"/>
            <path d="M24 90H96" stroke="#f3bd52" stroke-width="3.5" stroke-linecap="round"/>
            <path d="M30 82H90" stroke="#cce7ff" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M28 46L60 28L92 46H28Z" fill="#f3bd52" fill-opacity="0.92"/>
            <path d="M36 46V82M52 46V82M68 46V82M84 46V82" stroke="#eaf4fc" stroke-width="4" stroke-linecap="round"/>
            <circle cx="60" cy="38" r="3.5" fill="#123b66"/>
        </svg>
    </div>
</section>

{{-- 2. STRIP 3 LANGKAH MUDAH --}}
<section class="steps-grid">
    <div class="step-card">
        <span class="step-num">1</span>
        <div>
            <strong>Pilih Layanan &amp; Cek Kuota</strong>
            <small>Lihat persyaratan, alur, dan loket tujuan.</small>
        </div>
    </div>
    <div class="step-card">
        <span class="step-num">2</span>
        <div>
            <strong>Booking Nomor Antrean</strong>
            <small>Pilih tanggal kunjungan (Senin–Jumat) dan dapatkan nomor.</small>
        </div>
    </div>
    <div class="step-card">
        <span class="step-num" style="background:var(--amber-bg);color:var(--amber)">3</span>
        <div>
            <strong>Datang ke Loket Sesuai Jadwal</strong>
            <small>Bawa dokumen asli saat nomor Anda dipanggil.</small>
        </div>
    </div>
</section>

{{-- 3. STRIP ANTREAN AKTIF (KHUSUS USER LOGIN) --}}
@if($isUserView)
    <section class="active-ticket-strip">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div>
                <strong style="color:var(--blue);font-size:16px;display:inline-flex;align-items:center;gap:8px">
                    <x-icon name="ticket" size="18" /> Antrean Aktif Anda
                </strong>
                <p style="margin:2px 0 0;font-size:13px;color:var(--muted)">Pantau nomor antrean dan loket tujuan Anda secara cepat.</p>
            </div>
            <a href="{{ route('booking.my') }}" class="btn-secondary" style="padding:8px 14px;font-size:12.5px">Lihat Semua Riwayat →</a>
        </div>

        @if($myActiveBookings->count() > 0)
            <div class="ticket-mini-grid">
                @foreach($myActiveBookings as $ab)
                    <div class="ticket-mini">
                        <div>
                            <span class="tag">{{ $ab->service->counter_number }}</span>
                            <strong style="display:block;margin-top:6px;color:var(--blue);font-size:14px">{{ $ab->service->name }}</strong>
                            <small style="color:var(--muted);font-size:12px;display:inline-flex;align-items:center;gap:5px;margin-top:2px">
                                <x-icon name="calendar" size="12" /> {{ $ab->booking_date->format('d M Y') }} · <strong>{{ strtoupper($ab->status) }}</strong>
                            </small>
                        </div>
                        <div style="text-align:right;flex-shrink:0;padding-left:12px;border-left:1px solid var(--line)">
                            <small style="display:block;font-size:10px;color:var(--muted);font-weight:700">NO. ANTREAN</small>
                            <strong style="font-size:22px;color:var(--blue2)">{{ $ab->queue_number }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="margin-top:12px;background:#fff;border:1px dashed #9fc5e8;border-radius:12px;padding:13px;font-size:13.5px;color:var(--muted)">
                Anda belum memiliki antrean aktif saat ini. Pilih salah satu layanan di bawah lalu klik <strong>Detail &amp; Booking →</strong>.
            </div>
        @endif
    </section>
@endif

{{-- Pengingat Lengkapi Profil Warga --}}
@if($isUserView && (empty(auth()->user()->nik) || empty(auth()->user()->phone) || empty(auth()->user()->kelurahan)))
    <div class="notice" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin:18px 0">
        <span style="display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap">
            <x-icon name="user" size="16" />
            <span><strong>Profil belum lengkap:</strong> Lengkapi <strong>NIK (16 digit)</strong>, <strong>Nomor WhatsApp</strong>, dan <strong>Kelurahan</strong> Anda di halaman profil.</span>
        </span>
        <a href="{{ route('profile.edit') }}" class="btn" style="padding:7px 14px;font-size:12.5px">Lengkapi Profil →</a>
    </div>
@endif

{{-- Pengumuman Terbaru Kecamatan --}}
@if(isset($announcements) && $announcements->count() > 0)
    <section class="section" style="margin:26px 0">
        <div class="section-head" style="margin-bottom:12px">
            <div>
                <h2 style="font-size:21px;display:flex;align-items:center;gap:8px">
                    <x-icon name="megaphone" size="20" /> Pengumuman Kecamatan
                </h2>
                <p>Informasi dan jadwal terkini yang dikelola oleh Admin Kecamatan Bekasi Utara.</p>
            </div>
            @if($isAdminView)
                <a href="{{ route('pengumuman.index') }}" class="btn-secondary" style="padding:7px 13px;font-size:12.5px">
                    <x-icon name="settings" size="14" /> Kelola Pengumuman
                </a>
            @endif
        </div>

        <div class="info-grid">
            @foreach($announcements as $ann)
                @php
                    $annBg = $ann->type === 'penting' ? 'var(--red-bg)' : ($ann->type === 'jadwal' ? 'var(--amber-bg)' : 'var(--sky)');
                    $annCol = $ann->type === 'penting' ? 'var(--red)' : ($ann->type === 'jadwal' ? 'var(--amber)' : 'var(--blue2)');
                @endphp
                <div class="info-card" style="padding:18px">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px">
                        <span class="tag" style="background:{{ $annBg }};color:{{ $annCol }}">{{ strtoupper($ann->type) }}</span>
                        <small style="color:var(--muted);font-size:12px">{{ $ann->created_at->format('d M Y') }}</small>
                    </div>
                    <strong style="display:block;color:var(--blue);font-size:15.5px;margin-bottom:4px">{{ $ann->title }}</strong>
                    <p style="margin:0;font-size:13.5px;color:#4e6377">{{ $ann->content }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- 4. KATEGORI LAYANAN --}}
<section class="section">
    <div class="section-head">
        <div>
            <h2>Akses berdasarkan kategori</h2>
            <p>Pilih kategori untuk menemukan informasi layanan yang relevan.</p>
        </div>
    </div>
    <div class="categories">
        <button class="cat active" data-cat="Semua" onclick="setCategory('Semua',this)">
            <span class="cat-icon" style="color:var(--blue)"><x-icon name="grid" size="20" /></span>
            <strong>Semua layanan</strong>
            <small>Lihat seluruh daftar</small>
        </button>
        <button class="cat" data-cat="Administrasi Kependudukan" onclick="setCategory('Administrasi Kependudukan',this)">
            <span class="cat-icon" style="color:var(--blue)"><x-icon name="id-card" size="20" /></span>
            <strong>Kependudukan</strong>
            <small>Informasi administrasi</small>
        </button>
        <button class="cat" data-cat="Surat Pengantar" onclick="setCategory('Surat Pengantar',this)">
            <span class="cat-icon" style="color:var(--blue)"><x-icon name="file-text" size="20" /></span>
            <strong>Surat pengantar</strong>
            <small>Persyaratan surat</small>
        </button>
        <button class="cat" data-cat="Pengaduan" onclick="setCategory('Pengaduan',this)">
            <span class="cat-icon" style="color:var(--blue)"><x-icon name="message" size="20" /></span>
            <strong>Pengaduan</strong>
            <small>Saran dan aspirasi</small>
        </button>
    </div>
</section>

{{-- 5. INFORMASI LAYANAN --}}
<section class="section" id="layanan">
    <div class="section-head">
        <div>
            <h2>Informasi layanan</h2>
            <p>Pilih layanan untuk melihat nomor loket, kuota harian per bulan, persyaratan, dan booking nomor antrean.</p>
        </div>
        <div style="display:flex;gap:10px;align-items:center">
            <span id="resultCount" class="tag">{{ count($services) }} layanan</span>
            @if($isAdminView)
                <a href="{{ route('layanan.index') }}" class="btn-secondary" style="padding:8px 14px;font-size:12.5px">
                    <x-icon name="settings" size="14" /> Kelola Layanan
                </a>
            @endif
        </div>
    </div>

    <div class="service-list" id="serviceList"></div>
    <div class="empty" id="emptyState">Layanan tidak ditemukan. Coba kata kunci lain atau pilih kategori berbeda.</div>
</section>

{{-- 6. INFORMASI UNTUK MASYARAKAT (Dinamis dari Database) --}}
<section class="section" id="informasi">
    <div class="section-head">
        <div>
            <h2>Informasi untuk masyarakat</h2>
            <p>Panduan penting bagi warga sebelum mengunjungi Kantor Kecamatan Bekasi Utara.</p>
        </div>
        @if($isAdminView)
            <a href="{{ route('info-masyarakat.index') }}" class="btn-secondary" style="padding:8px 14px;font-size:12.5px">
                <x-icon name="edit" size="14" /> Kelola Info Masyarakat
            </a>
        @endif
    </div>

    <div class="info-grid">
        @foreach($publicInfos as $info)
            @php
                $badgeStyle = match($info->theme) {
                    'amber' => 'background:var(--amber-bg);color:var(--amber)',
                    'green' => 'background:var(--green-bg);color:var(--green)',
                    default => 'background:var(--sky);color:var(--blue)',
                };
            @endphp
            <div class="info-card">
                <div class="info-head">
                    <span class="info-badge" style="{{ $badgeStyle }}">
                        <x-icon :name="$info->icon" size="20" />
                    </span>
                    <h3>{{ $info->title }}</h3>
                </div>
                @foreach($info->points ?? [] as $pt)
                    <p>• {{ $pt }}</p>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

{{-- 7. KONTAK & LOKASI LIVE --}}
<section class="section" id="kontak">
    <div class="section-head">
        <div>
            <h2>Kontak dan lokasi</h2>
            <p>Lokasi langsung Kantor Kecamatan Bekasi Utara beserta panduan rute dari posisi Anda saat ini.</p>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-card" style="display:flex;flex-direction:column;justify-content:space-between">
            <div>
                <h3 style="margin:0 0 14px;color:var(--blue);display:flex;align-items:center;gap:8px">
                    <x-icon name="building" size="20" /> Kantor Kecamatan Bekasi Utara
                </h3>
                <div class="contact-item">
                    <span class="contact-icon" style="color:var(--blue)"><x-icon name="map-pin" size="16" /></span>
                    <div>
                        <strong>Alamat Resmi</strong>
                        Jl. K. H. Muchtar Tabrani No. 27, Perwira, Kec. Bekasi Utara, Kota Bekasi, Jawa Barat 17122
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon" style="color:var(--blue)"><x-icon name="phone" size="16" /></span>
                    <div>
                        <strong>Telepon &amp; Layanan Informasi</strong>
                        (021) 889-xxxx · WhatsApp Pengaduan: 0812-xxxx-xxxx
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon" style="color:var(--blue)"><x-icon name="mail" size="16" /></span>
                    <div>
                        <strong>Email Resmi</strong>
                        pelayanan@bekasiutara.bekasikota.go.id
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon" style="color:var(--blue)"><x-icon name="clock" size="16" /></span>
                    <div>
                        <strong>Jam Layanan Loket</strong>
                        Senin–Jumat · 08.00–16.00 WIB
                    </div>
                </div>
            </div>

            <div style="margin-top:18px;padding-top:16px;border-top:1px solid #eef4f9">
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <button type="button" class="btn" onclick="openLiveRoute()">
                        <x-icon name="map-pin" size="15" /> Rute dari Lokasi Saya (Live)
                    </button>
                    <a href="https://www.google.com/maps/search/?api=1&query=Kantor+Kecamatan+Bekasi+Utara+Kota+Bekasi" target="_blank" rel="noopener" class="btn-secondary">
                        Buka Google Maps ↗
                    </a>
                </div>
                <small id="liveLocStatus" style="display:block;color:var(--muted);margin-top:8px;font-size:12px"></small>
            </div>
        </div>

        <div class="info-card" style="padding:14px;display:flex;flex-direction:column">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;padding:0 4px">
                <strong style="color:var(--blue);font-size:14px;display:inline-flex;align-items:center;gap:7px">
                    <x-icon name="map" size="16" /> Peta Lokasi Langsung (Google Maps)
                </strong>
                <span class="tag" style="background:var(--green-bg);color:var(--green);display:inline-flex;align-items:center;gap:5px">
                    <span style="width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block"></span> LIVE MAP
                </span>
            </div>
            <iframe
                class="map-frame"
                style="flex:1"
                title="Peta Lokasi Kantor Kecamatan Bekasi Utara"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q=Kantor+Kecamatan+Bekasi+Utara,+Kota+Bekasi&t=&z=15&ie=UTF8&iwloc=&output=embed">
            </iframe>
        </div>
    </div>
</section>

{{-- 8. MODAL DETAIL & BOOKING --}}
<div class="modal-bg" id="modalBg" onclick="if(event.target===this)closeModal()">
    <div class="modal">
        <div class="modal-top">
            <span class="tag">{{ $isAdminView ? 'DETAIL INFORMASI LAYANAN' : 'DETAIL & BOOKING LAYANAN' }}</span>
            <button class="close" onclick="closeModal()" aria-label="Tutup">×</button>
        </div>

        <div id="modalContent"></div>

        @if($isAdminView)
            {{-- Akun Admin tidak bisa booking tiket --}}
            <div class="booking-box" style="background:#fff8e9;border-color:#f4dfaa">
                <h3 style="margin:0 0 6px;color:var(--amber);font-size:15px;display:flex;align-items:center;gap:8px">
                    <x-icon name="shield" size="17" /> Mode Admin Pelayanan
                </h3>
                <p style="margin:0 0 12px;font-size:13px;color:#684b13">
                    Akun Admin tidak melakukan booking tiket antrean. Gunakan tombol di bawah untuk mengatur kuota layanan atau memproses antrean warga.
                </p>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a href="{{ route('layanan.index') }}" class="btn" style="padding:9px 14px;font-size:13px">Kelola Layanan &amp; Kuota</a>
                    <a href="{{ route('booking.admin') }}" class="btn-secondary" style="padding:9px 14px;font-size:13px">Kelola Antrean</a>
                </div>
            </div>
        @elseif($isUserView)
            @if(empty(auth()->user()->nik))
                {{-- Warga belum melengkapi NIK --}}
                <div class="booking-box" style="background:#fff8e9;border-color:#f4dfaa">
                    <h3 style="margin:0 0 8px;color:var(--amber);font-size:15.5px;display:flex;align-items:center;gap:8px">
                        <x-icon name="alert" size="18" /> Lengkapi NIK Terlebih Dahulu
                    </h3>
                    <p style="margin:0 0 14px;font-size:13.5px;color:#684b13">
                        Anda belum mengisi <strong>NIK (16 digit)</strong>. Silakan lengkapi NIK Anda terlebih dahulu di halaman Profil agar dapat membooking nomor antrean.
                    </p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap">
                        <a href="{{ route('profile.edit') }}" class="btn">Lengkapi NIK Sekarang →</a>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Tutup</button>
                    </div>
                </div>
            @else
                {{-- Form Booking Warga yang Sudah Memiliki NIK --}}
                <div class="booking-box">
                    <h3 style="margin:0 0 10px;color:var(--blue);font-size:16px;display:flex;align-items:center;gap:8px">
                        <x-icon name="ticket" size="18" /> Booking Nomor Antrean
                    </h3>

                    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="service_id" id="bookingServiceId">
                        <input type="hidden" name="booking_date" id="bookingDate" value="{{ $activeDate }}" required>

                        <div class="form-group" style="margin-bottom:12px">
                            <label>Pilih Tanggal Kunjungan (Kuota Bulanan · Senin–Jumat)</label>
                            <div style="font-size:13px;font-weight:700;color:var(--blue2);margin-bottom:6px" id="selectedDateLabel"></div>
                            <div class="cal-box">
                                <div class="cal-head">
                                    <button type="button" class="cal-nav" onclick="changeCalMonth(-1)">‹</button>
                                    <strong id="calMonthTitle" style="font-size:13.5px;color:var(--blue)"></strong>
                                    <button type="button" class="cal-nav" onclick="changeCalMonth(1)">›</button>
                                </div>
                                <div class="cal-grid" id="calGrid"></div>
                            </div>
                            <span class="form-hint">Angka di bawah tanggal menunjukkan sisa kuota tersedia. Sabtu &amp; Minggu tutup.</span>
                        </div>

                        <div class="form-group" style="margin-bottom:12px">
                            <label>Keperluan / Catatan (Opsional)</label>
                            <input type="text" name="notes" class="form-control" placeholder="Contoh: Pengurusan berkas KK baru">
                        </div>

                        <div id="quotaAlert" style="font-size:13px;font-weight:700;margin-bottom:12px"></div>

                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            <button type="submit" class="btn" id="submitBookingBtn">Booking Nomor Antrean</button>
                            <button type="button" class="btn-secondary" onclick="closeModal()">Tutup</button>
                        </div>
                    </form>
                </div>
            @endif
        @else
            {{-- Tamu (Belum Login) --}}
            <div class="booking-box">
                <h3 style="margin:0 0 8px;color:var(--blue);font-size:16px;display:flex;align-items:center;gap:8px">
                    <x-icon name="ticket" size="18" /> Booking Nomor Antrean
                </h3>
                <p style="margin:0 0 12px;font-size:13.5px;color:var(--muted)">
                    Untuk memilih layanan ini dan mendapatkan nomor antrean, Anda harus <strong>booking nomor dahulu</strong> dengan masuk menggunakan NIK Anda.
                </p>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a href="{{ route('login') }}" class="btn">Masuk untuk Booking Nomor</a>
                    <a href="{{ route('register') }}" class="btn-secondary">Daftar Akun</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const services = @json($services);
const todayDate = @json($today);
const defaultBookingDate = @json($activeDate);
const isAdminView = @json($isAdminView);
let selectedCat = "Semua";
let activeServiceId = null;
let calYear = new Date(defaultBookingDate + 'T00:00:00').getFullYear();
let calMonth = new Date(defaultBookingDate + 'T00:00:00').getMonth();
let monthlyQuotaMap = {};
let currentDailyQuota = 0;

const namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const namaHari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];

function esc(s){
    return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function getServiceSvg(cat, size = 18){
    const c = String(cat || '').toLowerCase();
    let path = '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>';
    if (c.includes('kependudukan')) {
        path = '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M6 15a2 2 0 0 1 4 0"/><path d="M14 10h4"/><path d="M14 14h4"/>';
    } else if (c.includes('pengaduan')) {
        path = '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>';
    } else if (c.includes('umum')) {
        path = '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>';
    }
    return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px;flex-shrink:0">${path}</svg>`;
}

function formatTanggalIndo(dateStr){
    const d = new Date(dateStr + 'T00:00:00');
    return `${namaHari[d.getDay()]}, ${d.getDate()} ${namaBulan[d.getMonth()]} ${d.getFullYear()}`;
}

function isWeekendDate(dateStr){
    if (!dateStr) return false;
    const d = new Date(dateStr + 'T00:00:00');
    const day = d.getDay();
    return day === 0 || day === 6;
}

async function loadMonthlyQuota(){
    if (!activeServiceId) return;
    const mm = String(calMonth + 1).padStart(2, '0');
    const monthStr = `${calYear}-${mm}`;
    try {
        const res = await fetch(`/api/layanan/${activeServiceId}/kuota-bulan?month=${encodeURIComponent(monthStr)}`);
        const data = await res.json();
        monthlyQuotaMap = data.quotas || {};
        currentDailyQuota = data.daily_quota || 0;
        renderCalendar();
    } catch (e) {
        console.error(e);
    }
}

function renderCalendar(){
    const grid = document.getElementById('calGrid');
    const title = document.getElementById('calMonthTitle');
    const hiddenDate = document.getElementById('bookingDate');
    if (!grid || !title || !hiddenDate) return;

    title.textContent = `${namaBulan[calMonth]} ${calYear}`;
    const selected = hiddenDate.value;

    const dows = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
    let html = dows.map((d, idx) => `<div class="cal-dow ${idx >= 5 ? 'weekend' : ''}">${d}</div>`).join('');

    const firstDay = new Date(calYear, calMonth, 1);
    const startOffset = (firstDay.getDay() + 6) % 7;
    const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();

    for (let i = 0; i < startOffset; i++) {
        html += '<div></div>';
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const mm = String(calMonth + 1).padStart(2, '0');
        const dd = String(day).padStart(2, '0');
        const dateStr = `${calYear}-${mm}-${dd}`;
        const dObj = new Date(calYear, calMonth, day);
        const dayOfWeek = dObj.getDay();
        const isPastOrWeekend = dateStr < todayDate || dayOfWeek === 0 || dayOfWeek === 6;

        if (isPastOrWeekend) {
            html += `<button type="button" disabled class="cal-day cal-disabled"><span>${day}</span></button>`;
        } else {
            const rem = monthlyQuotaMap[dateStr];
            if (rem === 0) {
                html += `<button type="button" disabled class="cal-day cal-full"><span>${day}</span><small class="cal-quota">Penuh</small></button>`;
            } else {
                const isSel = dateStr === selected ? 'cal-selected' : '';
                const quotaLabel = rem !== undefined ? `${rem}/${currentDailyQuota}` : '...';
                html += `<button type="button" class="cal-day ${isSel}" onclick="selectBookingDate('${dateStr}')"><span>${day}</span><small class="cal-quota">${quotaLabel}</small></button>`;
            }
        }
    }

    grid.innerHTML = html;
}

function changeCalMonth(delta){
    calMonth += delta;
    if (calMonth < 0) { calMonth = 11; calYear--; }
    if (calMonth > 11) { calMonth = 0; calYear++; }
    renderCalendar();
    loadMonthlyQuota();
}

function selectBookingDate(dateStr){
    const hiddenDate = document.getElementById('bookingDate');
    const label = document.getElementById('selectedDateLabel');
    if (hiddenDate) hiddenDate.value = dateStr;
    if (label) label.textContent = 'Tanggal dipilih: ' + formatTanggalIndo(dateStr);
    renderCalendar();
    refreshQuota();
}

function renderServices(){
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const filtered = services.filter(s =>
        (selectedCat === "Semua" || s.category === selectedCat) &&
        (s.name + " " + s.category + " " + s.description + " " + s.counter_number).toLowerCase().includes(q)
    );

    const actionText = isAdminView ? 'Lihat detail →' : 'Detail & Booking →';

    document.getElementById('serviceList').innerHTML = filtered.map(s => {
        const quotaBadge = s.remaining_quota > 0
            ? `<span class="quota-pill quota-ok">Sisa kuota: ${s.remaining_quota}/${s.daily_quota}</span>`
            : `<span class="quota-pill quota-full">Kuota penuh</span>`;

        const reqs = Array.isArray(s.requirements) ? s.requirements : [];
        const steps = Array.isArray(s.steps) ? s.steps : [];

        const reqPreview = reqs.slice(0, 2).map(r => `<li>${esc(r)}</li>`).join('');
        const stepPreview = steps.slice(0, 2).map(st => `<li>${esc(st)}</li>`).join('');

        return `
        <article class="service">
            <div class="service-top">
                <span class="tag">${esc(s.category)}</span>
                <span class="tag tag-loket">${esc(s.counter_number)}</span>
            </div>

            <h3 style="display:flex;align-items:flex-start">${getServiceSvg(s.category, 18)}<span>${esc(s.name)}</span></h3>
            <p class="service-desc">${esc(s.description)}</p>

            <div class="service-preview">
                <strong>Persyaratan (${reqs.length}):</strong>
                <ul>${reqPreview}</ul>
                <strong>Alur (${steps.length} langkah):</strong>
                <ol>${stepPreview}</ol>
            </div>

            <div class="service-foot">
                ${quotaBadge}
                <button class="textbtn" onclick="showDetail(${s.id})">${actionText}</button>
            </div>
        </article>`;
    }).join('');

    document.getElementById('resultCount').textContent = filtered.length + ' layanan';
    document.getElementById('emptyState').style.display = filtered.length ? 'none' : 'block';
}

function setCategory(cat, el){
    selectedCat = cat;
    document.querySelectorAll('.cat').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    renderServices();
    document.getElementById('layanan').scrollIntoView({behavior:'smooth'});
}

function showDetail(id){
    const s = services.find(x => x.id === id);
    if (!s) return;
    activeServiceId = s.id;

    const reqs = Array.isArray(s.requirements) ? s.requirements : [];
    const steps = Array.isArray(s.steps) ? s.steps : [];

    document.getElementById('modalContent').innerHTML = `
        <h2 style="display:flex;align-items:center">${getServiceSvg(s.category, 22)}<span>${esc(s.name)}</span></h2>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:12px 0">
            <div style="background:#f6f9fc;border:1px solid var(--line);padding:10px 12px;border-radius:10px">
                <small style="color:var(--muted);display:block;font-size:12px">Nomor Loket</small>
                <strong style="color:var(--blue);font-size:15px">${esc(s.counter_number)}</strong>
            </div>
            <div style="background:#f6f9fc;border:1px solid var(--line);padding:10px 12px;border-radius:10px">
                <small style="color:var(--muted);display:block;font-size:12px">Kuota Tersedia</small>
                <strong id="modalQuotaInfo" style="color:${s.remaining_quota > 0 ? '#1e7e34' : '#c0392b'};font-size:15px">
                    ${s.remaining_quota} / ${s.daily_quota}
                </strong>
            </div>
        </div>
        <p style="font-size:14px;color:#4e6377;margin:0 0 12px">${esc(s.description)}</p>
        <h3 style="margin:10px 0 6px;color:var(--blue);font-size:15px">Persyaratan</h3>
        <ul style="margin:0 0 12px;padding-left:20px">${reqs.map(x => '<li>' + esc(x) + '</li>').join('')}</ul>
        <h3 style="margin:10px 0 6px;color:var(--blue);font-size:15px">Alur informasi</h3>
        <ol style="margin:0;padding-left:20px">${steps.map(x => '<li>' + esc(x) + '</li>').join('')}</ol>
    `;

    const idInput = document.getElementById('bookingServiceId');
    const dateInput = document.getElementById('bookingDate');
    if (idInput && dateInput) {
        idInput.value = s.id;
        monthlyQuotaMap = {};
        currentDailyQuota = s.daily_quota;
        const d = new Date(defaultBookingDate + 'T00:00:00');
        calYear = d.getFullYear();
        calMonth = d.getMonth();
        selectBookingDate(defaultBookingDate);
        loadMonthlyQuota();
    }

    document.getElementById('modalBg').classList.add('show');
}

function updateQuotaUI(remaining, daily){
    const info = document.getElementById('modalQuotaInfo');
    const alertBox = document.getElementById('quotaAlert');
    const btn = document.getElementById('submitBookingBtn');

    if (info) {
        info.textContent = `${remaining} / ${daily}`;
        info.style.color = remaining > 0 ? '#1e7e34' : '#c0392b';
    }
    if (alertBox && btn) {
        if (remaining > 0) {
            alertBox.style.color = '#1e7e34';
            alertBox.textContent = `Tersedia ${remaining} kuota antrean pada tanggal dipilih.`;
            btn.disabled = false;
            btn.style.opacity = '1';
        } else {
            alertBox.style.color = '#c0392b';
            alertBox.textContent = 'Kuota pada tanggal ini sudah penuh. Silakan pilih tanggal lain.';
            btn.disabled = true;
            btn.style.opacity = '.55';
        }
    }
}

async function refreshQuota(){
    if (!activeServiceId) return;
    const date = document.getElementById('bookingDate').value;
    const alertBox = document.getElementById('quotaAlert');
    const btn = document.getElementById('submitBookingBtn');

    if (isWeekendDate(date)) {
        if (alertBox && btn) {
            alertBox.style.color = '#c0392b';
            alertBox.textContent = 'Kantor kecamatan tutup pada hari Sabtu & Minggu. Silakan pilih Senin–Jumat.';
            btn.disabled = true;
            btn.style.opacity = '.55';
        }
        return;
    }

    try {
        const res = await fetch(`/api/layanan/${activeServiceId}/kuota?date=${encodeURIComponent(date)}`);
        const data = await res.json();
        updateQuotaUI(data.remaining_quota, data.daily_quota);
    } catch (e) { console.error(e); }
}

function openLiveRoute(){
    const statusEl = document.getElementById('liveLocStatus');
    const destination = 'Kantor+Kecamatan+Bekasi+Utara,+Kota+Bekasi';
    if (!navigator.geolocation) {
        statusEl.textContent = 'Browser tidak mendukung GPS. Membuka peta tujuan langsung...';
        window.open(`https://www.google.com/maps/dir/?api=1&destination=${destination}`, '_blank');
        return;
    }
    statusEl.textContent = 'Mendeteksi lokasi GPS Anda saat ini...';
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            const { latitude: lat, longitude: lng } = pos.coords;
            statusEl.textContent = `Lokasi terdeteksi (${lat.toFixed(4)}, ${lng.toFixed(4)}). Membuka rute...`;
            window.open(`https://www.google.com/maps/dir/?api=1&origin=${lat},${lng}&destination=${destination}&travelmode=driving`, '_blank');
        },
        () => {
            statusEl.textContent = 'Izin lokasi ditolak/tidak tersedia. Membuka Google Maps tujuan...';
            window.open(`https://www.google.com/maps/dir/?api=1&destination=${destination}`, '_blank');
        },
        { enableHighAccuracy: true, timeout: 8000 }
    );
}

function closeModal(){ document.getElementById('modalBg').classList.remove('show'); }
document.addEventListener('keydown', e => { if(e.key === 'Escape') closeModal(); });
renderServices();
</script>
@endpush