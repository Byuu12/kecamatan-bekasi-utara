@props(['size' => 38])

@if(file_exists(public_path('images/logo-kota-bekasi.png')))
    <img src="{{ asset('images/logo-kota-bekasi.png') }}"
         alt="Logo Pemerintah Kota Bekasi - Kecamatan Bekasi Utara"
         width="{{ $size }}"
         height="{{ $size }}"
         style="width:{{ $size }}px;height:{{ $size }}px;object-fit:contain;display:block">
@else
    {{-- Fallback SVG Lambang Kota Bekasi (Kota Patriot) --}}
    <svg viewBox="0 0 100 112" width="{{ $size }}" height="{{ $size }}" xmlns="http://www.w3.org/2000/svg" style="display:block">
        <defs>
            <clipPath id="bekasiShieldClip">
                <path d="M20 5 H80 C80 14 89 18 89 18 V54 C89 75 71 89 50 95 C29 89 11 75 11 54 V18 C11 18 20 14 20 5 Z"/>
            </clipPath>
        </defs>

        {{-- Isi Perisai --}}
        <g clip-path="url(#bekasiShieldClip)">
            <rect x="0" y="0" width="100" height="58" fill="#009846"/>
            <rect x="0" y="58" width="100" height="42" fill="#0093dd"/>

            {{-- Gedung Kiri & Kanan --}}
            <path d="M10 42 L26 36 V58 H10 Z" fill="#ffffff" stroke="#1b4d2e" stroke-width="1"/>
            <path d="M90 42 L74 36 V58 H90 Z" fill="#ffffff" stroke="#1b4d2e" stroke-width="1"/>

            {{-- Tugu Patriot di Tengah --}}
            <polygon points="34,56 66,56 60,46 40,46" fill="#ffffff" stroke="#222" stroke-width="1.2"/>
            <rect x="41" y="47" width="18" height="6" fill="#1e1e1e"/>
            <path d="M41 47 V20 L50 11 L59 20 V47 Z" fill="#ffffff" stroke="#222" stroke-width="1.2"/>
            <line x1="45.5" y1="16" x2="45.5" y2="47" stroke="#555" stroke-width="1"/>
            <line x1="50" y1="11" x2="50" y2="47" stroke="#555" stroke-width="1"/>
            <line x1="54.5" y1="16" x2="54.5" y2="47" stroke="#555" stroke-width="1"/>

            {{-- Untaian Buah / Padi Kiri & Kanan --}}
            <path d="M35 21 C20 30 19 56 38 66" fill="none" stroke="#ffeb00" stroke-width="5.5" stroke-linecap="round"/>
            <path d="M65 21 C80 30 81 56 62 66" fill="none" stroke="#ffeb00" stroke-width="4" stroke-linecap="round" stroke-dasharray="3 2.5"/>

            {{-- Ikatan Bambu 10 Bilah --}}
            <g fill="#ffeb00" stroke="#222" stroke-width="0.6">
                <rect x="38" y="64" width="2.2" height="8"/>
                <rect x="41.2" y="64" width="2.2" height="8"/>
                <rect x="44.4" y="64" width="2.2" height="8"/>
                <rect x="47.6" y="64" width="2.2" height="8"/>
                <rect x="50.8" y="64" width="2.2" height="8"/>
                <rect x="54" y="64" width="2.2" height="8"/>
                <rect x="57.2" y="64" width="2.2" height="8"/>
                <rect x="60.4" y="64" width="2.2" height="8"/>
            </g>

            {{-- Gelombang Air Putih --}}
            <path d="M12 76 Q19 72 26 76 T40 76 T54 76 T68 76 T82 76 T94 76" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M12 83 Q19 79 26 83 T40 83 T54 83 T68 83 T82 83 T94 83" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
        </g>

        {{-- Garis Tepi Kuning Perisai --}}
        <path d="M20 5 H80 C80 14 89 18 89 18 V54 C89 75 71 89 50 95 C29 89 11 75 11 54 V18 C11 18 20 14 20 5 Z"
              fill="none" stroke="#f8e11b" stroke-width="4"/>
        <path d="M20 5 H80 C80 14 89 18 89 18 V54 C89 75 71 89 50 95 C29 89 11 75 11 54 V18 C11 18 20 14 20 5 Z"
              fill="none" stroke="#222" stroke-width="1"/>

        {{-- Pita Merah Putih KOTA PATRIOT --}}
        <path d="M4 88 L18 93 L14 102 L4 88 Z" fill="#d9251c" stroke="#222" stroke-width="1"/>
        <path d="M96 88 L82 93 L86 102 L96 88 Z" fill="#d9251c" stroke="#222" stroke-width="1"/>
        <path d="M14 91 Q50 103 86 91 L82 103 Q50 113 18 103 Z" fill="#d9251c" stroke="#222" stroke-width="1"/>
        <path d="M19 94 Q50 105 81 94 L79 101 Q50 110 21 101 Z" fill="#ffffff"/>
        <text x="50" y="103.5" text-anchor="middle" font-family="Arial,sans-serif" font-size="6.8" font-weight="900" fill="#111" letter-spacing="0.4">KOTA PATRIOT</text>
    </svg>
@endif