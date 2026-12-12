<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#e8f1fc;color:#0f172a;overflow-x:hidden}

        .topbar{background:#ffffff;border-bottom:1px solid #e2e8f0;position:sticky;top:0;z-index:50}
        .topbar-inner{max-width:1380px;margin:0 auto;padding:.55rem 1.75rem;display:flex;align-items:center;justify-content:space-between;gap:1rem}
        .brand{display:flex;align-items:center;gap:.65rem;text-decoration:none}
        .brand-box{width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#1d63ed 0%,#1e40af 100%);display:flex;align-items:center;justify-content:center;color:#facc15}
        .brand-name{font-size:1.25rem;font-weight:900;color:#0b1e46;line-height:1.05;letter-spacing:-.02em}
        .brand-sub{font-size:.66rem;color:#475569;font-weight:500}

        .nav-menu{display:flex;align-items:center;gap:.25rem}
        .nav-link{display:inline-flex;align-items:center;gap:.38rem;padding:.42rem .85rem;border-radius:9999px;font-size:.8rem;font-weight:700;color:#1e293b;text-decoration:none;transition:.2s}
        .nav-link:hover{background:#f1f5f9;color:#1d63ed}
        .nav-link.active{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;box-shadow:0 5px 12px rgba(37,99,235,.25)}

        .auth-group{display:flex;align-items:center;gap:.5rem}
        .btn-masuk{display:inline-flex;align-items:center;gap:.38rem;padding:.44rem .95rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;font-size:.8rem;font-weight:700;text-decoration:none}
        .btn-daftar{display:inline-flex;align-items:center;gap:.38rem;padding:.46rem 1.1rem;border-radius:9999px;background:linear-gradient(135deg,#1e40af 0%,#0f172a 100%);color:#ffffff;font-size:.8rem;font-weight:700;text-decoration:none}

        .hero-wrap{position:relative;background:url('{{ asset("images/hero-traveler.jpg") }}') center center / cover no-repeat;padding:1.4rem 1.75rem 1.65rem;min-height:420px;display:flex;align-items:center;overflow:hidden}
        .hero-wave-left{position:absolute;bottom:0;left:0;width:290px;height:78px;background:linear-gradient(90deg,#1d63ed 0%,#3b82f6 100%);clip-path:ellipse(75% 85% at 20% 100%);opacity:.92;pointer-events:none;z-index:1}
        .hero-wave-right{position:absolute;bottom:0;right:0;width:360px;height:88px;background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);clip-path:ellipse(78% 85% at 85% 100%);opacity:.95;pointer-events:none;z-index:1}
        .dots-grid{position:absolute;top:18px;right:20px;display:grid;grid-template-columns:repeat(3,6px);gap:6px;opacity:.75;pointer-events:none;z-index:2}
        .dots-grid span{width:6px;height:6px;border-radius:50%;background:#ffffff}

        .hero-inner{max-width:1380px;width:100%;margin:0 auto;display:grid;grid-template-columns:430px 1fr 310px;align-items:center;gap:1rem;position:relative;z-index:3}
        .hero-badge{display:inline-flex;align-items:center;gap:.4rem;padding:.36rem .9rem;background:#dbeafe;color:#1e3a8a;border:1px solid #bfdbfe;border-radius:9999px;font-size:.75rem;font-weight:700;margin-bottom:.68rem}
        .hero-h1{font-size:2.55rem;font-weight:900;line-height:1.05;color:#0b1936;letter-spacing:-.03em;margin-bottom:.75rem;text-shadow:0 2px 12px rgba(255,255,255,.85)}
        .hero-h1 .line-blue{color:#1d63ed;position:relative;display:inline-block}
        .hero-h1 .line-blue::after{content:'';position:absolute;left:-3px;bottom:-5px;width:106%;height:6px;background:linear-gradient(90deg,#f59e0b 0%,#facc15 100%);border-radius:9999px;transform:rotate(-1.8deg)}
        .hero-desc{font-size:.85rem;line-height:1.5;color:#0f172a;font-weight:600;margin-bottom:1.1rem;max-width:410px;text-shadow:0 1px 8px rgba(255,255,255,.9)}
        .hero-cta{display:flex;flex-wrap:wrap;align-items:center;gap:.65rem}
        .cta-primary{display:inline-flex;align-items:center;gap:.45rem;padding:.7rem 1.25rem;border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 8px 18px rgba(29,78,216,.32)}
        .cta-secondary{display:inline-flex;align-items:center;gap:.4rem;padding:.7rem 1.1rem;border-radius:9999px;background:#ffffff;color:#0f172a;border:1px solid #cbd5e1;font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 5px 12px rgba(15,23,42,.08)}

        .center-clear{min-height:330px}

        .side-card{background:rgba(255,255,255,.95);backdrop-filter:blur(10px);border:1px solid #ffffff;border-radius:1.15rem;overflow:hidden;box-shadow:0 16px 32px rgba(15,23,42,.16);width:100%}
        .side-card-head{background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#ffffff;padding:.72rem 1rem;display:flex;align-items:center;gap:.6rem}
        .side-card-head-ico{width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .side-card-head h2{font-size:.86rem;font-weight:800;line-height:1.15}
        .side-card-head p{font-size:.63rem;opacity:.92}
        .side-card-body{padding:.68rem .85rem;display:flex;flex-direction:column;gap:.48rem}
        .benefit-row{display:flex;align-items:center;gap:.62rem;padding:.48rem .64rem;background:#ffffff;border:1px solid #e2e8f0;border-radius:.75rem;box-shadow:0 2px 6px rgba(15,23,42,.03)}
        .benefit-badge{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .benefit-row h3{font-size:.78rem;font-weight:800;color:#0f172a;line-height:1.15}
        .benefit-row p{font-size:.65rem;color:#475569;line-height:1.25}

        .bottom-strip{background:linear-gradient(180deg,#f8fbff 0%,#e2eeff 100%);border-top:1px solid #ffffff;padding:.72rem 1.75rem}
        .bottom-inner{max-width:1380px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem}
        .strip-item{display:flex;align-items:center;justify-content:center;gap:.65rem;padding:.2rem .65rem;border-right:1px solid #cbd5e1}
        .strip-item:last-child{border-right:none}
        .strip-ico{width:34px;height:34px;border-radius:9px;background:#dbeafe;color:#1d63ed;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .strip-item h4{font-size:.8rem;font-weight:800;color:#0f172a}
        .strip-item p{font-size:.67rem;color:#475569}

        .info-band{max-width:1380px;margin:1.5rem auto 2rem;padding:0 1.75rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1rem}
        .info-box{background:#ffffff;border:1px solid #dbeafe;border-radius:1rem;padding:1.1rem}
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
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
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
    <div class="hero-wave-left"></div>
    <div class="hero-wave-right"></div>
    <div class="dots-grid"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <div class="hero-inner">
        <div>
            <div class="hero-badge">Solusi Praktis Kirim Barang</div>
            <h1 class="hero-h1">TitipKirim<br>Titip Barang Lewat<br><span class="line-blue">Perjalanan</span></h1>
            <p class="hero-desc">TitipKirim menghubungkan pengirim barang dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
            <div class="hero-cta">
                <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="cta-primary">Mulai Kirim Sekarang &rarr;</a>
                <a href="#panduan" class="cta-secondary">Lihat Cara Kerja</a>
            </div>
        </div>
        <div class="center-clear"></div>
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
<section id="tentang" class="info-band">
    <div class="info-box"><h3>Tentang TitipKirim</h3><p>Platform penghubung antara pengirim paket dan traveler antar kota agar ruang bagasi perjalanan dimanfaatkan secara aman, cepat, dan ekonomis.</p></div>
    <div id="panduan" class="info-box"><h3>Panduan Pengiriman</h3><p>Pilih rute perjalanan yang sesuai, sepakati berat dan tarif transparan, serahkan barang kepada traveler, lalu pantau status hingga tiba di tujuan.</p></div>
    <div id="kontak" class="info-box"><h3>Kontak &amp; Bantuan</h3><p>Butuh bantuan terkait rute atau pengiriman barang? Masuk ke akun Anda atau hubungi tim dukungan TitipKirim.</p></div>
</section>
</body>
</html>