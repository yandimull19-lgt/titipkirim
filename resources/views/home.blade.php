<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        html,body{height:100%;font-family:'Plus Jakarta Sans',sans-serif;background:#e8f2ff;color:#0f172a;overflow-x:hidden}

        .landing-screen{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            background:linear-gradient(180deg,#f5faff 0%,#e5f1ff 100%);
        }

        /* HERO */
        .hero-wrapper{
            position:relative;
            width:100%;
            flex:1 1 auto;
            min-height:430px;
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
            object-position:68% 22%;
            pointer-events:none;
            z-index:1;
        }
        .hero-overlay{
            position:absolute;
            inset:0;
            background:
                linear-gradient(180deg,rgba(255,255,255,.9) 0%,rgba(255,255,255,.35) 14%,rgba(255,255,255,0) 26%),
                linear-gradient(90deg,rgba(244,249,255,.98) 0%,rgba(244,249,255,.94) 30%,rgba(244,249,255,.22) 45%,rgba(244,249,255,0) 58%);
            pointer-events:none;
            z-index:2;
        }
        .hero-waves{position:absolute;left:0;right:0;bottom:0;width:100%;height:72px;pointer-events:none;z-index:4}

        /* NAVBAR */
        .topbar{position:relative;z-index:20;width:100%;padding:.65rem 2.2rem}
        .topbar-inner{max-width:1380px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.55rem;text-decoration:none}
        .brand-title{font-size:1.38rem;font-weight:900;color:#091736;line-height:1;letter-spacing:-.03em}
        .brand-title span{color:#f59e0b}
        .brand-sub{font-size:.62rem;color:#334155;font-weight:700;margin-top:2px}

        .nav-menu{display:flex;align-items:center;gap:.45rem}
        .nav-link{display:inline-flex;align-items:center;gap:.38rem;padding:.42rem .95rem;border-radius:9999px;font-size:.78rem;font-weight:700;color:#0f172a;text-decoration:none;transition:.2s}
        .nav-link:hover{background:rgba(255,255,255,.8);color:#1d4ed8}
        .nav-link.active{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;box-shadow:0 5px 14px rgba(37,99,235,.32)}

        .auth-group{display:flex;align-items:center;gap:.55rem}
        .btn-masuk{display:inline-flex;align-items:center;gap:.38rem;padding:.42rem 1.05rem;border-radius:9999px;background:#ffffff;color:#1e3a8a;border:1.5px solid #cbd5e1;font-size:.78rem;font-weight:700;text-decoration:none}
        .btn-daftar{display:inline-flex;align-items:center;gap:.38rem;padding:.44rem 1.15rem;border-radius:9999px;background:linear-gradient(135deg,#1e40af 0%,#0f296e 100%);color:#ffffff;font-size:.78rem;font-weight:700;text-decoration:none;box-shadow:0 5px 14px rgba(15,41,110,.25)}

        /* KONTEN HERO */
        .hero-body{position:relative;z-index:10;max-width:1380px;width:100%;margin:0 auto;padding:.2rem 2.2rem 2.5rem;display:grid;grid-template-columns:430px 1fr;align-items:center;gap:1rem}
        .badge-modern{display:inline-flex;align-items:center;gap:.4rem;padding:.32rem .85rem;border-radius:9999px;background:#dbeafe;border:1px solid #bfdbfe;color:#1e3a8a;font-size:.7rem;font-weight:800;margin-bottom:.55rem}
        .hero-headline{font-size:2.95rem;font-weight:900;line-height:.96;color:#081636;letter-spacing:-.04em;margin-bottom:.75rem}
        .hero-headline .blue{color:#1d63ed}
        .hero-headline .sub-line{display:block;font-size:2.05rem;margin-top:.1rem}
        .hero-headline .orange-wrap{position:relative;display:inline-block;margin-top:.04rem}
        .hero-headline .orange-italic{display:inline-block;font-size:2.55rem;font-style:italic;color:#f59e0b}
        .swoosh-svg{position:absolute;left:0;bottom:-10px;width:135%;height:14px;pointer-events:none}
        .hero-desc{font-size:.8rem;line-height:1.48;color:#1e293b;font-weight:500;margin-bottom:1rem;max-width:385px}
        .cta-buttons{display:flex;align-items:center;gap:.65rem;flex-wrap:wrap}
        .btn-primary{display:inline-flex;align-items:center;gap:.45rem;padding:.62rem 1.25rem;border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;font-size:.8rem;font-weight:700;text-decoration:none;box-shadow:0 8px 18px rgba(29,78,216,.32)}
        .btn-secondary{display:inline-flex;align-items:center;gap:.45rem;padding:.6rem 1.15rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1.5px solid #cbd5e1;font-size:.8rem;font-weight:700;text-decoration:none}

        .hero-right-area{position:relative;height:100%;min-height:270px;display:flex;justify-content:flex-end;align-items:flex-start;padding-top:.2rem}
        .tagline-float{text-align:center;color:#ffffff;font-weight:900;font-style:italic;font-size:1.15rem;line-height:1.15;transform:rotate(-8deg);text-shadow:0 3px 12px rgba(15,23,42,.38);position:relative;padding-bottom:.45rem;margin-right:.5rem}
        .tagline-float span{color:#facc15}
        .tagline-float::after{content:'';position:absolute;left:8%;bottom:0;width:84%;height:6px;border-bottom:3.5px solid #f59e0b;border-radius:0 0 60% 40%}

        /* 4 KARTU KEUNGGULAN */
        .floating-features-wrap{max-width:1280px;width:100%;margin:-1.75rem auto 0;padding:0 2.2rem;position:relative;z-index:25}
        .floating-features{background:rgba(255,255,255,.98);border:1.5px solid #ffffff;border-radius:1.15rem;padding:.75rem 1rem;display:grid;grid-template-columns:repeat(4,1fr);gap:.5rem;box-shadow:0 12px 30px rgba(15,23,42,.09)}
        .feat-item{display:flex;align-items:center;justify-content:center;gap:.72rem;padding:.15rem .55rem;border-right:1px solid #e2e8f0}
        .feat-item:last-child{border-right:none}
        .feat-ico{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .feat-item h3{font-size:.82rem;font-weight:800;color:#0f172a;line-height:1.15}
        .feat-item p{font-size:.68rem;color:#475569;margin-top:1px}

        /* CARA KERJA 3 LANGKAH */
        .how-section{position:relative;padding:1.15rem 2.2rem 1.85rem;overflow:hidden}
        .how-wave-bottom{position:absolute;left:0;right:0;bottom:0;width:100%;height:30px;pointer-events:none;z-index:1}
        .dots-left,.dots-right{position:absolute;bottom:34px;display:grid;grid-template-columns:repeat(6,4px);gap:5px;opacity:.45}
        .dots-left{left:22px}.dots-right{right:22px}
        .dots-left span,.dots-right span{width:4px;height:4px;border-radius:50%;background:#60a5fa}

        .how-inner{max-width:1180px;margin:0 auto;position:relative;z-index:5;text-align:center}
        .how-title{font-size:1.45rem;font-weight:900;color:#081636;letter-spacing:-.03em}
        .how-title span{color:#1d63ed}
        .how-sub{font-size:.76rem;color:#334155;font-weight:600;margin-top:.12rem;margin-bottom:.95rem}
        .steps-row{display:grid;grid-template-columns:1fr auto 1fr auto 1fr;align-items:center;gap:.85rem}
        .step-card{background:rgba(255,255,255,.96);border:1.5px solid #ffffff;border-radius:1.05rem;padding:.72rem .95rem;display:flex;align-items:center;gap:.78rem;text-align:left;box-shadow:0 8px 22px rgba(15,23,42,.06)}
        .step-illus{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .step-head{display:flex;align-items:center;gap:.42rem;margin-bottom:.15rem}
        .step-num{width:19px;height:19px;border-radius:50%;background:#2563eb;color:#ffffff;font-size:.68rem;font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
        .step-head h4{font-size:.86rem;font-weight:800;color:#091736}
        .step-card p{font-size:.7rem;color:#475569;line-height:1.32}
        .step-arrow{color:#2563eb;display:flex;align-items:center;justify-content:center}

        @media(max-width:1080px){.hero-body{grid-template-columns:1fr}.hero-right-area{min-height:160px;justify-content:flex-start}.floating-features{grid-template-columns:repeat(2,1fr)}.feat-item{border-right:none;justify-content:flex-start}.steps-row{grid-template-columns:1fr}.step-arrow{transform:rotate(90deg)}}
        @media(max-width:768px){.nav-menu{display:none}.hero-headline{font-size:2.3rem}.floating-features{grid-template-columns:1fr}}
    </style>
</head>
<body id="beranda">
<div class="landing-screen">
    <section class="hero-wrapper">
        <img src="{{ asset('images/hero-traveler.jpg') }}" alt="Traveler TitipKirim" class="hero-bg-img">
        <div class="hero-overlay"></div>
        <svg class="hero-waves" viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path d="M0,26 C240,78 520,72 840,52 C1120,36 1310,45 1440,22 L1440,80 L0,80 Z" fill="#2563eb"/>
            <path d="M0,45 C280,85 620,68 960,55 C1190,46 1340,52 1440,38 L1440,80 L0,80 Z" fill="#f4f9ff"/>
        </svg>
        <header class="topbar">
            <div class="topbar-inner">
                <a href="{{ url('/') }}" class="brand">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="#1d63ed"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    <div><div class="brand-title">Titip<span>Kirim</span></div><div class="brand-sub">Titip Barang Lewat Perjalanan</div></div>
                </a>
                <nav class="nav-menu">
                    <a href="{{ url('/') }}" class="nav-link active">Beranda</a>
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
                <h1 class="hero-headline">
                    Titip<span class="blue">Kirim</span>
                    <span class="sub-line">Titip Barang Lewat</span>
                    <span class="orange-wrap">
                        <span class="orange-italic">Perjalanan</span>
                        <svg class="swoosh-svg" viewBox="0 0 320 18" preserveAspectRatio="none">
                            <path d="M4,14 Q145,2 316,6 Q155,9 4,17 Z" fill="#f59e0b"/>
                        </svg>
                    </span>
                </h1>
                <p class="hero-desc">Hubungkan pengirim dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
                <div class="cta-buttons">
                    <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="btn-primary">Mulai Kirim Sekarang &rarr;</a>
                    <a href="#panduan" class="btn-secondary">&#9654; Lihat Cara Kerja</a>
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
        <svg class="how-wave-bottom" viewBox="0 0 1440 36" preserveAspectRatio="none"><path d="M0,10 C360,38 920,26 1440,6 L1440,36 L0,36 Z" fill="#1d63ed"/></svg>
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
</div>
</body>
</html>
