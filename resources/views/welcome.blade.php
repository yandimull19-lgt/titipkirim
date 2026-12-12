<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#f4f9ff;color:#0f172a;overflow-x:hidden}

        /* HERO WRAPPER */
        .hero-wrapper{
            position:relative;
            width:100%;
            min-height:560px;
            background:linear-gradient(125deg,#eef6ff 0%,#dbeafe 38%,#6bb1f8 72%,#1d63ed 100%);
            overflow:hidden;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }
        .hero-bg-img{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:62% 20%;
            pointer-events:none;
            z-index:1;
        }
        .hero-overlay{
            position:absolute;
            inset:0;
            background:
                linear-gradient(180deg,rgba(255,255,255,.88) 0%,rgba(255,255,255,.35) 14%,rgba(255,255,255,0) 28%),
                linear-gradient(90deg,rgba(244,249,255,.97) 0%,rgba(244,249,255,.92) 32%,rgba(244,249,255,.25) 48%,rgba(244,249,255,0) 64%);
            pointer-events:none;
            z-index:2;
        }
        .hero-waves{
            position:absolute;
            left:0;right:0;bottom:0;width:100%;height:85px;pointer-events:none;z-index:4;
        }

        /* NAVBAR */
        .topbar{position:relative;z-index:20;width:100%;padding:.75rem 2rem}
        .topbar-inner{max-width:1380px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.6rem;text-decoration:none}
        .brand-icon{width:38px;height:38px;color:#1d63ed;display:flex;align-items:center}
        .brand-title{font-size:1.4rem;font-weight:900;color:#091736;line-height:1;letter-spacing:-.03em}
        .brand-title span{color:#f59e0b}
        .brand-sub{font-size:.64rem;color:#334155;font-weight:700;margin-top:2px}

        .nav-menu{display:flex;align-items:center;gap:.45rem}
        .nav-link{
            display:inline-flex;align-items:center;gap:.4rem;padding:.45rem 1rem;
            border-radius:9999px;font-size:.8rem;font-weight:700;color:#0f172a;text-decoration:none;transition:.2s;
        }
        .nav-link:hover{background:rgba(255,255,255,.75);color:#1d4ed8}
        .nav-link.active{
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;
            box-shadow:0 5px 14px rgba(37,99,235,.32);
        }

        .auth-group{display:flex;align-items:center;gap:.6rem}
        .btn-masuk{
            display:inline-flex;align-items:center;gap:.4rem;padding:.45rem 1.15rem;
            border-radius:9999px;background:#ffffff;color:#1e3a8a;border:1.5px solid #cbd5e1;
            font-size:.8rem;font-weight:700;text-decoration:none;box-shadow:0 3px 10px rgba(15,23,42,.06);
        }
        .btn-daftar{
            display:inline-flex;align-items:center;gap:.4rem;padding:.48rem 1.25rem;
            border-radius:9999px;background:linear-gradient(135deg,#1e40af 0%,#0f296e 100%);
            color:#ffffff;font-size:.8rem;font-weight:700;text-decoration:none;box-shadow:0 5px 14px rgba(15,41,110,.25);
        }

        /* HERO CONTENT */
        .hero-body{
            position:relative;z-index:10;max-width:1380px;width:100%;margin:0 auto;
            padding:.4rem 2rem 3.5rem;display:grid;grid-template-columns:460px 1fr;align-items:center;gap:1.5rem;
        }
        .badge-modern{
            display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .9rem;
            border-radius:9999px;background:#dbeafe;border:1px solid #bfdbfe;color:#1e3a8a;
            font-size:.74rem;font-weight:800;margin-bottom:.7rem;box-shadow:0 2px 8px rgba(37,99,235,.08);
        }
        .hero-headline{font-size:3.2rem;font-weight:900;line-height:.96;color:#081636;letter-spacing:-.04em;margin-bottom:.9rem}
        .hero-headline .blue{color:#1d63ed}
        .hero-headline .sub-line{display:block;font-size:2.2rem;margin-top:.1rem}
        .hero-headline .orange-italic{
            display:inline-block;font-size:2.8rem;font-style:italic;color:#f59e0b;position:relative;margin-top:.04rem;
        }
        .hero-headline .orange-italic::after{
            content:'';position:absolute;left:0;bottom:-7px;width:125%;height:8px;
            border-bottom:4px solid #f59e0b;border-radius:0 0 70% 30%;transform:rotate(-1.5deg);
        }
        .hero-desc{font-size:.84rem;line-height:1.52;color:#1e293b;font-weight:500;margin-bottom:1.1rem;max-width:395px}
        .cta-buttons{display:flex;align-items:center;gap:.7rem;flex-wrap:wrap;margin-bottom:.95rem}
        .btn-primary{
            display:inline-flex;align-items:center;gap:.45rem;padding:.68rem 1.35rem;
            border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 8px 18px rgba(29,78,216,.32);
        }
        .btn-secondary{
            display:inline-flex;align-items:center;gap:.45rem;padding:.65rem 1.25rem;
            border-radius:9999px;background:#ffffff;color:#0f172a;border:1.5px solid #cbd5e1;
            font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(15,23,42,.08);
        }

        /* KARTU BARU: MULL YANDI */
        .card-traveler-mull{
            display:flex;align-items:center;gap:.75rem;background:rgba(255,255,255,.94);
            border:1.5px solid #ffffff;border-radius:1rem;padding:.55rem .75rem;
            box-shadow:0 8px 20px rgba(15,23,42,.08);max-width:320px;margin-top:.3rem;
        }
        .mull-img{width:46px;height:46px;border-radius:50%;object-fit:cover;border:2px solid #2563eb}
        .mull-info h4{font-size:.84rem;font-weight:800;color:#091736;line-height:1.2}
        .mull-badge{display:inline-flex;align-items:center;gap:.25rem;font-size:.66rem;font-weight:800;color:#16a34a;margin-top:1px}
        .mull-meta{font-size:.64rem;color:#475569;margin-top:1px;font-weight:600}
        .mull-route{
            display:inline-block;font-size:.62rem;font-weight:700;color:#1d63ed;
            background:#dbeafe;padding:2px 7px;border-radius:9999px;margin-top:3px;
        }

        /* HERO RIGHT AREA */
        .hero-right-area{
            position:relative;min-height:360px;display:flex;justify-content:flex-end;align-items:flex-start;padding-top:.5rem;
        }
        .tagline-float{
            text-align:center;color:#ffffff;font-weight:900;font-style:italic;font-size:1.25rem;line-height:1.15;
            transform:rotate(-7deg);text-shadow:0 3px 12px rgba(15,23,42,.35);position:relative;padding-bottom:.5rem;margin-right:.5rem;
        }
        .tagline-float span{color:#facc15}
        .tagline-float::after{
            content:'';position:absolute;left:8%;bottom:0;width:84%;height:6px;
            border-bottom:3.5px solid #f59e0b;border-radius:0 0 60% 40%;
        }

        /* 4 KEUNGGULAN */
        .floating-features-wrap{max-width:1300px;margin:-2rem auto 0;padding:0 2rem;position:relative;z-index:25}
        .floating-features{
            background:rgba(255,255,255,.97);backdrop-filter:blur(10px);border:1.5px solid #ffffff;
            border-radius:1.25rem;padding:.95rem 1.15rem;display:grid;grid-template-columns:repeat(4,1fr);gap:.65rem;
            box-shadow:0 14px 34px rgba(15,23,42,.09);
        }
        .feat-item{display:flex;align-items:center;justify-content:center;gap:.75rem;padding:.2rem .65rem;border-right:1px solid #e2e8f0}
        .feat-item:last-child{border-right:none}
        .feat-ico{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .feat-item h3{font-size:.84rem;font-weight:800;color:#0f172a;line-height:1.15}
        .feat-item p{font-size:.7rem;color:#475569;margin-top:2px}

        /* CARA KERJA */
        .how-section{position:relative;padding:2.2rem 2rem 3rem;background:linear-gradient(180deg,#f4f9ff 0%,#e6f1ff 100%);overflow:hidden}
        .how-wave-bottom{position:absolute;left:0;right:0;bottom:0;width:100%;height:50px;pointer-events:none;z-index:1}
        .dots-left,.dots-right{position:absolute;bottom:55px;display:grid;grid-template-columns:repeat(6,5px);gap:5px;opacity:.4}
        .dots-left{left:24px}.dots-right{right:24px}
        .dots-left span,.dots-right span{width:5px;height:5px;border-radius:50%;background:#60a5fa}

        .how-inner{max-width:1200px;margin:0 auto;position:relative;z-index:5;text-align:center}
        .how-title{font-size:1.75rem;font-weight:900;color:#081636;letter-spacing:-.03em}
        .how-title span{color:#1d63ed}
        .how-sub{font-size:.84rem;color:#334155;font-weight:600;margin-top:.2rem;margin-bottom:1.5rem}
        .steps-row{display:grid;grid-template-columns:1fr auto 1fr auto 1fr;align-items:center;gap:.9rem}
        .step-card{
            background:rgba(255,255,255,.95);border:1.5px solid #ffffff;border-radius:1.15rem;
            padding:.9rem 1.1rem;display:flex;align-items:center;gap:.85rem;text-align:left;
            box-shadow:0 10px 24px rgba(15,23,42,.06);
        }
        .step-illus{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .step-head{display:flex;align-items:center;gap:.45rem;margin-bottom:.2rem}
        .step-num{
            width:20px;height:20px;border-radius:50%;background:#2563eb;color:#ffffff;
            font-size:.7rem;font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;
        }
        .step-head h4{font-size:.9rem;font-weight:800;color:#091736}
        .step-card p{font-size:.72rem;color:#475569;line-height:1.35}
        .step-arrow{color:#2563eb;display:flex;align-items:center;justify-content:center}

        @media(max-width:1080px){
            .hero-body{grid-template-columns:1fr}
            .hero-right-area{min-height:200px;justify-content:flex-start}
            .floating-features{grid-template-columns:repeat(2,1fr)}
            .feat-item{border-right:none;justify-content:flex-start}
            .steps-row{grid-template-columns:1fr}
            .step-arrow{transform:rotate(90deg)}
        }
        @media(max-width:768px){
            .nav-menu{display:none}
            .hero-headline{font-size:2.4rem}
            .floating-features{grid-template-columns:1fr}
        }
    </style>
</head>
<body id="beranda">

<section class="hero-wrapper">
    <img src="{{ asset('images/hero-traveler.jpg') }}" alt="Traveler TitipKirim" class="hero-bg-img">
    <div class="hero-overlay"></div>

    <svg class="hero-waves" viewBox="0 0 1440 85" preserveAspectRatio="none">
        <path d="M0,32 C240,82 520,76 840,58 C1120,42 1310,50 1440,30 L1440,85 L0,85 Z" fill="#2563eb"/>
        <path d="M0,48 C280,90 620,74 960,60 C1190,51 1340,57 1440,45 L1440,85 L0,85 Z" fill="#f4f9ff"/>
    </svg>

    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <div class="brand-icon">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="#1d63ed"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </div>
                <div>
                    <div class="brand-title">Titip<span>Kirim</span></div>
                    <div class="brand-sub">Titip Barang Lewat Perjalanan</div>
                </div>
            </a>

            <nav class="nav-menu">
                <a href="#beranda" class="nav-link active">Beranda</a>
                <a href="#tentang" class="nav-link">Tentang</a>
                <a href="#fitur" class="nav-link">Fitur</a>
                <a href="#panduan" class="nav-link">Panduan</a>
                <a href="#kontak" class="nav-link">Kontak</a>
            </nav>

            <div class="auth-group">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-daftar">Dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="btn-masuk">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-daftar">Daftar Sekarang &rarr;</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <div class="hero-body">
        <div>
            <div class="badge-modern">&#128640; Solusi Pengiriman Modern</div>
            <h1 class="hero-headline">Titip<span class="blue">Kirim</span><span class="sub-line">Titip Barang Lewat</span><span class="orange-italic">Perjalanan</span></h1>
            <p class="hero-desc">Hubungkan pengirim dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
            <div class="cta-buttons">
                <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="btn-primary">Mulai Kirim Sekarang &rarr;</a>
                <a href="#panduan" class="btn-secondary">Lihat Cara Kerja</a>
            </div>

            <!-- KARTU MULL YANDI -->
            <div class="card-traveler-mull">
                <img src="{{ asset('images/titipkirim-showcase.png') }}" alt="Mull Yandi" class="mull-img">
                <div class="mull-info">
                    <h4>Mull Yandi</h4>
                    <div class="mull-badge">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="#16a34a"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        Traveler Terverifikasi
                    </div>
                    <div class="mull-meta">★ 4.9 (142 Titipan) • Mitra Aktif</div>
                    <div class="mull-route">Rute: Jakarta - Surabaya</div>
                </div>
            </div>
        </div>
        <div class="hero-right-area">
            <div class="tagline-float">Perjalanan Anda,<br>Kini Lebih <span>Bermakna</span></div>
        </div>
    </div>
</section>

<section id="fitur" class="floating-features-wrap">
    <div class="floating-features">
        <div class="feat-item"><div class="feat-ico" style="background:#dbeafe;color:#1d63ed;">&#128179;</div><div><h3>Hemat Biaya</h3><p>Ongkir lebih terjangkau</p></div></div>
        <div class="feat-item"><div class="feat-ico" style="background:#dcfce7;color:#16a34a;">&#128737;</div><div><h3>Aman &amp; Terpercaya</h3><p>Barang Anda aman</p></div></div>
        <div class="feat-item"><div class="feat-ico" style="background:#fef3c7;color:#f59e0b;">&#9889;</div><div><h3>Proses Cepat</h3><p>Kirim lebih praktis</p></div></div>
        <div class="feat-item"><div class="feat-ico" style="background:#dbeafe;color:#2563eb;">&#127911;</div><div><h3>Layanan Support</h3><p>Siap membantu 24/7</p></div></div>
    </div>
</section>

<section id="panduan" class="how-section">
    <div class="dots-left"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <div class="dots-right"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <svg class="how-wave-bottom" viewBox="0 0 1440 50" preserveAspectRatio="none"><path d="M0,12 C360,48 920,36 1440,8 L1440,50 L0,50 Z" fill="#1d63ed"/></svg>
    <div class="how-inner">
        <h2 class="how-title">Cara Kerja <span>TitipKirim</span></h2>
        <p class="how-sub">Hanya dengan 3 langkah mudah</p>
        <div class="steps-row">
            <div class="step-card"><div class="step-illus" style="background:#fef3c7;color:#d97706;">&#128230;</div><div><div class="step-head"><span class="step-num">1</span><h4>Buat Titipan</h4></div><p>Isi informasi barang dan tujuan pengiriman</p></div></div>
            <div class="step-arrow">&rarr;</div>
            <div class="step-card"><div class="step-illus" style="background:#dbeafe;color:#1d63ed;">&#129485;</div><div><div class="step-head"><span class="step-num">2</span><h4>Pilih Traveler</h4></div><p>Cari traveler dengan rute yang sesuai</p></div></div>
            <div class="step-arrow">&rarr;</div>
            <div class="step-card"><div class="step-illus" style="background:#dcfce7;color:#16a34a;">&#127969;</div><div><div class="step-head"><span class="step-num">3</span><h4>Barang Diterima</h4></div><p>Barang sampai dengan aman dan tepat waktu</p></div></div>
        </div>
    </div>
</section>
</body>
</html>
