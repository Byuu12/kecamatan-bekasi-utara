<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>419 - Sesi Halaman Berakhir | Kecamatan Bekasi Utara</title>
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;font-family:Inter,'Segoe UI',Arial,sans-serif;background:#f4f8fc;color:#183047}
.err-card{max-width:460px;width:100%;background:#fff;border:1px solid #dce7f0;border-radius:22px;padding:34px 28px;text-align:center;box-shadow:0 16px 40px #123b6614}
.err-code{font-size:54px;font-weight:900;color:#123b66;line-height:1;margin:12px 0 6px;letter-spacing:-1px}
.err-title{font-size:20px;font-weight:800;color:#123b66;margin:0 0 8px}
.err-desc{font-size:14px;color:#65788a;margin:0 0 22px;line-height:1.6}
.err-actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.err-btn{display:inline-block;background:#f3bd52;color:#193652;font-weight:800;padding:11px 20px;border-radius:10px;text-decoration:none;font-size:14px}
.err-btn-sec{display:inline-block;background:#eef4f8;color:#123b66;font-weight:700;padding:11px 18px;border-radius:10px;text-decoration:none;font-size:14px}
</style>
</head>
<body>
    <div class="err-card">
        <div style="width:64px;height:64px;margin:0 auto;border-radius:16px;background:#eaf4fc;border:1px solid #dce7f0;display:grid;place-items:center">
            <x-logo size="44" />
        </div>
        <div class="err-code">419</div>
        <h1 class="err-title">Sesi Halaman Berakhir</h1>
        <p class="err-desc">
            Halaman dibuka terlalu lama tanpa aktivitas sehingga token keamanan berakhir. Silakan muat ulang atau kembali ke beranda.
        </p>
        <div class="err-actions">
            <a href="{{ url()->previous() }}" class="err-btn">Muat Ulang Halaman</a>
            <a href="{{ url('/') }}" class="err-btn-sec">Ke Beranda</a>
        </div>
    </div>
</body>
</html>