<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#eef5ff;color:#0f172a;overflow-x:hidden}

        /* Navbar Putih Atas */
        .topbar{background:#ffffff;border-bottom:1px solid #e2e8f0;position:sticky;top:0;z-index:50;box-shadow:0 2px 8px rgba(15,23,42,.04)}
        .topbar-inner{max-width:1360px;margin:0 auto;padding:.58rem 1.75rem;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.65rem;text-decoration:none}
        .brand-box{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#1d63ed 0%,#1e40af 100%);display:flex;align-items:center;justify-content:center;color:#facc15;box-shadow:0 4px 12px rgba(29,99,237,.2)}
        .brand-name{font-size:1.25rem;font-weight:900;color:#0b1e46;line-height:1.05;letter-spacing:-.02em}
        .brand-sub{font-size:.66rem;color:#475569;font-weight:500}

        .nav-menu{display:flex;align-items:center;gap:.25rem}
        .nav-link{display:inline-flex;align-items:center;gap:.38rem;padding:.42rem .85rem;border-radius:9999px;font-size:.8rem;font-weight:700;color:#1e293b;text-decoration:none;transition:.2s}
        .nav-link:hover{background:#f1f5f9;color:#1d63ed}
        .nav-link.active{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;box-shadow:0 5px 12px rgba(37,99,235,.25)}

        .auth-group{display:flex;align-items:center;gap:.5rem}
        .btn-masuk{display:inline-flex;align-items:center;gap:.38rem;padding:.44rem .95rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;font-size:.8rem;font-weight:700;text-decoration:none;transition:.2s}
        .btn-masuk:hover{background:#f8fafc;border-color:#94a3b8}
        .btn-daftar{display:inline-flex;align-items:center;gap:.38rem;padding:.46rem 1.1rem;border-radius:9999px;background:linear-gradient(135deg,#1e40af 0%,#0f172a 100%);color:#ffffff;font-size:.8rem;font-weight:700;text-decoration:none;box-shadow:0 5px 12px rgba(15,23,42,.2);transition:.2s}
        .btn-daftar:hover{transform:translateY(-1px)}

        /* Hero Banner Full Ilustrasi */
        .hero-wrap{
            position:relative;
            background-color:#cde2ff;
            background-image:
                linear-gradient(90deg, rgba(239,246,255,0.97) 0%, rgba(232,243,255,0.88) 33%, rgba(219,234,254,0.12) 55%, rgba(29,99,237,0.18) 100%),
                url('{{ asset("images/hero-traveler.jpg") }}');
            background-size:auto 100%;
            background-position:53% center;
            background-repeat:no-repeat;
            padding:1.35rem 1.75rem 1.65rem;
            min-height:430px;
            display:flex;
            align-items:center;
            overflow:hidden;
        }
        .hero-wave-left{position:absolute;bottom:0;left:0;width:270px;height:75px;background:linear-gradient(90deg,#1d63ed 0%,#3b82f6 100%);clip-path:ellipse(75% 85% at 20% 100%);opacity:.9;pointer-events:none;z-index:1}
        .hero-wave-right{position:absolute;bottom:0;right:0;width:340px;height:85px;background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);clip-path:ellipse(78% 85% at 85% 100%);opacity:.92;pointer-events:none;z-index:1}
        .dots-grid{position:absolute;top:18px;right:20px;display:grid;grid-template-columns:repeat(3,6px);gap:6px;opacity:.7;pointer-events:none;z-index:2}
        .dots-grid span{width:6px;height:6px;border-radius:50%;background:#ffffff}

        .hero-inner{
            max-width:1360px;
            width:100%;
            margin:0 auto;
            display:grid;
            grid-template-columns:370px 1fr 278px;
            align-items:center;
            gap:1rem;
            position:relative;
            z-index:3;
        }

        /* Kolom Kiri */
        .hero-badge{display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .88rem;background:#dbeafe;color:#1e3a8a;border:1px solid #bfdbfe;border-radius:9999px;font-size:.74rem;font-weight:700;margin-bottom:.7rem}
        .hero-h1{font-size:2.35rem;font-weight:900;line-height:1.06;color:#0b1936;letter-spacing:-.03em;margin-bottom:.75rem;text-shadow:0 2px 10px rgba(255,255,255,.8)}
        .hero-h1 .line-blue{color:#1d63ed;position:relative;display:inline-block}
        .hero-h1 .line-blue::after{content:'';position:absolute;left:-3px;bottom:-5px;width:106%;height:6px;background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);border-radius:9999px;transform:rotate(-1.8deg);box-shadow:0 2px 6px rgba(245,158,11,.35)}
        .hero-desc{font-size:.84rem;line-height:1.52;color:#1e293b;font-weight:500;margin-bottom:1.15rem;max-width:395px;text-shadow:0 1px 6px rgba(255,255,255,.85)}
        .hero-cta{display:flex;flex-wrap:wrap;align-items:center;gap:.65rem}
        .cta-primary{display:inline-flex;align-items:center;gap:.45rem;padding:.68rem 1.2rem;border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;font-size:.8rem;font-weight:700;text-decoration:none;box-shadow:0 8px 18px rgba(29,78,216,.32);transition:.2s}
        .cta-primary:hover{transform:translateY(-1px)}
        .cta-secondary{display:inline-flex;align-items:center;gap:.4rem;padding:.68rem 1.05rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;font-size:.8rem;font-weight:700;text-decoration:none;box-shadow:0 5px 12px rgba(15,23,42,.08);transition:.2s}
        .cta-secondary:hover{background:#f8fafc}

        /* Kolom Tengah Kosong agar Karakter & Kardus Terlihat Utuh */
        .center-clear{min-height:330px}

        /* Kartu Kanan: Kenapa Memilih TitipKirim? */
        .side-card{background:rgba(255,255,255,.95);backdrop-filter:blur(10px);border:1px solid #ffffff;border-radius:1.15rem;overflow:hidden;box-shadow:0 16px 32px rgba(15,23,42,.16);width:100%}
        .side-card-head{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;padding:.72rem 1rem;display:flex;align-items:center;gap:.6rem}
        .side-card-head-ico{width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .side-card-head h2{font-size:.86rem;font-weight:800;line-height:1.15}
        .side-card-head p{font-size:.63rem;opacity:.92}
        .side-card-body{padding:.68rem .85rem;display:flex;flex-direction:column;gap:.48rem}
        .benefit-row{display:flex;align-items:center;gap:.62rem;padding:.48rem .64rem;background:#ffffff;border:1px solid #e2e8f0;border-radius:.75rem;box-shadow:0 2px 6px rgba(15,23,42,.03);transition:.18s}.benefit-row:hover{border-color:#bfdbfe;transform:translateX(2px)}
        .benefit-badge{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .benefit-row h3{font-size:.77rem;font-weight:800;color:#0f172a;line-height:1.15}
        .benefit-row p{font-size:.64rem;color:#475569;line-height:1.25}

        /* Bar Keunggulan Bawah */
        .bottom-strip{background:linear-gradient(180deg,#f8fbff 0%,#e2eeff 100%);border-top:1px solid #ffffff;padding:.72rem 1.75rem}
        .bottom-inner{max-width:1360px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem}
        .strip-item{display:flex;align-items:center;justify-content:center;gap:.65rem;padding:.2rem .65rem;border-right:1px solid #cbd5e1}
        .strip-item:last-child{border-right:none}
        .strip-ico{width:34px;height:34px;border-radius:9px;background:#dbeafe;color:#1d63ed;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .strip-item h4{font-size:.8rem;font-weight:800;color:#0f172a}
        .strip-item p{font-size:.67rem;color:#475569}

        /* Section Info Bawah saat scroll */
        .info-band{max-width:1360px;margin:1.5rem auto 2rem;padding:0 1.75rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1rem}
        .info-box{background:#ffffff;border:1px solid #dbeafe;border-radius:1rem;padding:1.1rem;box-shadow:0 6px 16px rgba(15,23,42,.04)}
        .info-box h3{font-size:.92rem;font-weight:800;color:#0b1936;margin-bottom:.35rem}
        .info-box p{font-size:.8rem;color:#475569;line-height:1.5}

        @media(max-width:1120px){
            .hero-inner{grid-template-columns:1fr}
            .center-clear{min-height:210px}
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
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <div>
                <div class="brand-name">TitipKirim</div>
                <div class="brand-sub">Titip Barang Lewat Perjalanan</div>
            </div>
        </a>

        <nav class="nav-menu">
            <a href="#beranda" class="nav-link active">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="#tentang" class="nav-link">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>Tentang</span>
            </a>
            <a href="#fitur" class="nav-link">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>Fitur</span>
            </a>
            <a href="#panduan" class="nav-link">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                <span>Panduan</span>
            </a>
            <a href="#kontak" class="nav-link">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>Kontak</span>
            </a>
        </nav>

        <div class="auth-group">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-daftar">Dashboard &rarr;</a>
            @else
                <a href="{{ route('login') }}" class="btn-masuk">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    <span>Masuk</span>
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-daftar">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        <span>Daftar Sekarang</span>
                    </a>
                @endif
            @endauth
        </div>
    </div>
</header>

<section class="hero-wrap">
    <div class="hero-wave-left"></div>
    <div class="hero-wave-right"></div>
    <div class="dots-grid">
        <span></span><span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span><span></span>
    </div>

    <div class="hero-inner">
        <div>
            <div class="hero-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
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
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    <span>Mulai Kirim Sekarang &rarr;</span>
                </a>
                <a href="#panduan" class="cta-secondary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10" opacity=".15"/><polygon points="10 8 16 12 10 16 10 8" fill="#0f172a"/></svg>
                    <span>Lihat Cara Kerja</span>
                </a>
            </div>
        </div>

        <div class="center-clear"></div>

        <aside class="side-card">
            <div class="side-card-head">
                <div class="side-card-head-ico">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </div>
                <div>
                    <h2>Kenapa Memilih TitipKirim?</h2>
                    <p>Keuntungan untuk pengirim maupun traveler</p>
                </div>
            </div>

            <div class="side-card-body">
                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#fef3c7;color:#f59e0b;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <div>
                        <h3>Rute Fleksibel</h3>
                        <p>Jadwal keberangkatan setiap hari.</p>
                    </div>
                </div>

                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#dcfce7;color:#16a34a;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 13l-3-3 1.4-1.4 1.6 1.6 4.6-4.6L18 8l-7 6z"/></svg>
                    </div>
                    <div>
                        <h3>Tarif Terjangkau</h3>
                        <p>Biaya dihitung jelas per kilogram.</p>
                    </div>
                </div>

                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#ffedd5;color:#ea580c;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 17l-3 3a2.12 2.12 0 0 1-3-3l3-3"/><path d="M16 7l3-3a2.12 2.12 0 0 1 3 3l-3 3"/><path d="M8 14l4 4"/><path d="M12 10l4 4"/></svg>
                    </div>
                    <div>
                        <h3>Aman &amp; Terpercaya</h3>
                        <p>Barang lebih aman sampai tujuan.</p>
                    </div>
                </div>

                <div class="benefit-row">
                    <div class="benefit-badge" style="background:#dbeafe;color:#2563eb;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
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
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div>
                <h4>Hemat Biaya</h4>
                <p>Lebih terjangkau</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-ico" style="background:#dcfce7;color:#16a34a;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 13l-3-3 1.4-1.4 1.6 1.6 4.6-4.6L18 8l-7 6z"/></svg>
            </div>
            <div>
                <h4>Aman &amp; Terpercaya</h4>
                <p>Barang sampai aman</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-ico">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            </div>
            <div>
                <h4>Layanan Support</h4>
                <p>Siap membantu Anda</p>
            </div>
        </div>

        <div class="strip-item">
            <div class="strip-ico" style="background:#fef3c7;color:#d97706;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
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

<script>
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });

    const sections = ['beranda', 'fitur', 'tentang', 'panduan', 'kontak'];
    window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY + 140;
        for (let i = sections.length - 1; i >= 0; i--) {
            const el = document.getElementById(sections[i]);
            if (el && scrollPos >= el.offsetTop) {
                navLinks.forEach(l => {
                    l.classList.toggle('active', l.getAttribute('href') === '#' + sections[i]);
                });
                break;
            }
        }
    });
</script>

</body>
</html>