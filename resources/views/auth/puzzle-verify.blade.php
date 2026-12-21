@extends('layouts.app')

@section('title', 'Verifikasi 2 Langkah Puzzle - Kecamatan Bekasi Utara')

@section('content')
<style>
.puzzle-wrap{max-width:440px;margin:44px auto}
.puzzle-stage{
    position:relative;
    width:320px;
    height:150px;
    margin:0 auto;
    border-radius:14px;
    overflow:hidden;
    border:2px solid var(--line);
    box-shadow:inset 0 2px 10px #0003;
    user-select:none;
}
.puzzle-piece{
    position:absolute;
    left:8px;
    width:54px;
    height:54px;
    pointer-events:none;
    filter:drop-shadow(0 4px 8px rgba(0,0,0,.45));
}
.slider-box{
    width:320px;
    margin:14px auto 0;
    background:#f4f8fc;
    border:1px solid var(--line);
    border-radius:999px;
    padding:6px 10px;
    position:relative;
}
.slider-hint{
    text-align:center;
    font-size:12px;
    font-weight:700;
    color:var(--muted);
    margin-bottom:4px;
}
.puzzle-range{
    -webkit-appearance:none;
    appearance:none;
    width:100%;
    height:34px;
    background:transparent;
    outline:none;
    cursor:grab;
    margin:0;
}
.puzzle-range::-webkit-slider-runnable-track{
    height:10px;
    border-radius:999px;
    background:linear-gradient(90deg,var(--blue2),#8cc4f0);
}
.puzzle-range::-webkit-slider-thumb{
    -webkit-appearance:none;
    appearance:none;
    width:34px;
    height:34px;
    border-radius:50%;
    background:var(--gold);
    border:3px solid #fff;
    box-shadow:0 3px 10px #123b6640;
    margin-top:-12px;
    cursor:grab;
}
.puzzle-range::-moz-range-track{
    height:10px;
    border-radius:999px;
    background:linear-gradient(90deg,var(--blue2),#8cc4f0);
}
.puzzle-range::-moz-range-thumb{
    width:34px;
    height:34px;
    border-radius:50%;
    background:var(--gold);
    border:3px solid #fff;
    box-shadow:0 3px 10px #123b6640;
    cursor:grab;
}
</style>

<div class="puzzle-wrap">
    <div class="card" style="padding:28px;border-radius:20px;box-shadow:0 12px 32px #123b6612">
        <div style="text-align:center;margin-bottom:18px">
            <div style="width:56px;height:56px;margin:0 auto 10px;border-radius:16px;background:var(--sky);border:1px solid var(--line);display:grid;place-items:center;color:var(--blue)">
                <x-icon name="shield" size="26" />
            </div>
            <span class="tag">VERIFIKASI 2 LANGKAH</span>
            <h2 style="margin:10px 0 4px;color:var(--blue);font-size:22px">Cocokkan Puzzle Keamanan</h2>
            <p style="margin:0;color:var(--muted);font-size:13px">
                Halo <strong>{{ $user->name }}</strong>, geser potongan puzzle hingga pas di lubangnya untuk masuk.
            </p>
        </div>

        <form action="{{ route('puzzle.verify.post') }}" method="POST" id="puzzleForm">
            @csrf
            <input type="hidden" name="puzzle_x" id="puzzleXInput" value="8">

            {{-- Papan Puzzle SVG --}}
            <div class="puzzle-stage">
                <svg viewBox="0 0 320 150" width="320" height="150" xmlns="http://www.w3.org/2000/svg" style="display:block">
                    <defs>
                        <linearGradient id="bgSky" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#0d2f52"/>
                            <stop offset="60%" stop-color="#1c5b91"/>
                            <stop offset="100%" stop-color="#2c7ab8"/>
                        </linearGradient>
                    </defs>
                    <rect width="320" height="150" fill="url(#bgSky)"/>
                    <circle cx="265" cy="34" r="22" fill="#f3bd52" fill-opacity="0.22"/>
                    <circle cx="265" cy="34" r="12" fill="#f3bd52" fill-opacity="0.75"/>
                    {{-- Siluet Gedung & Tugu Kota Bekasi --}}
                    <path d="M0 150 V110 H36 V88 H68 V114 H105 V78 H134 V112 H166 V64 L176 42 L186 64 V112 H222 V90 H258 V116 H290 V94 H320 V150 Z"
                          fill="#0a233d" fill-opacity="0.55"/>
                    <path d="M0 128 Q80 116 160 128 T320 128 V150 H0 Z" fill="#eaf4fc" fill-opacity="0.16"/>
                </svg>

                {{-- Lubang Target Puzzle --}}
                <svg viewBox="0 0 54 54" width="54" height="54" xmlns="http://www.w3.org/2000/svg"
                     style="position:absolute;left:{{ $targetX }}px;top:{{ $targetY }}px;pointer-events:none">
                    <path d="M8 10 H21 C21 4 31 4 31 10 H44 V23 C50 23 50 33 44 33 V46 H8 V33 C14 33 14 23 8 23 Z"
                          fill="rgba(8, 22, 38, 0.72)" stroke="rgba(255,255,255,0.7)" stroke-width="1.8"/>
                </svg>

                {{-- Potongan Puzzle yang Bisa Digeser --}}
                <svg id="puzzlePiece" class="puzzle-piece" viewBox="0 0 54 54" width="54" height="54" xmlns="http://www.w3.org/2000/svg"
                     style="top:{{ $targetY }}px">
                    <defs>
                        <linearGradient id="pieceGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#f3bd52"/>
                            <stop offset="100%" stop-color="#ffd984"/>
                        </linearGradient>
                    </defs>
                    <path d="M8 10 H21 C21 4 31 4 31 10 H44 V23 C50 23 50 33 44 33 V46 H8 V33 C14 33 14 23 8 23 Z"
                          fill="url(#pieceGrad)" fill-opacity="0.92" stroke="#ffffff" stroke-width="2"/>
                </svg>
            </div>

            {{-- Slider Kontrol --}}
            <div class="slider-box">
                <div class="slider-hint" id="sliderHint">Geser tombol kuning ke kanan untuk mencocokkan puzzle</div>
                <input type="range" id="puzzleSlider" class="puzzle-range" min="0" max="258" value="0" aria-label="Geser puzzle">
            </div>

            <div style="width:320px;margin:16px auto 0;display:flex;flex-direction:column;gap:8px">
                <button type="submit" class="btn" style="width:100%">Verifikasi &amp; Masuk</button>
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:12.5px;margin-top:4px">
                    <a href="{{ route('puzzle.verify', ['refresh' => 1]) }}" style="color:var(--blue2);font-weight:700">Acak Ulang Puzzle</a>
                    <a href="{{ $user->isAdmin() ? route('admin.login') : route('login') }}" style="color:var(--muted);font-weight:700">Batal &amp; Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const slider = document.getElementById('puzzleSlider');
const piece = document.getElementById('puzzlePiece');
const xInput = document.getElementById('puzzleXInput');
const hint = document.getElementById('sliderHint');
const form = document.getElementById('puzzleForm');

slider.addEventListener('input', function () {
    const val = parseInt(this.value, 10) || 0;
    piece.style.transform = `translateX(${val}px)`;
    xInput.value = 8 + val;
    hint.textContent = 'Lepaskan jika potongan puzzle sudah pas di lubang...';
});

// Otomatis kirim verifikasi saat slider dilepas
slider.addEventListener('change', function () {
    if (parseInt(this.value, 10) > 10) {
        hint.textContent = 'Memeriksa posisi puzzle...';
        setTimeout(() => form.submit(), 180);
    }
});
</script>
@endpush