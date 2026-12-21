<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Website Kecamatan Bekasi Utara')</title>
@if(file_exists(public_path('images/logo-kota-bekasi.png')))
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-bekasi.png') }}">
@endif

<style>
:root{
    --blue:#123b66;--blue2:#1c5b91;--sky:#eaf4fc;--ink:#183047;--muted:#65788a;
    --line:#dce7f0;--white:#fff;--gold:#f3bd52;--red:#c0392b;--red-bg:#fdecea;
    --green:#1e7e34;--green-bg:#e9f7ef;--amber:#8a5a00;--amber-bg:#fff4dc
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font-family:Inter,'Segoe UI',Arial,sans-serif;color:var(--ink);background:#f4f8fc;line-height:1.55}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit}

/* Topbar Running Text Modern */
.topbar{
    background:linear-gradient(90deg,#0c2b4b 0%,#123b66 50%,#0c2b4b 100%);
    color:#e6f1fb;
    border-bottom:1px solid #ffffff1f;
    font-size:12.5px;
}
.topbar-inner{
    max-width:1200px;
    margin:auto;
    padding:7px 22px;
    display:flex;
    align-items:center;
    gap:14px;
}
.topbar-label{
    background:var(--gold);
    color:#193652;
    font-weight:800;
    font-size:10.5px;
    letter-spacing:.6px;
    padding:3px 10px;
    border-radius:999px;
    flex-shrink:0;
    text-transform:uppercase;
    display:inline-flex;
    align-items:center;
    gap:5px;
}
.topbar-marquee{
    overflow:hidden;
    flex:1;
    min-width:0;
    mask-image:linear-gradient(to right,transparent 0%,#000 4%,#000 96%,transparent 100%);
    -webkit-mask-image:linear-gradient(to right,transparent 0%,#000 4%,#000 96%,transparent 100%);
}
.topbar-track{
    display:flex;
    width:max-content;
    animation:topbar-scroll 28s linear infinite;
}

.topbar-group{
    display:flex;
    align-items:center;
    gap:24px;
    padding-right:24px;
    white-space:nowrap;
}
.topbar-sep{color:var(--gold);opacity:.8}
@keyframes topbar-scroll{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* Navbar Modern dengan Sliding Pill */
header{
    background:rgba(255,255,255,.96);
    backdrop-filter:blur(10px);
    border-bottom:1px solid var(--line);
    position:sticky;
    top:0;
    z-index:20;
    box-shadow:0 6px 24px #10375e0d;
}
header.admin-header{border-bottom:3px solid var(--gold)}
header.user-header{border-bottom:2.5px solid #5aa4de;background:linear-gradient(180deg,#ffffff 0%,#f5faff 100%)}
.nav{
    max-width:1280px;
    margin:auto;
    padding:10px 22px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    position:relative;
}
.brand{display:flex;align-items:center;gap:12px;font-weight:800;color:var(--blue);flex-shrink:0}
.brand-logo{
    width:46px;height:46px;border-radius:13px;background:#fff;border:1px solid var(--line);
    display:grid;place-items:center;flex-shrink:0;box-shadow:0 3px 10px #123b660f;padding:3px;
}
.brand-text{line-height:1.15;white-space:nowrap}
.brand-text span{display:block;font-size:15.5px;letter-spacing:-.2px;color:var(--blue)}
.brand-text small{display:block;color:var(--muted);font-weight:700;font-size:10px;letter-spacing:.8px;margin-top:3px}

.navlinks{display:flex;align-items:center;gap:14px;flex:1;justify-content:flex-end}
.nav-menu-group{
    position:relative;
    display:flex;align-items:center;gap:2px;
    background:#f4f8fc;border:1px solid #e4eef7;
    padding:4px;border-radius:12px;
}
.nav-pill-slider{
    position:absolute;
    top:0;left:0;
    background:#fff;
    border-radius:9px;
    box-shadow:0 2px 8px #123b6618;
    transition:transform .32s cubic-bezier(.22,1,.36,1),width .32s cubic-bezier(.22,1,.36,1),opacity .2s;
    z-index:0;
    pointer-events:none;
    opacity:0;
}
.nav-item{
    position:relative;z-index:1;
    padding:7px 10px;border-radius:9px;color:#35506b;
    font-size:13px;font-weight:650;white-space:nowrap;
    transition:color .2s;display:inline-flex;align-items:center;gap:5px;
}
.nav-item:hover{color:var(--blue)}
.nav-item.active{color:var(--blue);font-weight:800}
.count-badge{
    background:var(--gold);color:#193652;font-size:10.5px;font-weight:800;
    padding:1px 7px;border-radius:999px;line-height:1.4;
}

.auth-box{display:flex;align-items:center;gap:8px;flex-shrink:0}
.user-capsule{
    display:inline-flex;align-items:center;gap:8px;
    background:#fff;border:1px solid var(--line);
    padding:4px 6px;border-radius:999px;
    box-shadow:0 2px 8px #123b660a;
}
.avatar-circle{
    width:28px;height:28px;border-radius:50%;overflow:hidden;
    background:linear-gradient(135deg,var(--blue),var(--blue2));
    color:#fff;display:grid;place-items:center;
    font-size:11.5px;font-weight:800;text-transform:uppercase;flex-shrink:0;
}
.user-meta{display:flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;color:var(--blue);white-space:nowrap}
.role-badge{font-size:9.5px;font-weight:800;padding:2px 7px;border-radius:999px;text-transform:uppercase;letter-spacing:.5px}
.role-admin{background:var(--gold);color:#193652}
.role-user{background:var(--sky);color:var(--blue2)}

.nav-cta{
    background:linear-gradient(135deg,var(--blue),var(--blue2));color:#fff;
    padding:8px 16px;border-radius:10px;font-weight:700;font-size:13px;
    white-space:nowrap;transition:.18s;box-shadow:0 4px 12px #123b6624;
}
.nav-cta:hover{filter:brightness(1.08);transform:translateY(-1px)}
.nav-outline{
    border:1px solid var(--line);background:#fff;color:var(--blue);
    padding:7.5px 14px;border-radius:10px;font-weight:700;font-size:13px;
    white-space:nowrap;transition:.18s;
}
.nav-outline:hover{border-color:var(--blue2);background:var(--sky)}
.nav-logout{
    border:0;background:var(--red-bg);color:var(--red);
    padding:6px 12px;border-radius:999px;font-weight:800;font-size:12px;
    cursor:pointer;white-space:nowrap;transition:.15s;
}
.nav-logout:hover{background:#fad7d3}
.menu{display:none;background:var(--sky);color:var(--blue);font-weight:800;border:1px solid #cfe4f5;border-radius:10px;padding:8px 13px;cursor:pointer}

/* Container & Alerts */
main{max-width:1200px;margin:auto;padding:0 22px}
.alert-success{background:var(--green-bg);border:1px solid #b7e4c7;color:var(--green);padding:13px 18px;border-radius:12px;margin:18px 0;font-size:14px;font-weight:600}
.alert-error{background:var(--red-bg);border:1px solid #f5c6cb;color:var(--red);padding:13px 18px;border-radius:12px;margin:18px 0;font-size:14px;font-weight:600}

/* Hero Prototype (Untuk Beranda Semua Akun) */
.hero{
    margin:26px 0 24px;
    background:linear-gradient(120deg,#10375e,#1c6098);
    color:#fff;
    border-radius:24px;
    overflow:hidden;
    display:grid;
    grid-template-columns:1.35fr .65fr;
    min-height:300px;
    box-shadow:0 16px 36px #10375e24;
}
.hero-copy{padding:42px}
.eyebrow{font-size:12px;text-transform:uppercase;letter-spacing:1.8px;color:#cce7ff;font-weight:800}
.hero h1{font-size:clamp(28px,4vw,43px);line-height:1.12;margin:13px 0;color:#fff}
.hero p{max-width:570px;color:#e0effc;margin:0}
.hero-art{display:grid;place-items:center;background:radial-gradient(circle at 60% 40%,#3d83b7,transparent 60%)}

/* Hero Modern (Untuk Halaman Dashboard Admin & Antrean Saya) */
.hero-modern{margin:24px 0;background:linear-gradient(130deg,#0c2b4b 0%,#123b66 50%,#1d63a1 100%);color:#fff;border-radius:24px;overflow:hidden;position:relative;box-shadow:0 18px 40px #0d2c4d2b}
.hero-inner{position:relative;display:grid;grid-template-columns:1.35fr .65fr;gap:26px;align-items:center;padding:34px 38px}
.eyebrow-pill{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;background:#ffffff1a;border:1px solid #ffffff29;font-size:11px;text-transform:uppercase;letter-spacing:1.4px;color:#cce7ff;font-weight:800}
.dot-live{width:8px;height:8px;border-radius:50%;background:#34d399;display:inline-block}
.hero-modern h1{font-size:clamp(24px,3.5vw,38px);line-height:1.15;margin:12px 0 10px;color:#fff}
.hero-desc{max-width:580px;color:#dceeff;font-size:14.5px;margin:0}
.hero-glass{background:#ffffff1a;backdrop-filter:blur(10px);border:1px solid #ffffff30;border-radius:18px;padding:18px;box-shadow:0 12px 28px #081e3430}
.glass-link{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-radius:11px;font-size:12.5px;font-weight:800;transition:.15s}
.glass-link-white{background:#fff;color:var(--blue)}

/* Searchbox */
.searchbox{display:flex;gap:8px;background:#fff;padding:7px;border-radius:14px;max-width:560px;margin-top:24px;box-shadow:0 14px 30px #08203845}
.searchbox-input-wrap{display:flex;align-items:center;gap:8px;flex:1;padding-left:10px;min-width:0}
.searchbox input{border:0;outline:0;width:100%;min-width:0;padding:9px 4px;color:var(--ink);font-size:14px;background:transparent}

/* Buttons */
.btn{border:0;background:var(--gold);color:#193652;font-weight:800;padding:11px 18px;border-radius:10px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;font-size:14px;transition:.15s;white-space:nowrap}
.btn:hover{filter:brightness(.96)}
.btn-secondary{background:#eef4f8;color:var(--blue);font-weight:700;padding:10px 15px;border-radius:10px;border:1px solid var(--line);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;font-size:13.5px;transition:.15s;white-space:nowrap}
.btn-secondary:hover{background:#e1edf6}
.btn-edit{background:var(--sky);color:var(--blue2);font-weight:700;padding:7px 12px;border-radius:8px;font-size:13px;display:inline-block;border:0;cursor:pointer}
.btn-danger{background:var(--red-bg);color:var(--red);font-weight:700;padding:8px 13px;border-radius:8px;border:0;cursor:pointer;font-size:13px}
.btn-xs{padding:6px 10px;border-radius:7px;font-size:12px;font-weight:700;border:0;cursor:pointer}

/* 3 Steps Strip */
.steps-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:22px 0}
.step-card{background:#fff;border:1px solid var(--line);border-radius:15px;padding:16px 18px;display:flex;align-items:center;gap:14px;box-shadow:0 3px 10px #123b6608}
.step-num{width:40px;height:40px;border-radius:12px;background:var(--sky);color:var(--blue);font-weight:800;display:grid;place-items:center;flex-shrink:0}
.step-card strong{display:block;font-size:14px;color:var(--blue)}
.step-card small{color:var(--muted);font-size:12px}

/* Active Ticket Strip */
.active-ticket-strip{background:linear-gradient(135deg,#eef6fd,#ffffff);border:1.5px solid #b6d7f2;border-radius:18px;padding:20px;margin:22px 0;box-shadow:0 4px 14px #123b660a}
.ticket-mini-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:12px;margin-top:14px}
.ticket-mini{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;gap:12px}

/* Sections & Categories */
.section{margin:38px 0}
.section-head{display:flex;justify-content:space-between;align-items:end;gap:14px;margin-bottom:18px;flex-wrap:wrap}
.section h2{margin:0;color:var(--blue);font-size:25px;letter-spacing:-.3px}
.section-head p{margin:4px 0 0;color:var(--muted);font-size:14px}
.categories{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.cat{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px;text-align:left;cursor:pointer;transition:.18s;box-shadow:0 2px 8px #123b6606}
.cat:hover{border-color:#7fb3de;transform:translateY(-2px);box-shadow:0 8px 20px #17466b14}
.cat.active{border:2px solid var(--blue2);background:#f0f7fd;transform:translateY(-2px);box-shadow:0 8px 20px #17466b16}
.cat-icon{width:40px;height:40px;border-radius:11px;background:var(--sky);display:grid;place-items:center}
.cat.active .cat-icon{background:#fff;box-shadow:0 2px 6px #123b6612}
.cat strong{display:block;margin-top:12px;color:var(--blue);font-size:15px}
.cat small{color:var(--muted);font-size:12.5px}

/* Service Cards (Sejajar & Seragam) */
.service-list{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:18px;
    align-items:stretch;
}
.service{
    background:#fff;
    border:1px solid var(--line);
    border-radius:18px;
    padding:20px;
    display:flex;
    flex-direction:column;
    height:100%;
    min-width:0;
    box-shadow:0 3px 12px #123b6608;
    transition:.2s;
}
.service:hover{transform:translateY(-3px);border-color:#8ec0e8;box-shadow:0 12px 26px #123b6614}
.service-top{display:flex;justify-content:space-between;align-items:center;gap:8px;width:100%}
.tag{font-size:11px;font-weight:800;background:var(--sky);color:var(--blue2);padding:4px 10px;border-radius:999px;display:inline-block;white-space:nowrap;max-width:100%;overflow:hidden;text-overflow:ellipsis}
.tag-loket{background:var(--amber-bg);color:var(--amber);flex-shrink:0}
.service h3{
    font-size:16.5px;
    margin:14px 0 6px;
    color:var(--blue);
    line-height:1.35;
    min-height:45px;
    display:flex;
    align-items:flex-start;
}
.service-desc{
    font-size:13.5px;
    color:var(--muted);
    margin:0 0 14px;
    line-height:1.5;
    min-height:41px;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
}
.service-preview{
    width:100%;
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    background:#f8fbfe;
    border:1px solid #e4eef6;
    border-radius:12px;
    padding:12px;
    margin-bottom:14px;
    font-size:12.5px;
    min-width:0;
}
.service-preview strong{color:var(--blue);display:block;margin-bottom:4px}
.service-preview ul,.service-preview ol{margin:0 0 8px;padding-left:17px;color:#4f6478}
.service-preview ol{margin-bottom:0}
.service-preview li{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:2px 0}
.service-foot{margin-top:auto;padding-top:12px;border-top:1px solid #eef4f9;display:flex;justify-content:space-between;align-items:center;gap:10px;width:100%}
.quota-pill{font-size:11.5px;font-weight:800;padding:5px 10px;border-radius:8px;white-space:nowrap}
.quota-ok{background:var(--green-bg);color:var(--green)}
.quota-full{background:var(--red-bg);color:var(--red)}
.textbtn{color:var(--blue2);font-weight:800;background:none;border:0;padding:0;cursor:pointer;font-size:13.5px;white-space:nowrap}
.textbtn:hover{color:var(--blue);text-decoration:underline}

/* Info & Contact Grid */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.info-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px;box-shadow:0 3px 12px #123b6606}
.info-head{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.info-badge{width:40px;height:40px;border-radius:11px;background:var(--sky);display:grid;place-items:center;flex-shrink:0}
.info-card h3{margin:0;color:var(--blue);font-size:17px}
.info-card p{color:#4e6377;margin:6px 0;font-size:14px}
.contact-item{display:flex;align-items:flex-start;gap:12px;margin:13px 0;font-size:14px;color:#4e6377}
.contact-icon{width:34px;height:34px;border-radius:9px;background:var(--sky);display:grid;place-items:center;flex-shrink:0}
.contact-item strong{color:var(--blue);display:block;font-size:12.5px}
.map-frame{width:100%;height:300px;border:0;border-radius:12px;display:block;background:#eaf2f8}

/* Generic Card, Auth, Admin & Tables */
.card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:24px;box-shadow:0 3px 12px #123b6606}
.auth-wrap{max-width:440px;margin:44px auto}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px}
th,td{padding:13px 12px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
th{color:var(--muted);font-size:11.5px;text-transform:uppercase;letter-spacing:.6px;background:#f8fbfe}
.form-group{margin-bottom:16px}
.form-group label{display:block;font-weight:700;color:var(--blue);margin-bottom:6px;font-size:13.5px}
.form-control{width:100%;padding:10px 13px;border:1px solid var(--line);border-radius:10px;outline:0;background:#fff;font-size:14px}
.form-control:focus{border-color:var(--blue2)}
.form-hint{font-size:12px;color:var(--muted);margin-top:4px;display:block}
.notice{background:#fff8e9;border:1px solid #f4dfaa;padding:14px 16px;border-radius:12px;color:#684b13;font-size:13px}
.admin-grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:22px 0}
.admin-grid-2{display:grid;grid-template-columns:1.1fr .9fr;gap:18px;margin-top:20px}
.kpi-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px;display:flex;justify-content:space-between;align-items:center;gap:12px}
.kpi-card small{display:block;color:var(--muted);font-size:12.5px;font-weight:600}
.kpi-card strong{display:block;font-size:28px;color:var(--blue);line-height:1.2;margin-top:4px}
.kpi-icon{width:46px;height:46px;border-radius:12px;background:var(--sky);display:grid;place-items:center}
.progress-track{width:100%;height:8px;background:#eaf2f8;border-radius:999px;overflow:hidden;margin-top:6px}
.progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#1c5b91,#3584c7)}

/* Modal */
.modal-bg{position:fixed;inset:0;background:#0d2438a6;display:none;align-items:center;justify-content:center;padding:18px;z-index:30}
.modal-bg.show{display:flex}
.modal{background:#fff;max-width:580px;width:100%;max-height:86vh;overflow:auto;border-radius:18px;padding:25px;box-shadow:0 24px 70px #0004}
.modal-top{display:flex;justify-content:space-between;align-items:center;gap:15px}
.close{border:0;background:#eef4f8;border-radius:50%;width:36px;height:36px;cursor:pointer;font-size:20px;font-weight:700}
.modal h2{color:var(--blue);margin:12px 0 8px;font-size:22px}
.modal li{margin:6px 0;font-size:14px;color:#3d5368}
.booking-box{margin-top:18px;padding:16px;border-radius:14px;background:#f4f9fd;border:1px solid #d5e6f5}
.empty{display:none;color:var(--muted);padding:24px;background:#fff;border:1px solid var(--line);border-radius:14px;text-align:center}

/* Footer Modern */
.footer{
    background:linear-gradient(180deg,#103559 0%,#0a2138 100%);
    color:#eaf4fc;
    margin-top:60px;
    padding:46px 22px 22px;
    border-top:3px solid var(--gold);
}
.footer-grid{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1.35fr .9fr 1.15fr;
    gap:32px;
    padding-bottom:30px;
    border-bottom:1px solid #ffffff1c;
}
.footer-brand{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.footer-logo-box{
    width:46px;height:46px;border-radius:12px;background:#ffffff;
    border:1px solid #ffffff30;display:grid;place-items:center;flex-shrink:0;padding:3px;
}
.footer-status{
    display:inline-flex;align-items:center;gap:7px;margin-top:12px;
    padding:5px 12px;border-radius:999px;background:#10b98124;
    border:1px solid #34d39940;color:#a7f3d0;font-size:12px;font-weight:700;
}
.footer h4{margin:0 0 14px;color:#fff;font-size:14.5px;letter-spacing:.3px}
.footer p,.footer li{font-size:13.5px;color:#bfd4e8;margin:7px 0;line-height:1.6}
.footer ul{list-style:none;padding:0;margin:0}
.footer ul a{display:inline-flex;align-items:center;gap:6px;transition:.15s}
.footer ul a:hover{color:var(--gold);transform:translateX(3px)}
.footer-contact-row{display:flex;align-items:flex-start;gap:10px;margin:10px 0;font-size:13.5px;color:#bfd4e8}
.footer-contact-ico{width:28px;height:28px;border-radius:8px;background:#ffffff14;display:grid;place-items:center;flex-shrink:0}
.footer-map-btn{
    display:inline-flex;align-items:center;gap:6px;margin-top:10px;
    padding:7px 13px;border-radius:9px;background:#ffffff17;
    border:1px solid #ffffff29;color:#fff;font-size:12.5px;font-weight:700;transition:.15s;
}
.footer-map-btn:hover{background:var(--gold);color:#193652;border-color:var(--gold)}
.footer-bottom{
    max-width:1200px;margin:18px auto 0;display:flex;justify-content:space-between;
    align-items:center;gap:12px;flex-wrap:wrap;font-size:12.5px;color:#9ab4cc;
}

@media(max-width:1160px){
    .navlinks{display:none;position:absolute;left:0;right:0;top:68px;background:#fff;padding:16px 20px;flex-direction:column;align-items:stretch;border-bottom:1px solid var(--line);box-shadow:0 16px 32px #0b2d4b1a}
    .navlinks.open{display:flex}
    .nav-menu-group{flex-direction:column;align-items:stretch;background:transparent;border:0;padding:0;gap:4px}
    .nav-pill-slider{display:none}
    .nav-item.active{background:var(--sky)}
    .auth-box{flex-direction:column;align-items:stretch;padding-top:10px;border-top:1px solid var(--line)}
    .user-capsule{justify-content:space-between;padding:8px 12px;border-radius:12px}
    .menu{display:block}
    .hero{grid-template-columns:1fr;min-height:auto}
    .hero-copy{padding:30px 24px}
    .hero-art{display:none}
    .hero-inner{grid-template-columns:1fr;padding:30px 24px}
    .service-list{grid-template-columns:repeat(2,minmax(0,1fr))}
    .admin-grid-4{grid-template-columns:repeat(2,1fr)}
    .admin-grid-2{grid-template-columns:1fr}
}
@media(max-width:720px){
    .steps-grid,.categories,.service-list,.info-grid,.footer-grid,.admin-grid-4{grid-template-columns:1fr}
    .categories{grid-template-columns:repeat(2,1fr)}
    .searchbox{flex-direction:column}
    .searchbox .btn{width:100%}
    .topbar-inner{padding:7px 14px;gap:10px}
    main{padding:0 14px}
    .nav{padding:12px 14px}
}
</style>
</head>
<body>

@php
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $isRegularUser = auth()->check() && !auth()->user()->isAdmin();
    $activeQueueCount = $isRegularUser
        ? auth()->user()->bookings()->whereIn('status', ['menunggu', 'dipanggil'])->count()
        : 0;

    $dbTickers = \Illuminate\Support\Facades\Schema::hasTable('announcements')
        ? \App\Models\Announcement::where('is_active', true)
            ->where('show_in_ticker', true)
            ->latest()
            ->pluck('content')
            ->toArray()
        : [];

    $tickerItems = [];
    if ($isAdmin) {
        $tickerItems[] = 'Mode Pengelola Admin · Sesi aktif sejak ' . session('login_at', '-');
    } elseif ($isRegularUser) {
        $tickerItems[] = 'Selamat datang, ' . auth()->user()->name . ' · Sesi aktif sejak ' . session('login_at', '-');
    }

    if (count($dbTickers) > 0) {
        $tickerItems = array_merge($tickerItems, $dbTickers);
    } else {
        $tickerItems[] = 'Portal Resmi Informasi & Layanan Kecamatan Bekasi Utara';
        $tickerItems[] = 'Jam Pelayanan: Senin–Jumat · 08.00–16.00 WIB';
    }
@endphp

{{-- Topbar Running Text --}}
<div class="topbar">
    <div class="topbar-inner">
        <span class="topbar-label">
            <x-icon :name="$isAdmin ? 'shield' : ($isRegularUser ? 'ticket' : 'megaphone')" size="13" />
            {{ $isAdmin ? 'ADMIN' : ($isRegularUser ? 'LAYANAN' : 'INFO') }}
        </span>

        <div class="topbar-marquee">
            <div class="topbar-track">
                <div class="topbar-group">
                    @foreach($tickerItems as $item)
                        <span>{{ $item }}</span>
                        <span class="topbar-sep">•</span>
                    @endforeach
                </div>
                <div class="topbar-group" aria-hidden="true">
                    @foreach($tickerItems as $item)
                        <span>{{ $item }}</span>
                        <span class="topbar-sep">•</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Navbar --}}
<header class="{{ $isAdmin ? 'admin-header' : ($isRegularUser ? 'user-header' : '') }}">
    <nav class="nav">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('home') }}" class="brand">
            <span class="brand-logo" aria-hidden="true">
                <x-logo size="36" />
            </span>
            <span class="brand-text">
                <span>Kecamatan Bekasi Utara</span>
                <small>{{ $isAdmin ? 'PANEL ADMIN PELAYANAN' : ($isRegularUser ? 'PORTAL LAYANAN WARGA' : 'PEMERINTAH KOTA BEKASI') }}</small>
            </span>
        </a>

        <button class="menu" onclick="toggleMenu()">☰ Menu</button>

        <div class="navlinks" id="navlinks">
            <div class="nav-menu-group" id="navMenuGroup">
                <span class="nav-pill-slider" id="navSlider"></span>

                @if($isAdmin)
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="chart" size="14" /> Dashboard
    </a>
    <a href="{{ route('booking.admin') }}" class="nav-item {{ request()->routeIs('booking.admin') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="clipboard" size="14" /> Antrean
    </a>
    <a href="{{ route('layanan.index') }}" class="nav-item {{ request()->routeIs('layanan.*') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="settings" size="14" /> Layanan
    </a>
    <a href="{{ route('pengumuman.index') }}" class="nav-item {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="megaphone" size="14" /> Pengumuman
    </a>
    <a href="{{ route('info-masyarakat.index') }}" class="nav-item {{ request()->routeIs('info-masyarakat.*') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="info" size="14" /> Info Warga
    </a>
    <a href="{{ route('logs.index') }}" class="nav-item {{ request()->routeIs('logs.*') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="shield" size="14" /> Log
    </a>
    <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" onclick="closeMenu()">
        <x-icon name="globe" size="14" /> Portal
    </a>
                @elseif($isRegularUser)
                    <a href="{{ route('home') }}#beranda" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" onclick="closeMenu()">Beranda</a>
                    <a href="{{ route('home') }}#layanan" class="nav-item" onclick="closeMenu()">Pilih Layanan</a>
                    <a href="{{ route('booking.my') }}" class="nav-item {{ request()->routeIs('booking.my') ? 'active' : '' }}" onclick="closeMenu()">
                        <x-icon name="ticket" size="15" /> Antrean Saya
                        @if($activeQueueCount > 0)
                            <span class="count-badge">{{ $activeQueueCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('home') }}#kontak" class="nav-item" onclick="closeMenu()">Kontak</a>
                @else
                    <a href="{{ route('home') }}#beranda" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" onclick="closeMenu()">Beranda</a>
                    <a href="{{ route('home') }}#layanan" class="nav-item" onclick="closeMenu()">Layanan</a>
                    <a href="{{ route('home') }}#informasi" class="nav-item" onclick="closeMenu()">Informasi</a>
                    <a href="{{ route('home') }}#kontak" class="nav-item" onclick="closeMenu()">Kontak</a>
                @endif
            </div>

            <div class="auth-box">
                @auth
                    <div class="user-capsule">
                        <a href="{{ route('profile.edit') }}" title="Kelola Profil & Password" style="display:inline-flex;align-items:center;gap:8px">
                            <span class="avatar-circle">
                                @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                                @endif
                            </span>
                            <span class="user-meta">
                                <span>{{ auth()->user()->name }}</span>
                                <span class="role-badge {{ $isAdmin ? 'role-admin' : 'role-user' }}">
                                    {{ $isAdmin ? 'Admin' : 'Warga' }}
                                </span>
                            </span>
                        </a>
                        <a href="{{ route('profile.edit') }}" title="Edit Profil" style="font-size:12px;font-weight:700;color:var(--blue2);padding:4px 9px;border-radius:999px;background:var(--sky)">Profil</a>
                        <form action="{{ route('logout') }}" method="POST" style="margin:0">
                            @csrf
                            <button type="submit" class="nav-logout">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('register') }}" class="nav-outline" onclick="closeMenu()">Daftar</a>
                    <a href="{{ route('login') }}" class="nav-cta" onclick="closeMenu()">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>
</header>

<main>
    <div id="fallbackAlerts">
    @if(session('success'))
        <div class="alert-success" style="display:flex;align-items:center;gap:8px">
            <x-icon name="check" size="18" /> <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="alert-error" style="display:flex;align-items:center;gap:8px">
            <x-icon name="alert" size="18" /> <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $err)
            <div style="display:flex;align-items:center;gap:8px"><x-icon name="alert" size="16" /> {{ $err }}</div>
        @endforeach
    </div>
    @endif
</div>
    @yield('content')
</main>

<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="footer-brand">
                <span class="footer-logo-box" aria-hidden="true">
                    <x-logo size="34" />
                </span>
                <div>
                    <strong style="color:#fff;display:block;font-size:16px">Kecamatan Bekasi Utara</strong>
                    <small style="color:#9ab4cc;font-size:11.5px">Pemerintah Kota Bekasi · Jawa Barat</small>
                </div>
            </div>
            <p style="max-width:380px">
                Portal pelayanan publik digital untuk mempermudah warga dalam mengakses informasi persyaratan, nomor loket, kuota harian, serta pemesanan nomor antrean online.
            </p>
            <span class="footer-status">
                <span class="dot-live"></span> Pelayanan Digital Aktif
            </span>
        </div>

        <div>
            <h4>Navigasi Portal</h4>
            <ul>
                <li><a href="{{ route('home') }}#beranda">› Beranda</a></li>
                <li><a href="{{ route('home') }}#layanan">› Layanan &amp; Booking Antrean</a></li>
                <li><a href="{{ route('home') }}#informasi">› Informasi untuk Masyarakat</a></li>
                <li><a href="{{ route('home') }}#kontak">› Kontak &amp; Live Location</a></li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}">› Dashboard Admin</a></li>
                        <li><a href="{{ route('pengumuman.index') }}">› Kelola Pengumuman</a></li>
                    @else
                        <li><a href="{{ route('booking.my') }}">› Antrean Saya</a></li>
                        <li><a href="{{ route('profile.edit') }}">› Profil &amp; Password</a></li>
                    @endif
                @else
                    <li><a href="{{ route('login') }}">› Masuk Akun</a></li>
                    <li><a href="{{ route('register') }}">› Daftar Akun Warga</a></li>
                @endauth
            </ul>
        </div>

        <div>
            <h4>Kantor &amp; Kontak Resmi</h4>
            <div class="footer-contact-row">
                <span class="footer-contact-ico"><x-icon name="map-pin" size="14" /></span>
                <span>Jl. Kaliabang Tengah / Teluk Pucung, Kec. Bekasi Utara, Kota Bekasi, Jawa Barat 17121</span>
            </div>
            <div class="footer-contact-row">
                <span class="footer-contact-ico"><x-icon name="clock" size="14" /></span>
                <span>Senin–Kamis 08.00–16.00 WIB<br>Jumat 08.00–16.30 WIB</span>
            </div>
            <div class="footer-contact-row">
                <span class="footer-contact-ico"><x-icon name="mail" size="14" /></span>
                <span>pelayanan@bekasiutara.bekasikota.go.id</span>
            </div>

            <a href="{{ route('home') }}#kontak" class="footer-map-btn">
                <x-icon name="map" size="14" /> Lihat Peta &amp; Rute Live →
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} Kecamatan Bekasi Utara · Pemerintah Kota Bekasi</span>
        <span>Transparan · Cepat · Bebas Pungutan Liar</span>
    </div>
</footer>

<script>
function toggleMenu(){document.getElementById('navlinks').classList.toggle('open')}
function closeMenu(){document.getElementById('navlinks').classList.remove('open')}

(function(){
    const group = document.getElementById('navMenuGroup');
    const slider = document.getElementById('navSlider');
    if (!group || !slider) return;

    const items = Array.from(group.querySelectorAll('.nav-item'));
    let clickLockUntil = 0;

    function moveSlider(el, instant = false){
        if (!el || window.innerWidth <= 1160) {
            slider.style.opacity = '0';
            return;
        }
        if (instant) slider.style.transition = 'none';
        slider.style.width = el.offsetWidth + 'px';
        slider.style.height = el.offsetHeight + 'px';
        slider.style.transform = `translate(${el.offsetLeft}px, ${el.offsetTop}px)`;
        slider.style.opacity = '1';

        if (instant) {
            slider.offsetHeight;
            slider.style.transition = 'transform .32s cubic-bezier(.22,1,.36,1),width .32s cubic-bezier(.22,1,.36,1),opacity .2s';
        }
    }

    function setActive(el, instant = false){
        items.forEach(i => i.classList.remove('active'));
        if (el) {
            el.classList.add('active');
            moveSlider(el, instant);
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        let initial = group.querySelector('.nav-item.active') || items[0];
        if (window.location.hash) {
            const hashMatch = items.find(a => a.getAttribute('href')?.endsWith(window.location.hash));
            if (hashMatch) initial = hashMatch;
        }

        const prevLeft = sessionStorage.getItem('navPrevLeft');
        const prevWidth = sessionStorage.getItem('navPrevWidth');
        const prevTop = sessionStorage.getItem('navPrevTop');
        const prevHeight = sessionStorage.getItem('navPrevHeight');

        if (prevLeft && prevWidth && window.innerWidth > 1160 && initial) {
            slider.style.transition = 'none';
            slider.style.width = prevWidth + 'px';
            slider.style.height = prevHeight + 'px';
            slider.style.transform = `translate(${prevLeft}px, ${prevTop}px)`;
            slider.style.opacity = '1';
            slider.offsetHeight;
            slider.style.transition = 'transform .32s cubic-bezier(.22,1,.36,1),width .32s cubic-bezier(.22,1,.36,1),opacity .2s';

            requestAnimationFrame(() => setActive(initial, false));
            sessionStorage.removeItem('navPrevLeft');
            sessionStorage.removeItem('navPrevWidth');
            sessionStorage.removeItem('navPrevTop');
            sessionStorage.removeItem('navPrevHeight');
        } else {
            setActive(initial, true);
        }
    });

    items.forEach(item => {
        item.addEventListener('click', () => {
            clickLockUntil = Date.now() + 700;
            setActive(item, false);

            if (window.innerWidth > 1160) {
                sessionStorage.setItem('navPrevLeft', item.offsetLeft);
                sessionStorage.setItem('navPrevWidth', item.offsetWidth);
                sessionStorage.setItem('navPrevTop', item.offsetTop);
                sessionStorage.setItem('navPrevHeight', item.offsetHeight);
            }
        });
    });

    const sectionMap = items
        .map(item => {
            const href = item.getAttribute('href') || '';
            const hashIdx = href.indexOf('#');
            if (hashIdx === -1) return null;
            const target = document.getElementById(href.slice(hashIdx + 1));
            return target ? { item, target } : null;
        })
        .filter(Boolean);

    if (sectionMap.length) {
        window.addEventListener('scroll', () => {
            if (Date.now() < clickLockUntil || window.innerWidth <= 1160) return;
            const scrollPos = window.scrollY + 140;
            let current = sectionMap[0].item;
            for (const entry of sectionMap) {
                if (entry.target.offsetTop <= scrollPos) {
                    current = entry.item;
                }
            }
            if (!current.classList.contains('active')) {
                setActive(current, false);
            }
        }, { passive: true });
    }

    window.addEventListener('resize', () => {
        const active = group.querySelector('.nav-item.active');
        moveSlider(active, true);
    });
})();
</script>

@php
    $swalSuccess = session('success');
    $swalError = session('error');
    $swalValidationErrors = $errors->all();
@endphp

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function(){
    if (typeof Swal === 'undefined') return;

    // Sembunyikan alert HTML biasa karena sudah diganti SweetAlert2
    const fallback = document.getElementById('fallbackAlerts');
    if (fallback) fallback.style.display = 'none';

    const successMsg = @json($swalSuccess);
    const errorMsg = @json($swalError);
    const validationErrors = @json($swalValidationErrors);

    if (successMsg) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: successMsg,
            confirmButtonColor: '#123b66',
            confirmButtonText: 'OK',
            timer: 3500,
            timerProgressBar: true
        });
    } else if (errorMsg) {
        Swal.fire({
            icon: 'error',
            title: 'Perhatian',
            text: errorMsg,
            confirmButtonColor: '#123b66',
            confirmButtonText: 'Mengerti'
        });
    } else if (Array.isArray(validationErrors) && validationErrors.length > 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Periksa Kembali Input Anda',
            html: '<ul style="text-align:left;margin:0;padding-left:20px">' +
                  validationErrors.map(e => `<li>${String(e).replace(/</g,'&lt;')}</li>`).join('') +
                  '</ul>',
            confirmButtonColor: '#123b66',
            confirmButtonText: 'Perbaiki'
        });
    }

    // Konfirmasi otomatis untuk semua form yang memakai atribut data-confirm="..."
    document.addEventListener('submit', function(e) {
        const form = e.target;
        const msg = form.getAttribute('data-confirm');
        if (!msg || form.dataset.confirmed === '1') return;

        e.preventDefault();
        Swal.fire({
            title: form.getAttribute('data-confirm-title') || 'Konfirmasi',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#c0392b',
            cancelButtonColor: '#65788a',
            confirmButtonText: form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });
})();
</script>
@stack('scripts')
</body>
</html>