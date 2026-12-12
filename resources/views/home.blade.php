<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Kirim Barang Lebih Cepat Lewat Perjalanan Traveler Terpercaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:linear-gradient(180deg,#eff6ff 0%,#dbeafe 45%,#f8fafc 100%);color:#0f172a;min-height:100vh;overflow-x:hidden;position:relative}
        .bg-wave{position:absolute;top:0;right:0;width:65%;height:620px;background:radial-gradient(circle at 75% 35%,rgba(59,130,246,.25) 0%,rgba(147,197,253,.14) 50%,transparent 75%);z-index:0;pointer-events:none}
        .container{max-width:1220px;margin:0 auto;padding:0 1.5rem;position:relative;z-index:2}
        .navbar{display:flex;align-items:center;justify-content:space-between;padding:1.35rem 0;gap:1rem}
        .brand{display:flex;align-items:center;gap:.75rem;text-decoration:none}
        .brand-logo{width:44px;height:44px;background:linear-gradient(135deg,#facc15 0%,#f59e0b 100%);border-radius:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(245,158,11,.28);color:#1e293b}
        .brand-text h1{font-size:1.25rem;font-weight:800;color:#0f172a;letter-spacing:-.02em;line-height:1.1}
        .brand-text p{font-size:.72rem;color:#64748b;font-weight:500}
        .nav-actions{display:flex;align-items:center;gap:.75rem}
        .btn-outline-nav{padding:.6rem 1.25rem;background:#fff;color:#1e293b;border:1px solid #e2e8f0;border-radius:9999px;font-size:.85rem;font-weight:700;text-decoration:none;box-shadow:0 2px 6px rgba(15,23,42,.04);transition:.2s}
        .btn-outline-nav:hover{background:#f8fafc;transform:translateY(-1px)}
        .btn-primary-nav{padding:.6rem 1.35rem;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#fff;border-radius:9999px;font-size:.85rem;font-weight:700;text-decoration:none;box-shadow:0 6px 16px rgba(37,99,235,.28);transition:.2s}
        .btn-primary-nav:hover{transform:translateY(-1px);box-shadow:0 8px 20px rgba(37,99,235,.35)}
        .hero-section{display:grid;grid-template-columns:1.15fr .85fr;gap:2.25rem;align-items:center;padding:1.5rem 0 2.5rem}
        .badge-pill{display:inline-flex;align-items:center;gap:.45rem;padding:.45rem 1rem;background:#dbeafe;color:#1d4ed8;border-radius:9999px;font-size:.8rem;font-weight:700;margin-bottom:1.25rem;border:1px solid #bfdbfe}
        .hero-title{font-size:3.1rem;font-weight:800;line-height:1.13;color:#0f172a;letter-spacing:-.03em;margin-bottom:1.15rem}
        .hero-title .highlight{color:#1d4ed8;position:relative;display:inline-block}
        .hero-title .highlight::after{content:'';position:absolute;left:0;bottom:-4px;width:100%;height:6px;background:linear-gradient(90deg,#facc15 0%,#f59e0b 100%);border-radius:9999px}
        .hero-desc{font-size:1rem;line-height:1.65;color:#475569;max-width:520px;margin-bottom:1.85rem}
        .hero-buttons{display:flex;flex-wrap:wrap;align-items:center;gap:.9rem;margin-bottom:2rem}
        .btn-cta-main{display:inline-flex;align-items:center;gap:.55rem;padding:.9rem 1.65rem;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#fff;border-radius:9999px;font-size:.92rem;font-weight:700;text-decoration:none;box-shadow:0 10px 24px rgba(37,99,235,.3);transition:.2s}
        .btn-cta-main:hover{transform:translateY(-2px);box-shadow:0 14px 28px rgba(37,99,235,.38)}
        .btn-cta-secondary{display:inline-flex;align-items:center;gap:.5rem;padding:.9rem 1.5rem;background:#fff;color:#1e293b;border:1px solid #e2e8f0;border-radius:9999px;font-size:.92rem;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(15,23,42,.05);transition:.2s}
        .btn-cta-secondary:hover{background:#f8fafc;transform:translateY(-2px)}
        .hero-illustration{background:linear-gradient(135deg,rgba(255,255,255,.85) 0%,rgba(219,234,254,.92) 100%);border:1px solid #fff;border-radius:1.25rem;padding:.95rem 1.25rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;max-width:540px;box-shadow:0 8px 24px rgba(37,99,235,.08)}
        .why-card{background:rgba(255,255,255,.95);border:1px solid #fff;border-radius:1.5rem;padding:1.75rem;box-shadow:0 20px 45px rgba(15,23,42,.08)}
        .why-header{display:flex;align-items:center;gap:.9rem;margin-bottom:1.35rem}
        .why-icon-main{width:46px;height:46px;border-radius:9999px;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 6px 14px rgba(37,99,235,.28)}
        .why-header h3{font-size:1.05rem;font-weight:800;color:#0f172a}
        .why-header p{font-size:.78rem;color:#64748b}
        .why-list{display:flex;flex-direction:column;gap:.85rem}
        .why-item{display:flex;align-items:center;gap:.9rem;padding:.95rem 1.1rem;background:#f8fafc;border:1px solid #f1f5f9;border-radius:1rem;transition:.2s}
        .why-item:hover{transform:translateX(4px);background:#fff;box-shadow:0 4px 12px rgba(15,23,42,.04)}
        .why-item-icon{width:42px;height:42px;border-radius:9999px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.1rem}
        .why-item h4{font-size:.9rem;font-weight:800;color:#0f172a;margin-bottom:.15rem}
        .why-item p{font-size:.78rem;color:#64748b;line-height:1.4}
        .features-wrapper{padding:1.25rem 0 3.5rem}
        .section-divider{display:flex;align-items:center;justify-content:center;gap:1rem;margin-bottom:1.5rem}
        .section-divider span.line{height:2px;width:60px;background:#93c5fd;border-radius:9999px}
        .section-divider h2{font-size:1.15rem;font-weight:800;color:#0f172a}
        .features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem}
        .feature-card{background:rgba(255,255,255,.94);border:1px solid #fff;border-radius:1.25rem;padding:1.35rem 1.5rem;display:flex;align-items:center;gap:1.1rem;box-shadow:0 10px 25px rgba(15,23,42,.05);transition:.2s}
        .feature-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(37,99,235,.1)}
        .feature-icon{width:54px;height:54px;border-radius:9999px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.35rem}
        .feature-card h3{font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:.2rem}
        .feature-card p{font-size:.8rem;color:#64748b;line-height:1.45}
        @media(max-width:960px){.hero-section{grid-template-columns:1fr}.hero-title{font-size:2.35rem}.features-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="bg-wave"></div>
<div class="container">
    <header class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-logo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
            <div class="brand-text"><h1>TITIPKIRIM</h1><p>Sistem Informasi Penitipan &amp; Logistik Perjalanan</p></div>
        </a>
        <div class="nav-actions">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-primary-nav">Buka Dashboard &rarr;</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline-nav">Masuk</a>
                @if (Route::has('register'))<a href="{{ route('register') }}" class="btn-primary-nav">Daftar Sekarang</a>@endif
            @endauth
        </div>
    </header>
    <section class="hero-section">
        <div>
            <div class="badge-pill">&#9992; Solusi Kirim Paket Antar Kota</div>
            <h2 class="hero-title">Kirim Barang Lebih Cepat Lewat Perjalanan Traveler <span class="highlight">Terpercaya</span></h2>
            <p class="hero-desc">TitipKirim menghubungkan pengirim barang antar kota dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
            <div class="hero-buttons">
                @auth
                    <a href="{{ url('/perjalanan') }}" class="btn-cta-main">&#128269; Cari Rute Traveler &rarr;</a>
                    <a href="{{ url('/dashboard') }}" class="btn-cta-secondary">Ke Dashboard Saya</a>
                @else
                    <a href="{{ route('register') }}" class="btn-cta-main">&#128269; Mulai Kirim / Jadi Traveler &rarr;</a>
                    <a href="{{ route('login') }}" class="btn-cta-secondary">&#128101; Sudah Punya Akun</a>
                @endauth
            </div>
            <div class="hero-illustration">
                <div>
                    <div style="font-size:.82rem;font-weight:800;color:#0f172a;">Rute Aktif Sumatera Barat &amp; Nasional</div>
                    <div style="font-size:.74rem;color:#475569;">Batusangkar &bull; Padang &bull; Bukittinggi &bull; Payakumbuh &bull; Jakarta</div>
                </div>
                <span style="padding:.3rem .75rem;background:#dcfce7;color:#15803d;border-radius:9999px;font-size:.72rem;font-weight:800;white-space:nowrap;">&bull; Live Tracking</span>
            </div>
        </div>
        <div class="why-card">
            <div class="why-header">
                <div class="why-icon-main">&#10148;</div>
                <div><h3>Kenapa Memilih TitipKirim?</h3><p>Keuntungan untuk pengirim maupun traveler</p></div>
            </div>
            <div class="why-list">
                <div class="why-item"><div class="why-item-icon" style="background:#fef3c7;color:#d97706;">&#9889;</div><div><h4>Rute Fleksibel</h4><p>Jadwal keberangkatan setiap hari antar kota.</p></div></div>
                <div class="why-item"><div class="why-item-icon" style="background:#dcfce7;color:#16a34a;">&#128737;</div><div><h4>Tarif Transparan</h4><p>Biaya dihitung jelas per kilogram barang.</p></div></div>
                <div class="why-item"><div class="why-item-icon" style="background:#dbeafe;color:#2563eb;">&#128274;</div><div><h4>Aman &amp; Terpercaya</h4><p>Barang lebih aman sampai tujuan dengan bukti serah terima.</p></div></div>
            </div>
        </div>
    </section>
    <section class="features-wrapper">
        <div class="section-divider"><span class="line"></span><h2>Fitur Unggulan TitipKirim</h2><span class="line"></span></div>
        <div class="features-grid">
            <div class="feature-card"><div class="feature-icon">&#128205;</div><div><h3>Antar Kota</h3><p>Layanan pengiriman antar kota dengan mudah dan cepat.</p></div></div>
            <div class="feature-card"><div class="feature-icon">&#128176;</div><div><h3>Transparan</h3><p>Tarif jelas per kg tanpa biaya tersembunyi.</p></div></div>
            <div class="feature-card"><div class="feature-icon">&#9201;</div><div><h3>5 Tahap</h3><p>Pelacakan real-time hingga barang sampai ke penerima.</p></div></div>
        </div>
    </section>
</div>
</body>
</html>