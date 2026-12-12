<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#e8f1fc;color:#0f172a;overflow-x:hidden}

        /* Navbar */
        .topbar{background:#ffffff;border-bottom:1px solid #e2e8f0;position:sticky;top:0;z-index:50}
        .topbar-inner{max-width:1280px;margin:0 auto;padding:.75rem 1.75rem;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.7rem;text-decoration:none}
        .brand-box{width:42px;height:42px;border-radius:11px;background:linear-gradient(135deg,#1d63ed 0%,#1e40af 100%);display:flex;align-items:center;justify-content:center;color:#facc15;box-shadow:0 6px 14px rgba(29,99,237,.22)}
        .brand-name{font-size:1.3rem;font-weight:800;color:#0b1e46;line-height:1.05;letter-spacing:-.02em}
        .brand-sub{font-size:.7rem;color:#475569;font-weight:500}

        .nav-menu{display:flex;align-items:center;gap:.35rem}
        .nav-link{display:inline-flex;align-items:center;gap:.4rem;padding:.48rem .9rem;border-radius:9999px;font-size:.82rem;font-weight:700;color:#1e293b;text-decoration:none;transition:.2s}
        .nav-link:hover{background:#f1f5f9;color:#1d63ed}
        .nav-link.active{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;box-shadow:0 6px 14px rgba(37,99,235,.28)}

        .auth-group{display:flex;align-items:center;gap:.55rem}
        .btn-masuk{display:inline-flex;align-items:center;gap:.4rem;padding:.48rem 1rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;font-size:.82rem;font-weight:700;text-decoration:none;transition:.2s}
        .btn-masuk:hover{background:#f8fafc;border-color:#94a3b8}
        .btn-daftar{display:inline-flex;align-items:center;gap:.4rem;padding:.5rem 1.15rem;border-radius:9999px;background:linear-gradient(135deg,#1e40af 0%,#0f172a 100%);color:#ffffff;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 6px 14px rgba(15,23,42,.22);transition:.2s}
        .btn-daftar:hover{transform:translateY(-1px)}

        /* Hero Banner */
        .hero-wrap{position:relative;background:linear-gradient(115deg,#eef5ff 0%,#dbeafe 42%,#60a5fa 78%,#1d63ed 100%);padding:1.8rem 1.75rem 2.2rem;overflow:hidden}
        .hero-wave-top{position:absolute;top:0;right:0;width:44%;height:120px;background:linear-gradient(135deg,#3b82f6 0%,#1d4ed8 100%);clip-path:polygon(18% 0,100% 0,100% 100%,0 15%);opacity:.45;pointer-events:none}
        .hero-wave-left{position:absolute;bottom:0;left:0;width:280px;height:95px;background:linear-gradient(90deg,#1d63ed 0%,#3b82f6 100%);clip-path:ellipse(75% 85% at 20% 100%);opacity:.85;pointer-events:none}
        .hero-wave-right{position:absolute;bottom:0;right:0;width:360px;height:110px;background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);clip-path:ellipse(78% 85% at 85% 100%);opacity:.9;pointer-events:none}
        .dots-grid{position:absolute;top:24px;right:24px;display:grid;grid-template-columns:repeat(3,6px);gap:7px;opacity:.45;pointer-events:none}
        .dots-grid span{width:6px;height:6px;border-radius:50%;background:#ffffff}

        .hero-inner{max-width:1280px;margin:0 auto;display:grid;grid-template-columns:1.08fr 1fr .88fr;align-items:center;gap:1.5rem;position:relative;z-index:2}

        /* Kolom Kiri */
        .hero-badge{display:inline-flex;align-items:center;gap:.45rem;padding:.42rem .95rem;background:#dbeafe;color:#1e3a8a;border:1px solid #bfdbfe;border-radius:9999px;font-size:.78rem;font-weight:700;margin-bottom:.9rem}
        .hero-h1{font-size:2.65rem;font-weight:800;line-height:1.08;color:#0b1936;letter-spacing:-.03em;margin-bottom:.95rem}
        .hero-h1 .line-blue{color:#1d63ed;position:relative;display:inline-block}
        .hero-h1 .line-blue::after{content:'';position:absolute;left:-2px;bottom:-5px;width:105%;height:6px;background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);border-radius:9999px;transform:rotate(-1.5deg)}
        .hero-desc{font-size:.9rem;line-height:1.58;color:#1e293b;margin-bottom:1.4rem;max-width:450px}
        .hero-cta{display:flex;flex-wrap:wrap;align-items:center;gap:.75rem}
        .cta-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.78rem 1.35rem;border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;font-size:.85rem;font-weight:700;text-decoration:none;box-shadow:0 10px 20px rgba(29,78,216,.3);transition:.2s}
        .cta-primary:hover{transform:translateY(-2px)}
        .cta-secondary{display:inline-flex;align-items:center;gap:.45rem;padding:.78rem 1.2rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;font-size:.85rem;font-weight:700;text-decoration:none;box-shadow:0 6px 14px rgba(15,23,42,.07);transition:.2s}
        .cta-secondary:hover{background:#f8fafc;transform:translateY(-2px)}

        /* Kolom Tengah (Ilustrasi Perjalanan & Traveler) */
        .visual-stage{position:relative;display:flex;align-items:flex-end;justify-content:center;min-height:360px}
        .visual-stage svg{width:100%;max-width:520px;height:auto;filter:drop-shadow(0 14px 24px rgba(15,23,42,.12))}

        /* Kartu Kanan: Kenapa Memilih TitipKirim? */
        .side-card{background:rgba(255,255,255,.94);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.95);border-radius:1.25rem;overflow:hidden;box-shadow:0 18px 36px rgba(15,23,42,.14)}
        .side-card-head{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;padding:.9rem 1.15rem;display:flex;align-items:center;gap:.65rem}
        .side-card-head-ico{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .side-card-head h2{font-size:.92rem;font-weight:800;line-height:1.15}
        .side-card-head p{font-size:.68rem;opacity:.9}
        .side-card-body{padding:.85rem 1rem;display:flex;flex-direction:column;gap:.62rem}
        .benefit-row{display:flex;align-items:center;gap:.7rem;padding:.55rem .65rem;background:#f8fafc;border:1px solid #eef2f6;border-radius:.8rem}
        .benefit-badge{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .benefit-row h3{font-size:.8rem;font-weight:800;color:#0f172a;line-height:1.2}
        .benefit-row p{font-size:.68rem;color:#64748b;line-height:1.3}

        /* Bar Keunggulan Bawah */
        .bottom-strip{background:linear-gradient(180deg,#f8fbff 0%,#e2eeff 100%);border-top:1px solid #ffffff;padding:.95rem 1.75rem}
        .bottom-inner{max-width:1280px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:1rem}
        .strip-item{display:flex;align-items:center;justify-content:center;gap:.75rem;padding:.35rem .75rem;border-right:1px solid #cbd5e1}
        .strip-item:last-child{border-right:none}
        .strip-ico{width:38px;height:38px;border-radius:10px;background:#dbeafe;color:#1d63ed;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .strip-item h4{font-size:.84rem;font-weight:800;color:#0f172a}
        .strip-item p{font-size:.7rem;color:#64748b}

        /* Bagian Informasi Singkat di Bawah (opsional saat klik menu Tentang/Fitur/Panduan/Kontak) */
        .info-band{max-width:1280px;margin:1.75rem auto 2.5rem;padding:0 1.75rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1.15rem}
        .info-box{background:#ffffff;border:1px solid #dbeafe;border-radius:1.1rem;padding:1.25rem;box-shadow:0 8px 20px rgba(15,23,42,.04)}
        .info-box h3{font-size:.95rem;font-weight:800;color:#0b1936;margin-bottom:.4rem}
        .info-box p{font-size:.8rem;color:#475569;line-height:1.55}

        @media(max-width:1080px){
            .hero-inner{grid-template-columns:1fr}
            .visual-stage{min-height:260px}
            .bottom-inner{grid-template-columns:repeat(2,1fr)}
            .strip-item{border-right:none;justify-content:flex-start}
            .info-band{grid-template-columns:1fr}
        }
        @media(max-width:768px){
            .nav-menu{display:none}
            .hero-h1{font-size:2rem}
            .bottom-inner{grid-template-columns:1fr}
        }
    </style>
</head>
<body id="beranda">

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div>
                <div class="brand-name">TitipKirim</div>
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
                    <a href="{{ route('register') }}" class="btn-daftar">Daftar Sekarang</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<section class="hero-wrap">
    <div class="hero-wave-top"></div>
    <div class="hero-wave-left"></div>
    <div class="hero-wave-right"></div>
    <div class="dots-grid">
        <span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span>
    </div>

    <div class="hero-inner">
        <div>
            <div class="hero-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                <span>Solusi Praktis Kirim Barang</span>
            </div>

            <h1 class="hero-h1">
                TitipKirim<br>
                Titip Barang Lewat<br>
                <span class="line-blue">Perjalanan</span>
            </h1>

            <p class="hero-desc">
                TitipKirim menghubungkan pengirim barang dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.
            </p>

            <div class="hero-cta">
                <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="cta-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    <span>Mulai Kirim Sekarang &rarr;</span>
                </a>
                <a href="#panduan" class="cta-secondary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10" opacity=".15"/><polygon points="10 8 16 12 10 16 10 8" fill="#0f172a"/></svg>
                    <span>Lihat Cara Kerja</span>
                </a>
            </div>
        </div>

        <div class="visual-stage">
            <svg viewBox="0 0 540 370" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="skyFade" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity=".55"/>
                        <stop offset="100%" stop-color="#bfdbfe" stop-opacity=".2"/>
                    </linearGradient>
                    <linearGradient id="boxGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#e5b16c"/>
                        <stop offset="100%" stop-color="#b87d3b"/>
                    </linearGradient>
                </defs>
                <!-- Awan & Pesawat -->
                <ellipse cx="140" cy="70" rx="58" ry="18" fill="#ffffff" opacity=".8"/>
                <ellipse cx="380" cy="52" rx="70" ry="20" fill="#ffffff" opacity=".75"/>
                <g transform="translate(220, 28) rotate(-14)">
                    <path d="M0,18 L52,10 L74,2 L79,6 L62,16 L84,21 L90,17 L94,20 L82,28 L58,26 L36,38 L30,35 L42,24 L12,23 L4,29 L0,26 L6,20 Z" fill="#ffffff" stroke="#cbd5e1" stroke-width="1"/>
                    <path d="M22,15 L55,10 L62,15 L25,19 Z" fill="#1d63ed"/>
                </g>
                <!-- Terminal & Bus -->
                <path d="M25,215 L145,175 L230,205 L230,275 L25,275 Z" fill="#cbd5e1" opacity=".75"/>
                <rect x="42" y="212" width="175" height="62" rx="6" fill="#f1f5f9" opacity=".9"/>
                <!-- Bus Antar Kota -->
                <g transform="translate(88, 205)">
                    <rect x="0" y="10" width="132" height="56" rx="10" fill="#ffffff" stroke="#94a3b8" stroke-width="1.2"/>
                    <rect x="0" y="42" width="132" height="10" fill="#1d63ed"/>
                    <rect x="10" y="16" width="24" height="18" rx="3" fill="#334155"/>
                    <rect x="38" y="16" width="24" height="18" rx="3" fill="#334155"/>
                    <rect x="66" y="16" width="24" height="18" rx="3" fill="#334155"/>
                    <rect x="94" y="16" width="28" height="18" rx="3" fill="#334155"/>
                    <circle cx="28" cy="66" r="11" fill="#1e293b"/><circle cx="28" cy="66" r="5" fill="#e2e8f0"/>
                    <circle cx="104" cy="66" r="11" fill="#1e293b"/><circle cx="104" cy="66" r="5" fill="#e2e8f0"/>
                </g>
                <!-- Jalan -->
                <polygon points="0,332 540,265 540,370 0,370" fill="#64748b"/>
                <polygon points="0,332 540,265 540,275 0,345" fill="#94a3b8"/>
                <line x1="15" y1="342" x2="525" y2="275" stroke="#ffffff" stroke-width="4" stroke-dasharray="22,18"/>
                <!-- Karakter Traveler Membawa Paket -->
                <g transform="translate(235, 38)">
                    <!-- Ransel -->
                    <rect x="12" y="88" width="46" height="82" rx="16" fill="#1e293b"/>
                    <!-- Badan Hoodie Biru -->
                    <path d="M52,92 C52,76 126,76 126,92 L136,235 L42,235 Z" fill="#1d4ed8"/>
                    <path d="M89,84 L89,235" stroke="#1e3a8a" stroke-width="2.5"/>
                    <!-- Kepala & Rambut -->
                    <ellipse cx="89" cy="54" rx="31" ry="35" fill="#fde2c4"/>
                    <path d="M56,48 C56,16 122,16 122,48 C118,32 106,25 94,30 C86,20 72,22 64,34 Z" fill="#0f172a"/>
                    <!-- Wajah Tersenyum & Mengedip -->
                    <path d="M72,52 Q78,48 84,52" fill="none" stroke="#0f172a" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="101" cy="52" r="3" fill="#0f172a"/>
                    <path d="M80,66 Q89,75 98,66" fill="none" stroke="#991b1b" stroke-width="2.5" stroke-linecap="round"/>
                    <!-- Tangan Jempol -->
                    <path d="M124,118 L152,82 C157,75 166,79 163,88 L144,126 Z" fill="#fde2c4"/>
                    <!-- Kardus TitipKirim -->
                    <g transform="translate(52, 134)">
                        <polygon points="10,12 68,0 116,16 58,30" fill="#ecc084"/>
                        <polygon points="10,12 58,30 58,86 10,66" fill="url(#boxGrad)"/>
                        <polygon points="58,30 116,16 116,72 58,86" fill="#c78b46"/>
                        <!-- Logo Kotak & Tulisan TitipKirim -->
                        <polygon points="87,28 100,24 100,37 87,41" fill="none" stroke="#0f172a" stroke-width="2"/>
                        <text x="87" y="55" font-family="Plus Jakarta Sans, sans-serif" font-size="11" font-weight="800" fill="#0f172a" text-anchor="middle">TitipKirim</text>
                    </g>
                </g>
            </svg>
        </div>

        <aside class="side-card">
            <div class="side-card-head">
                <div class="side-card-head-ico">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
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
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 13l-3-3 1.4-1.4 1.6 1.6 4.6-4.6L18 8l-7 6z"/></svg>
                    </div>
                    <div>
                        <h3>Tarif Terjangkau</h3>
                        <p>Biaya dihitung jelas per kilogram.</p>
                    </div>
                </div>

                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#ffedd5;color:#ea580c;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 17l-3 3a2.12 2.12 0 0 1-3-3l3-3"/><path d="M16 7l3-3a2.12 2.12 0 0 1 3 3l-3 3"/><path d="M8 14l4 4"/><path d="M12 10l4 4"/></svg>
                    </div>
                    <div>
                        <h3>Aman &amp; Terpercaya</h3>
                        <p>Barang lebih aman sampai tujuan.</p>
                    </div>
                </div>

                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#dbeafe;color:#2563eb;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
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
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div>
                <h4>Hemat Biaya</h4>
                <p>Lebih terjangkau</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-ico" style="background:#dcfce7;color:#16a34a;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 13l-3-3 1.4-1.4 1.6 1.6 4.6-4.6L18 8l-7 6z"/></svg>
            </div>
            <div>
                <h4>Aman &amp; Terpercaya</h4>
                <p>Barang sampai aman</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-ico">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            </div>
            <div>
                <h4>Layanan Support</h4>
                <p>Siap membantu Anda</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-ico" style="background:#fef3c7;color:#d97706;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
            </div>
            <div>
                <h4>Harga Bersahabat</h4>
                <p>Untuk semua kalangan</p>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="info-band">
    <div class="info-box">
        <h3>Tentang TitipKirim</h3>
        <p>Platform penghubung antara pengirim paket dan traveler antar kota agar ruang bagasi perjalanan dimanfaatkan secara aman, cepat, dan ekonomis.</p>
    </div>
    <div id="panduan" class="info-box">
        <h3>Panduan Pengiriman</h3>
        <p>Pilih rute perjalanan yang sesuai, sepakati berat dan tarif transparan, serahkan barang kepada traveler, lalu pantau status hingga tiba di tujuan.</p>
    </div>
    <div id="kontak" class="info-box">
        <h3>Kontak &amp; Bantuan</h3>
        <p>Butuh bantuan terkait rute atau pengiriman barang? Masuk ke akun Anda atau hubungi tim dukungan TitipKirim.</p>
    </div>
</section>

</body>
</html>