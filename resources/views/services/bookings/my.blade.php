@extends('layouts.app')

@section('title', 'Antrean Saya - Kecamatan Bekasi Utara')

@section('content')
@php
    $aktifCount = $bookings->whereIn('status', ['menunggu', 'dipanggil'])->count();
    $selesaiCount = $bookings->where('status', 'selesai')->count();
    $totalCount = $bookings->count();
@endphp

<style>
#printTicketArea{display:none}
@media print{
    body *{visibility:hidden !important}
    #printTicketArea,#printTicketArea *{visibility:visible !important}
    #printTicketArea{
        display:block !important;
        position:fixed;left:0;top:0;width:100%;padding:28px;background:#fff;color:#000
    }
}
</style>

{{-- Area Khusus Cetak Struk / Simpan PDF --}}
<div id="printTicketArea"></div>

{{-- Banner Header User --}}
<section class="hero-modern" style="margin-top:24px">
    <div class="hero-inner" style="grid-template-columns:1.35fr .65fr;padding:30px 36px">
        <div>
            <div class="eyebrow-pill">
                <span class="dot-live"></span>
                Tiket Layanan Warga · {{ auth()->user()->name }}
            </div>
            <h1 style="font-size:clamp(24px,3.2vw,34px);margin:12px 0 8px">Nomor Antrean Saya</h1>
            <p class="hero-desc" style="font-size:14px">
                Pantau status antrean, cetak struk tiket, dan cek loket tujuan Anda. Tiket hanya dapat dibatalkan selama status masih <strong>Menunggu</strong>.
            </p>
        </div>

        <div class="hero-glass" style="display:flex;flex-direction:column;gap:10px">
            <a href="{{ route('home') }}#layanan" class="btn" style="width:100%">
                <x-icon name="plus" size="16" /> Booking Layanan Lain
            </a>
            <a href="{{ route('home') }}" class="glass-link glass-link-white">
                <span>← Kembali ke Beranda</span>
                <x-icon name="building" size="15" />
            </a>
        </div>
    </div>
</section>

{{-- Ringkasan Statistik Tiket --}}
<section class="steps-grid">
    <div class="step-card">
        <span class="step-num"><x-icon name="ticket" size="18" /></span>
        <div>
            <strong>{{ $totalCount }} Total Booking</strong>
            <small>Seluruh riwayat pemesanan antrean Anda.</small>
        </div>
    </div>
    <div class="step-card">
        <span class="step-num" style="background:var(--amber-bg);color:var(--amber)"><x-icon name="clock" size="18" /></span>
        <div>
            <strong>{{ $aktifCount }} Antrean Aktif</strong>
            <small>Berstatus menunggu atau sedang dipanggil.</small>
        </div>
    </div>
    <div class="step-card">
        <span class="step-num" style="background:var(--green-bg);color:var(--green)"><x-icon name="check" size="18" /></span>
        <div>
            <strong>{{ $selesaiCount }} Layanan Selesai</strong>
            <small>Pelayanan telah selesai diproses petugas.</small>
        </div>
    </div>
</section>

{{-- Filter Status & Daftar Tiket --}}
<section class="section" style="margin-top:24px">
    <div class="section-head">
        <div>
            <h2>Daftar Tiket Antrean</h2>
            <p>Klik <strong>Cetak Tiket</strong> untuk mencetak atau menyimpan bukti antrean sebagai PDF.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap" id="filterPills">
            <button type="button" class="btn-secondary filter-pill" onclick="filterTickets('all', this)" style="padding:7px 14px;font-size:12.5px;background:var(--blue);color:#fff;border-color:var(--blue)">Semua</button>
            <button type="button" class="btn-secondary filter-pill" onclick="filterTickets('aktif', this)" style="padding:7px 14px;font-size:12.5px">Aktif</button>
            <button type="button" class="btn-secondary filter-pill" onclick="filterTickets('selesai', this)" style="padding:7px 14px;font-size:12.5px">Selesai</button>
            <button type="button" class="btn-secondary filter-pill" onclick="filterTickets('dibatalkan', this)" style="padding:7px 14px;font-size:12.5px">Dibatalkan</button>
        </div>
    </div>

    <div class="service-list" id="ticketGrid">
        @forelse($bookings as $b)
            @php
                $isAktif = in_array($b->status, ['menunggu', 'dipanggil']);
                $statusBg = match($b->status) {
                    'dipanggil' => 'var(--sky)',
                    'selesai' => 'var(--green-bg)',
                    'dibatalkan' => 'var(--red-bg)',
                    default => 'var(--amber-bg)',
                };
                $statusColor = match($b->status) {
                    'dipanggil' => 'var(--blue2)',
                    'selesai' => 'var(--green)',
                    'dibatalkan' => 'var(--red)',
                    default => 'var(--amber)',
                };
                $filterGroup = $isAktif ? 'aktif' : $b->status;
            @endphp

            <article class="service ticket-card" data-group="{{ $filterGroup }}">
                <div class="service-top">
                    <span class="tag tag-loket">{{ $b->service->counter_number }}</span>
                    <span class="tag" style="background:{{ $statusBg }};color:{{ $statusColor }}">
                        {{ strtoupper($b->status) }}
                    </span>
                </div>

                <div style="width:100%;text-align:center;background:#f4f9fd;border:1.5px dashed #9fc5e8;border-radius:14px;padding:16px 12px;margin:14px 0">
                    <small style="color:var(--muted);display:block;font-size:11px;font-weight:700;letter-spacing:.8px">NOMOR ANTREAN</small>
                    <strong style="font-size:34px;color:var(--blue);letter-spacing:1px;line-height:1.2">{{ $b->queue_number }}</strong>
                </div>

                <h3 style="margin:0 0 8px;font-size:16.5px">{{ $b->service->name }}</h3>

                <div style="font-size:13px;color:var(--muted);margin-bottom:16px;width:100%">
                    <div style="margin:4px 0;display:flex;align-items:center;gap:6px">
                        <x-icon name="calendar" size="14" />
                        <span>Tanggal: <strong style="color:var(--ink)">{{ $b->booking_date->format('d M Y') }}</strong></span>
                    </div>
                    @if($b->notes)
                        <div style="margin:4px 0">Catatan: {{ $b->notes }}</div>
                    @endif
                </div>

                <div style="margin-top:auto;width:100%;padding-top:12px;border-top:1px solid #eef4f9;display:flex;flex-direction:column;gap:8px">
                    @if($b->status !== 'dibatalkan')
    @php
        $ticketData = [
            'queue_number' => $b->queue_number,
            'counter' => $b->service->counter_number,
            'service' => $b->service->name,
            'date' => $b->booking_date->format('d M Y'),
            'status' => strtoupper($b->status),
            'notes' => $b->notes ?? '-',
            'name' => auth()->user()->name,
            'nik' => auth()->user()->nik ?? 'Belum dilengkapi',
            'requirements' => $b->service->requirements ?? [],
        ];
    @endphp
    <button type="button" class="btn-secondary" style="width:100%;padding:9px;font-size:13px"
            data-ticket="{{ json_encode($ticketData) }}"
            onclick="printTicket(JSON.parse(this.dataset.ticket))">
        <x-icon name="printer" size="15" /> Cetak Tiket / PDF
    </button>
@endif

                    @if($b->status === 'menunggu')
                        <form action="{{ route('booking.cancel', $b) }}" method="POST" style="margin:0" data-confirm-title="Batalkan Antrean?"
                        data-confirm="Nomor antrean {{ $b->queue_number }} akan dibatalkan dan kuota dikembalikan."
                        data-confirm-btn="Ya, Batalkan">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-danger" style="width:100%;padding:9px">Batalkan Antrean</button>
                        </form>
                    @elseif(in_array($b->status, ['dipanggil', 'selesai']))
                        <div style="font-size:12px;padding:9px 11px;border-radius:9px;background:#f4f9fd;color:var(--muted);text-align:center;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;gap:6px">
                            <x-icon name="lock" size="13" /> Status diperbarui petugas, tidak dapat dibatalkan.
                        </div>
                    @else
                        <div style="font-size:12px;padding:9px 11px;border-radius:9px;background:var(--red-bg);color:var(--red);text-align:center">
                            Antrean ini telah dibatalkan.
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="card" style="grid-column:1/-1;text-align:center;padding:34px 20px;color:var(--muted)">
                <div style="margin-bottom:10px;color:var(--blue)"><x-icon name="ticket" size="36" /></div>
                <strong style="display:block;color:var(--blue);font-size:16px;margin-bottom:6px">Belum Ada Nomor Antrean</strong>
                <p style="margin:0 0 16px;font-size:14px">Anda belum memiliki booking nomor antrean. Silakan pilih layanan di halaman beranda.</p>
                <a href="{{ route('home') }}#layanan" class="btn">Pilih Layanan Sekarang</a>
            </div>
        @endforelse
    </div>

    <div class="empty" id="emptyFilterState" style="margin-top:16px">
        Tidak ada tiket antrean pada kategori status ini
    </div>
</section>
@endsection

@push('scripts')
<script>
function escHtml(s){
    return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function printTicket(data){
    const reqList = (data.requirements || []).map(r => `<li style="margin:4px 0">${escHtml(r)}</li>`).join('');
    document.getElementById('printTicketArea').innerHTML = `
        <div style="max-width:520px;margin:0 auto;border:2px solid #123b66;border-radius:14px;padding:24px;font-family:Arial,sans-serif">
            <div style="text-align:center;border-bottom:2px solid #123b66;padding-bottom:12px;margin-bottom:16px">
                <strong style="font-size:16px;color:#123b66;display:block">PEMERINTAH KOTA BEKASI</strong>
                <strong style="font-size:19px;color:#123b66;display:block">KECAMATAN BEKASI UTARA</strong>
                <small style="color:#555">Bukti Booking Antrean Pelayanan Publik</small>
            </div>

            <div style="text-align:center;background:#f4f8fc;border:1.5px dashed #1c5b91;border-radius:12px;padding:16px;margin-bottom:16px">
                <div style="font-size:11px;font-weight:700;color:#555;letter-spacing:1px">NOMOR ANTREAN</div>
                <div style="font-size:40px;font-weight:800;color:#123b66;margin:4px 0">${escHtml(data.queue_number)}</div>
                <div style="font-size:14px;font-weight:700;color:#1c5b91">${escHtml(data.counter)} · ${escHtml(data.status)}</div>
            </div>

            <table style="width:100%;font-size:13.5px;border-collapse:collapse;margin-bottom:14px">
                <tr><td style="padding:5px 0;color:#555;width:140px">Nama Pemohon</td><td style="padding:5px 0;font-weight:700">: ${escHtml(data.name)}</td></tr>
                <tr><td style="padding:5px 0;color:#555">NIK</td><td style="padding:5px 0;font-weight:700">: ${escHtml(data.nik)}</td></tr>
                <tr><td style="padding:5px 0;color:#555">Layanan</td><td style="padding:5px 0;font-weight:700">: ${escHtml(data.service)}</td></tr>
                <tr><td style="padding:5px 0;color:#555">Tanggal Kunjungan</td><td style="padding:5px 0;font-weight:700">: ${escHtml(data.date)}</td></tr>
                <tr><td style="padding:5px 0;color:#555">Catatan</td><td style="padding:5px 0">: ${escHtml(data.notes)}</td></tr>
            </table>

            <div style="background:#fafafa;border:1px solid #ddd;border-radius:10px;padding:12px;font-size:12.5px">
                <strong style="display:block;margin-bottom:6px;color:#123b66">Persyaratan yang wajib dibawa:</strong>
                <ul style="margin:0;padding-left:18px">${reqList}</ul>
            </div>

            <p style="font-size:11px;color:#666;text-align:center;margin:14px 0 0">
                Harap hadir minimal 15 menit sebelum panggilan loket dengan membawa dokumen asli.
            </p>
        </div>
    `;
    window.print();
}

function filterTickets(group, btn){
    document.querySelectorAll('.filter-pill').forEach(b => {
        b.style.background = '#eef4f8';
        b.style.color = 'var(--blue)';
        b.style.borderColor = 'var(--line)';
    });
    btn.style.background = 'var(--blue)';
    btn.style.color = '#fff';
    btn.style.borderColor = 'var(--blue)';

    const cards = document.querySelectorAll('.ticket-card');
    let visible = 0;

    cards.forEach(card => {
        const match = (group === 'all' || card.dataset.group === group);
        card.style.display = match ? 'flex' : 'none';
        if (match) visible++;
    });

    const emptyBox = document.getElementById('emptyFilterState');
    if (emptyBox && cards.length > 0) {
        emptyBox.style.display = visible === 0 ? 'block' : 'none';
    }
}
</script>
@endpush