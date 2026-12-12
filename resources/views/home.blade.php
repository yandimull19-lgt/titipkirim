<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#dbeafe;color:#0f172a;overflow-x:hidden}

        /* Navbar */
        .topbar{background:#ffffff;border-bottom:1px solid #e2e8f0;position:sticky;top:0;z-index:50;box-shadow:0 2px 10px rgba(15,23,42,.04)}
        .topbar-inner{max-width:1440px;margin:0 auto;padding:.5rem 1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.65rem;text-decoration:none}
        .brand-box{width:40px;height:40px;border-radius:11px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);display:flex;align-items:center;justify-content:center;color:#facc15;box-shadow:0 4px 10px rgba(29,78,216,.25)}
        .brand-name{font-size:1.35rem;font-weight:900;color:#091736;line-height:1.05;letter-spacing:-.025em}
        .brand-sub{font-size:.66rem;color:#475569;font-weight:600}

        .nav-menu{display:flex;align-items:center;gap:.35rem}
        .nav-link{display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .95rem;border-radius:9999px;font-size:.82rem;font-weight:700;color:#1e293b;text-decoration:none;transition:.2s}
        .nav-link:hover{background:#eff6ff;color:#1d63ed}
        .nav-link.active{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;box-shadow:0 4px 12px rgba(37,99,235,.28)}

        .auth-group{display:flex;align-items:center;gap:.6rem}
        .btn-masuk{display:inline-flex;align-items:center;gap:.4rem;padding:.46rem 1.05rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1.5px solid #cbd5e1;font-size:.82rem;font-weight:700;text-decoration:none}
        .btn-daftar{display:inline-flex;align-items:center;gap:.4rem;padding:.48rem 1.2rem;border-radius:9999px;background:linear-gradient(135deg,#1d4ed8 0%,#0f172a 100%);color:#ffffff;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(15,23,42,.18)}

        /* Hero Section */
        .hero-wrap{
            position:relative;
            background:linear-gradient(180deg,#5ba4f5 0%,#9ecbf9 34%,#d8ebff 72%,#eef6ff 100%);
            padding:1.15rem 1.5rem 1.3rem;
            min-height:445px;
            display:flex;
            align-items:center;
            overflow:hidden;
        }
        .hero-char-img{
            position:absolute;
            left:51%;
            bottom:0;
            transform:translateX(-50%);
            height:97%;
            width:auto;
            max-width:none;
            object-fit:contain;
            pointer-events:none;
            z-index:2;
            filter:drop-shadow(0 10px 24px rgba(15,23,42,.14));
        }
        .hero-sky-fade{
            position:absolute;
            inset:0;
            background:linear-gradient(90deg,rgba(232,243,255,.94) 0%,rgba(232,243,255,.68) 34%,rgba(232,243,255,0) 58%,rgba(120,180,245,.18) 100%);
            pointer-events:none;
            z-index:1;
        }
        .hero-wave-left{
            position:absolute;
            bottom:-14px;
            left:-20px;
            width:320px;
            height:74px;
            background:linear-gradient(90deg,#1d4ed8 0%,#3b82f6 100%);
            border-top-right-radius:100%;
            pointer-events:none;
            z-index:3;
        }
        .hero-wave-right{
            position:absolute;
            bottom:-16px;
            right:-24px;
            width:390px;
            height:82px;
            background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);
            border-top-left-radius:100%;
            pointer-events:none;
            z-index:3;
        }
        .dots-grid{
            position:absolute;
            top:16px;
            right:18px;
            display:grid;
            grid-template-columns:repeat(3,6px);
            gap:6px;
            opacity:.9;
            pointer-events:none;
            z-index:4;
        }
        .dots-grid span{width:6px;height:6px;border-radius:50%;background:#ffffff}

        .hero-inner{
            max-width:1440px;
            width:100%;
            margin:0 auto;
            display:grid;
            grid-template-columns:435px 1fr 292px;
            align-items:center;
            gap:.9rem;
            position:relative;
            z-index:5;
        }

        .hero-badge{display:inline-flex;align-items:center;gap:.45rem;padding:.35rem .92rem;background:#e0ecff;color:#1e3a8a;border:1px solid #bfdbfe;border-radius:9999px;font-size:.75rem;font-weight:700;margin-bottom:.55rem}
        .hero-h1{font-size:2.9rem;font-weight:900;line-height:1.01;color:#081636;letter-spacing:-.04em;margin-bottom:.7rem}
        .hero-h1 .line-blue{color:#1d63ed;position:relative;display:inline-block}
        .hero-h1 .line-blue::after{
            content:'';
            position:absolute;
            left:-3px;
            bottom:-8px;
            width:106%;
            height:9px;
            border-bottom:4px solid #f59e0b;
            border-radius:0 0 60% 40%;
            transform:rotate(-2deg);
        }
        .hero-desc{font-size:.83rem;line-height:1.48;color:#1e293b;font-weight:500;margin-bottom:1.05rem;max-width:405px}
        .hero-cta{display:flex;flex-wrap:wrap;align-items:center;gap:.65rem}
        .cta-primary{display:inline-flex;align-items:center;gap:.45rem;padding:.7rem 1.25rem;border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 8px 18px rgba(29,78,216,.32)}
        .cta-secondary{display:inline-flex;align-items:center;gap:.45rem;padding:.7rem 1.1rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1.5px solid #cbd5e1;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(15,23,42,.08)}

        .center-spacer{min-height:350px}

        /* Right Card */
        .side-card{
            background:rgba(255,255,255,.95);
            backdrop-filter:blur(10px);
            border:1px solid #ffffff;
            border-radius:1.25rem;
            overflow:hidden;
            box-shadow:0 16px 34px rgba(15,23,42,.18);
            width:100%;
        }
        .side-card-head{
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            padding:.82rem 1rem;
            display:flex;
            align-items:center;
            gap:.65rem;
            border-bottom-left-radius:1.15rem;
            border-bottom-right-radius:1.15rem;
        }
        .side-card-head-ico{width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.85rem}
        .side-card-head h2{font-size:.88rem;font-weight:800;line-height:1.15}
        .side-card-head p{font-size:.63rem;opacity:.92;margin-top:.08rem}
        .side-card-body{padding:.68rem .8rem;display:flex;flex-direction:column;gap:.48rem}
        .benefit-row{display:flex;align-items:center;gap:.65rem;padding:.48rem .65rem;background:#ffffff;border:1px solid #e2e8f0;border-radius:.8rem;box-shadow:0 2px 6px rgba(15,23,42,.04)}
        .benefit-badge{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.9rem}
        .benefit-row h3{font-size:.79rem;font-weight:800;color:#0f172a;line-height:1.15}
        .benefit-row p{font-size:.65rem;color:#475569;line-height:1.22;margin-top:.06rem}

        /* Bottom Strip */
        .bottom-strip{background:linear-gradient(180deg,#f8fbff 0%,#e2eeff 100%);border-top:1px solid #ffffff;padding:.72rem 1.5rem;position:relative;z-index:6}
        .bottom-inner{max-width:1440px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:.6rem}
        .strip-item{display:flex;align-items:center;justify-content:center;gap:.65rem;padding:.15rem .65rem;border-right:1px solid #cbd5e1}
        .strip-item:last-child{border-right:none}
        .strip-ico{width:36px;height:36px;border-radius:10px;background:#dbeafe;color:#1d63ed;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1rem}
        .strip-item h4{font-size:.82rem;font-weight:800;color:#0f172a}
        .strip-item p{font-size:.68rem;color:#475569}

        @media(max-width:1120px){
            .hero-char-img{left:50%;height:58%;bottom:4%}
            .hero-inner{grid-template-columns:1fr}
            .center-spacer{min-height:220px}
            .bottom-inner{grid-template-columns:repeat(2,1fr)}
            .strip-item{border-right:none;justify-content:flex-start}
        }
        @media(max-width:768px){
            .nav-menu{display:none}
            .hero-h1{font-size:2.1rem}
            .bottom-inner{grid-template-columns:1fr}
        }
    </style>
</head>
<body id="beranda">
<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-box">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div>
                <div class="brand-name">TitipKirim</div>
                <div class="brand-sub">Titip Barang Lewat Perjalanan</div>
            </div>
        </a>
        <nav class="nav-menu">
            <a href="#beranda" class="nav-link active">&#8962; Beranda</a>
            <a href="#tentang" class="nav-link">&#9432; Tentang</a>
            <a href="#fitur" class="nav-link">&#10022; Fitur</a>
            <a href="#panduan" class="nav-link">&#128214; Panduan</a>
            <a href="#kontak" class="nav-link">&#9993; Kontak</a>
        </nav>
        <div class="auth-group">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-daftar">Dashboard &rarr;</a>
            @else
                <a href="{{ route('login') }}" class="btn-masuk">&#128100; Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-daftar">&#10148; Daftar Sekarang</a>
                @endif
            @endauth
        </div>
    </div>
</header>
<section class="hero-wrap">
    <div class="hero-sky-fade"></div>
    <img src="{{ asset('images/hero-traveler.jpg') }}" alt="Ilustrasi Traveler TitipKirim" class="hero-char-img">
    <div class="hero-wave-left"></div>
    <div class="hero-wave-right"></div>
    <div class="dots-grid"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <div class="hero-inner">
        <div>
            <div class="hero-badge">&#10148; Solusi Praktis Kirim Barang</div>
            <h1 class="hero-h1">TitipKirim<br>Titip Barang Lewat<br><span class="line-blue">Perjalanan</span></h1>
            <p class="hero-desc">TitipKirim menghubungkan pengirim barang dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
            <div class="hero-cta">
                <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="cta-primary">&#10148; Mulai Kirim Sekarang &rarr;</a>
                <a href="#panduan" class="cta-secondary">&#9654; Lihat Cara Kerja</a>
            </div>
        </div>
        <div class="center-spacer"></div>
        <aside class="side-card">
            <div class="side-card-head">
                <div class="side-card-head-ico">&#10148;</div>
                <div>
                    <h2>Kenapa Memilih TitipKirim?</h2>
                    <p>Keuntungan untuk pengirim maupun traveler</p>
                </div>
            </div>
            <div class="side-card-body">
                <div class="benefit-row"><div class="benefit-badge" style="background:#fef3c7;color:#f59e0b;">&#9889;</div><div><h3>Rute Fleksibel</h3><p>Jadwal keberangkatan setiap hari.</p></div></div>
                <div class="benefit-row"><div class="benefit-badge" style="background:#dcfce7;color:#16a34a;">&#10004;</div><div><h3>Tarif Terjangkau</h3><p>Biaya dihitung jelas per kilogram.</p></div></div>
                <div class="benefit-row"><div class="benefit-badge" style="background:#ffedd5;color:#ea580c;">&#129309;</div><div><h3>Aman &amp; Terpercaya</h3><p>Barang lebih aman sampai tujuan.</p></div></div>
                <div class="benefit-row"><div class="benefit-badge" style="background:#dbeafe;color:#2563eb;">&#9200;</div><div><h3>Proses Cepat</h3><p>Pengiriman lebih mudah dan efisien.</p></div></div>
            </div>
        </aside>
    </div>
</section>
<section id="fitur" class="bottom-strip">
    <div class="bottom-inner">
        <div class="strip-item"><div class="strip-ico">&#128666;</div><div><h4>Hemat Biaya</h4><p>Lebih terjangkau</p></div></div>
        <div class="strip-item"><div class="strip-ico" style="background:#dcfce7;color:#16a34a;">&#128737;</div><div><h4>Aman &amp; Terpercaya</h4><p>Barang sampai aman</p></div></div>
        <div class="strip-item"><div class="strip-ico">&#127911;</div><div><h4>Layanan Support</h4><p>Siap membantu Anda</p></div></div>
        <div class="strip-item"><div class="strip-ico" style="background:#fef3c7;color:#d97706;">&#127873;</div><div><h4>Harga Bersahabat</h4><p>Untuk semua kalangan</p></div></div>
    </div>
</section>
</body>
</html>