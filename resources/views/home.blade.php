<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#ffffff;color:#0f172a;overflow-x:hidden}

        /* Navbar */
        .topbar{background:#ffffff;border-bottom:1px solid #e5eefb;position:sticky;top:0;z-index:50;box-shadow:0 2px 12px rgba(15,23,42,.04)}
        .topbar-inner{max-width:1440px;margin:0 auto;padding:.52rem 1.75rem;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.7rem;text-decoration:none}
        .brand-box{width:42px;height:42px;border-radius:11px;background:linear-gradient(145deg,#2563eb 0%,#1e40af 100%);display:flex;align-items:center;justify-content:center;color:#facc15;box-shadow:0 6px 14px rgba(37,99,235,.22)}
        .brand-name{font-size:1.42rem;font-weight:900;color:#091736;line-height:1.05;letter-spacing:-.03em}
        .brand-sub{font-size:.68rem;color:#475569;font-weight:600;margin-top:1px}

        .nav-menu{display:flex;align-items:center;gap:.4rem}
        .nav-link{display:inline-flex;align-items:center;gap:.42rem;padding:.48rem 1rem;border-radius:9999px;font-size:.83rem;font-weight:700;color:#1e293b;text-decoration:none;transition:.2s}
        .nav-link:hover{background:#eff6ff;color:#1d4ed8}
        .nav-link.active{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;box-shadow:0 5px 14px rgba(37,99,235,.3)}

        .auth-group{display:flex;align-items:center;gap:.65rem}
        .btn-masuk{display:inline-flex;align-items:center;gap:.42rem;padding:.48rem 1.15rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1.5px solid #cbd5e1;font-size:.83rem;font-weight:700;text-decoration:none}
        .btn-daftar{display:inline-flex;align-items:center;gap:.42rem;padding:.5rem 1.25rem;border-radius:9999px;background:linear-gradient(135deg,#1e40af 0%,#091736 100%);color:#ffffff;font-size:.83rem;font-weight:700;text-decoration:none;box-shadow:0 5px 14px rgba(9,23,54,.2)}

        /* Hero Section */
        .hero-wrap{
            position:relative;
            background:linear-gradient(180deg,#5ba4f5 0%,#9ecbf9 35%,#d8ebff 72%,#eef6ff 100%);
            min-height:470px;
            display:flex;
            align-items:center;
            padding:1.3rem 1.75rem 2.3rem;
            overflow:hidden;
        }
        .hero-bg-img{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:62% center;
            pointer-events:none;
            z-index:1;
        }
        .hero-left-fade{
            position:absolute;
            inset:0;
            background:linear-gradient(90deg,rgba(241,247,255,.97) 0%,rgba(241,247,255,.88) 31%,rgba(241,247,255,.32) 50%,rgba(241,247,255,0) 68%);
            pointer-events:none;
            z-index:2;
        }
        .dots-grid{
            position:absolute;
            top:18px;
            right:20px;
            display:grid;
            grid-template-columns:repeat(3,6px);
            gap:6px;
            opacity:.95;
            pointer-events:none;
            z-index:4;
        }
        .dots-grid span{width:6px;height:6px;border-radius:50%;background:#ffffff;box-shadow:0 1px 3px rgba(15,23,42,.12)}

        .hero-waves-svg{
            position:absolute;
            left:0;
            right:0;
            bottom:0;
            width:100%;
            height:96px;
            pointer-events:none;
            z-index:4;
        }

        .hero-inner{
            max-width:1440px;
            width:100%;
            margin:0 auto;
            display:grid;
            grid-template-columns:450px 1fr 312px;
            align-items:center;
            gap:1rem;
            position:relative;
            z-index:5;
        }

        .hero-badge{
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            padding:.38rem .95rem;
            background:#e2efff;
            color:#1e3a8a;
            border:1px solid #bfd7fe;
            border-radius:9999px;
            font-size:.76rem;
            font-weight:700;
            margin-bottom:.65rem;
            box-shadow:0 2px 8px rgba(37,99,235,.08);
        }
        .hero-h1{
            font-size:3.15rem;
            font-weight:900;
            line-height:.98;
            color:#081636;
            letter-spacing:-.04em;
            margin-bottom:.78rem;
        }
        .hero-h1 .line-blue{
            color:#1d63ed;
            position:relative;
            display:inline-block;
            font-style:italic;
        }
        .hero-h1 .line-blue::after{
            content:'';
            position:absolute;
            left:-4px;
            bottom:-9px;
            width:106%;
            height:10px;
            border-bottom:4.5px solid #f59e0b;
            border-radius:0 0 65% 35%;
            transform:rotate(-2deg);
        }
        .hero-desc{
            font-size:.86rem;
            line-height:1.5;
            color:#1e293b;
            font-weight:500;
            margin-bottom:1.15rem;
            max-width:415px;
        }
        .hero-cta{display:flex;flex-wrap:wrap;align-items:center;gap:.7rem}
        .cta-primary{
            display:inline-flex;
            align-items:center;
            gap:.48rem;
            padding:.74rem 1.35rem;
            border-radius:9999px;
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            font-size:.84rem;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 10px 20px rgba(29,78,216,.32);
        }
        .cta-secondary{
            display:inline-flex;
            align-items:center;
            gap:.48rem;
            padding:.74rem 1.2rem;
            border-radius:9999px;
            background:#ffffff;
            color:#0f172a;
            border:1.5px solid #cbd5e1;
            font-size:.84rem;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 5px 14px rgba(15,23,42,.08);
        }

        .center-spacer{min-height:360px}

        /* Right Feature Card */
        .side-card{
            background:rgba(255,255,255,.94);
            backdrop-filter:blur(12px);
            border:1.5px solid rgba(255,255,255,.95);
            border-radius:1.3rem;
            overflow:hidden;
            box-shadow:0 18px 38px rgba(15,23,42,.2);
            width:100%;
        }
        .side-card-head{
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            padding:.85rem 1.05rem;
            display:flex;
            align-items:center;
            gap:.7rem;
            border-bottom-left-radius:1.2rem;
            border-bottom-right-radius:1.2rem;
        }
        .side-card-head-ico{
            width:32px;
            height:32px;
            border-radius:50%;
            background:rgba(255,255,255,.22);
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .side-card-head h2{font-size:.92rem;font-weight:800;line-height:1.15}
        .side-card-head p{font-size:.65rem;opacity:.92;margin-top:.1rem}
        .side-card-body{padding:.72rem .85rem;display:flex;flex-direction:column;gap:.5rem}
        .benefit-row{
            display:flex;
            align-items:center;
            gap:.68rem;
            padding:.5rem .7rem;
            background:#ffffff;
            border:1px solid #e2e8f0;
            border-radius:.85rem;
            box-shadow:0 2px 7px rgba(15,23,42,.04);
        }
        .benefit-badge{
            width:34px;
            height:34px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .benefit-row h3{font-size:.81rem;font-weight:800;color:#0f172a;line-height:1.15}
        .benefit-row p{font-size:.66rem;color:#475569;line-height:1.22;margin-top:.08rem}

        /* Bottom Feature Strip */
        .bottom-strip{
            background:linear-gradient(180deg,#ffffff 0%,#f4f8ff 100%);
            padding:.82rem 1.75rem;
            position:relative;
            z-index:6;
        }
        .bottom-inner{
            max-width:1440px;
            margin:0 auto;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:.5rem;
        }
        .strip-item{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:.7rem;
            padding:.15rem .75rem;
            border-right:1px solid #dbe4f0;
        }
        .strip-item:last-child{border-right:none}
        .strip-ico{
            width:38px;
            height:38px;
            border-radius:10px;
            background:#eff6ff;
            color:#1d63ed;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .strip-item h4{font-size:.84rem;font-weight:800;color:#0f172a}
        .strip-item p{font-size:.7rem;color:#475569;margin-top:1px}

        @media(max-width:1120px){
            .hero-inner{grid-template-columns:1fr}
            .center-spacer{min-height:220px}
            .bottom-inner{grid-template-columns:repeat(2,1fr)}
            .strip-item{border-right:none;justify-content:flex-start}
        }
        @media(max-width:768px){
            .nav-menu{display:none}
            .hero-h1{font-size:2.2rem}
            .bottom-inner{grid-template-columns:1fr}
        }
    </style>
</head>
<body id="beranda">
<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div>
                <div class="brand-name">TitipKirim</div>
                <div class="brand-sub">Titip Barang Lewat Perjalanan</div>
            </div>
        </a>
        <nav class="nav-menu">
            <a href="#beranda" class="nav-link active">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Beranda
            </a>
            <a href="#tentang" class="nav-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                Tentang
            </a>
            <a href="#fitur" class="nav-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                Fitur
            </a>
            <a href="#panduan" class="nav-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                Panduan
            </a>
            <a href="#kontak" class="nav-link">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Kontak
            </a>
        </nav>
        <div class="auth-group">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-daftar">Dashboard &rarr;</a>
            @else
                <a href="{{ route('login') }}" class="btn-masuk">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Masuk
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-daftar">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Daftar Sekarang
                    </a>
                @endif
            @endauth
        </div>
    </div>
</header>

<section class="hero-wrap">
    <img src="{{ asset('images/hero-traveler.jpg') }}" alt="Ilustrasi Traveler TitipKirim" class="hero-bg-img">
    <div class="hero-left-fade"></div>
    <div class="dots-grid"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>

    <svg class="hero-waves-svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path d="M0,74 C210,118 420,108 690,82 C960,56 1210,72 1440,56 L1440,120 L0,120 Z" fill="#ffffff" fill-opacity="0.96"/>
        <path d="M0,82 C190,120 380,104 560,84 L560,120 L0,120 Z" fill="#2563eb"/>
        <path d="M980,120 C1160,90 1310,76 1440,68 L1440,120 Z" fill="#f59e0b"/>
        <path d="M1130,120 C1255,102 1360,94 1440,90 L1440,120 Z" fill="#1e40af"/>
    </svg>

    <div class="hero-inner">
        <div>
            <div class="hero-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                Solusi Praktis Kirim Barang
            </div>
            <h1 class="hero-h1">TitipKirim<br>Titip Barang Lewat<br><span class="line-blue">Perjalanan</span></h1>
            <p class="hero-desc">TitipKirim menghubungkan pengirim barang dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
            <div class="hero-cta">
                <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="cta-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Mulai Kirim Sekarang &rarr;
                </a>
                <a href="#panduan" class="cta-secondary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    Lihat Cara Kerja
                </a>
            </div>
        </div>

        <div class="center-spacer"></div>

        <aside class="side-card">
            <div class="side-card-head">
                <div class="side-card-head-ico">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </div>
                <div>
                    <h2>Kenapa Memilih TitipKirim?</h2>
                    <p>Keuntungan untuk pengirim maupun traveler</p>
                </div>
            </div>
            <div class="side-card-body">
                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#fef3c7;color:#f59e0b;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <div>
                        <h3>Rute Fleksibel</h3>
                        <p>Jadwal keberangkatan setiap hari.</p>
                    </div>
                </div>
                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#dcfce7;color:#16a34a;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div>
                        <h3>Tarif Terjangkau</h3>
                        <p>Biaya dihitung jelas per kilogram.</p>
                    </div>
                </div>
                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#ffedd5;color:#ea580c;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 0C1.46 6.7 1.33 10.28 4 13l8 8 8-8c2.67-2.72 2.54-6.3.42-8.42z"/></svg>
                    </div>
                    <div>
                        <h3>Aman &amp; Terpercaya</h3>
                        <p>Barang lebih aman sampai tujuan.</p>
                    </div>
                </div>
                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#dbeafe;color:#2563eb;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <h3>Proses Cepat</h3>
                        <p>Pengiriman lebih mudah dan efisien.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</section>

<section id="fitur" class="bottom-strip">
    <div class="bottom-inner">
        <div class="strip-item">
            <div class="strip-ico">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div><h4>Hemat Biaya</h4><p>Lebih terjangkau</p></div>
        </div>
        <div class="strip-item">
            <div class="strip-ico" style="background:#dcfce7;color:#16a34a;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div><h4>Aman &amp; Terpercaya</h4><p>Barang sampai aman</p></div>
        </div>
        <div class="strip-item">
            <div class="strip-ico">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            </div>
            <div><h4>Layanan Support</h4><p>Siap membantu Anda</p></div>
        </div>
        <div class="strip-item">
            <div class="strip-ico" style="background:#fef3c7;color:#d97706;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
            </div>
            <div><h4>Harga Bersahabat</h4><p>Untuk semua kalangan</p></div>
        </div>
    </div>
</section>
</body>
</html>