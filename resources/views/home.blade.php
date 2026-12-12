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

        /* ================= BAGIAN 1: HERO ATAS FULL-BLEED (NAVBAR MENYATU) ================= */
        .hero-top-wrapper{
            position:relative;
            width:100%;
            min-height:610px;
            background:linear-gradient(135deg,#f8fbff 0%,#dcecff 38%,#6bb1f8 72%,#3b82f6 100%);
            overflow:hidden;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }
        .hero-top-bg{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center top;
            pointer-events:none;
            z-index:1;
        }
        /* Gradasi lembut di sisi kiri & atas agar teks & navbar terbaca jelas tanpa memotong gambar */
        .hero-top-overlay{
            position:absolute;
            inset:0;
            background:
                linear-gradient(180deg,rgba(255,255,255,.78) 0%,rgba(255,255,255,.15) 18%,rgba(255,255,255,0) 35%),
                linear-gradient(90deg,rgba(245,249,255,.97) 0%,rgba(245,249,255,.92) 28%,rgba(245,249,255,.22) 45%,rgba(245,249,255,0) 62%);
            pointer-events:none;
            z-index:2;
        }

        /* Titik-titik dekorasi putih kanan atas */
        .dots-tr{
            position:absolute;
            top:86px;
            right:22px;
            display:grid;
            grid-template-columns:repeat(3,5px);
            gap:6px;
            z-index:4;
            pointer-events:none;
        }
        .dots-tr span{width:5px;height:5px;border-radius:50%;background:#ffffff;opacity:.9}

        /* Ombak bawah bagian 1 */
        .waves-bottom{
            position:absolute;
            left:0;
            right:0;
            bottom:0;
            width:100%;
            height:115px;
            pointer-events:none;
            z-index:4;
        }

        /* NAVBAR MENYATU DI ATAS HERO */
        .topbar{
            position:relative;
            z-index:20;
            width:100%;
            padding:.85rem 2rem;
        }
        .topbar-inner{
            max-width:1440px;
            margin:0 auto;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
        }
        .brand{display:flex;align-items:center;gap:.65rem;text-decoration:none}
        .brand-box{
            width:40px;
            height:40px;
            border-radius:11px;
            background:linear-gradient(145deg,#2563eb 0%,#1e40af 100%);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#facc15;
            box-shadow:0 6px 14px rgba(37,99,235,.25);
        }
        .brand-name{font-size:1.42rem;font-weight:900;color:#091736;line-height:1.02;letter-spacing:-.03em}
        .brand-sub{font-size:.66rem;color:#334155;font-weight:700;margin-top:2px}

        .nav-menu{display:flex;align-items:center;gap:.45rem}
        .nav-link{
            display:inline-flex;
            align-items:center;
            gap:.4rem;
            padding:.46rem 1.05rem;
            border-radius:9999px;
            font-size:.82rem;
            font-weight:700;
            color:#0f172a;
            text-decoration:none;
            transition:.2s;
        }
        .nav-link:hover{background:rgba(255,255,255,.7);color:#1d4ed8}
        .nav-link.active{
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            box-shadow:0 5px 14px rgba(37,99,235,.32);
        }

        .auth-group{display:flex;align-items:center;gap:.65rem}
        .btn-masuk{
            display:inline-flex;
            align-items:center;
            gap:.42rem;
            padding:.46rem 1.15rem;
            border-radius:9999px;
            background:#ffffff;
            color:#0f172a;
            border:1.5px solid #cbd5e1;
            font-size:.82rem;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 3px 10px rgba(15,23,42,.06);
        }
        .btn-daftar{
            display:inline-flex;
            align-items:center;
            gap:.42rem;
            padding:.48rem 1.25rem;
            border-radius:9999px;
            background:linear-gradient(135deg,#1e3a8a 0%,#091736 100%);
            color:#ffffff;
            font-size:.82rem;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 5px 14px rgba(9,23,54,.22);
        }

        /* KONTEN HERO ATAS */
        .hero-top-content{
            position:relative;
            z-index:10;
            max-width:1440px;
            width:100%;
            margin:0 auto;
            padding:.5rem 2rem 3.4rem;
            display:grid;
            grid-template-columns:410px 1fr 295px;
            align-items:center;
            gap:1rem;
        }
        .badge-pill{
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            padding:.38rem .95rem;
            background:#e0edff;
            color:#1e3a8a;
            border:1px solid #bfdbfe;
            border-radius:9999px;
            font-size:.74rem;
            font-weight:700;
            margin-bottom:.75rem;
            box-shadow:0 2px 8px rgba(37,99,235,.08);
        }
        .hero-title{
            font-size:3.1rem;
            font-weight:900;
            line-height:1.01;
            color:#081636;
            letter-spacing:-.04em;
            margin-bottom:.95rem;
        }
        .hero-title .accent{
            color:#1d63ed;
            position:relative;
            display:inline-block;
            font-style:italic;
        }
        .hero-title .accent::after{
            content:'';
            position:absolute;
            left:-4px;
            bottom:-10px;
            width:106%;
            height:10px;
            border-bottom:4.5px solid #f59e0b;
            border-radius:0 0 65% 35%;
            transform:rotate(-2deg);
        }
        .hero-text{
            font-size:.84rem;
            line-height:1.52;
            color:#1e293b;
            font-weight:500;
            margin-bottom:1.25rem;
            max-width:385px;
        }
        .cta-row{display:flex;flex-wrap:wrap;align-items:center;gap:.65rem}
        .btn-blue{
            display:inline-flex;
            align-items:center;
            gap:.48rem;
            padding:.75rem 1.35rem;
            border-radius:9999px;
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            font-size:.83rem;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 10px 20px rgba(29,78,216,.32);
        }
        .btn-white{
            display:inline-flex;
            align-items:center;
            gap:.48rem;
            padding:.75rem 1.2rem;
            border-radius:9999px;
            background:#ffffff;
            color:#0f172a;
            border:1.5px solid #cbd5e1;
            font-size:.83rem;
            font-weight:700;
            text-decoration:none;
            box-shadow:0 5px 14px rgba(15,23,42,.08);
        }
        .center-spacer{min-height:430px}

        /* KARTU KANAN ATAS: KENAPA MEMILIH TITIPKIRIM? */
        .why-card{
            background:rgba(255,255,255,.94);
            backdrop-filter:blur(12px);
            border:1.5px solid #ffffff;
            border-radius:1.3rem;
            overflow:hidden;
            box-shadow:0 18px 38px rgba(15,23,42,.18);
        }
        .why-head{
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            padding:.82rem 1rem;
            display:flex;
            align-items:center;
            gap:.65rem;
            border-bottom-left-radius:1.15rem;
            border-bottom-right-radius:1.15rem;
        }
        .why-head-ico{
            width:30px;
            height:30px;
            border-radius:50%;
            background:rgba(255,255,255,.22);
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .why-head h2{font-size:.88rem;font-weight:800;line-height:1.15}
        .why-head p{font-size:.62rem;opacity:.92;margin-top:.06rem}
        .why-body{padding:.7rem .8rem;display:flex;flex-direction:column;gap:.46rem}
        .why-item{
            display:flex;
            align-items:center;
            gap:.62rem;
            padding:.48rem .64rem;
            background:#ffffff;
            border:1px solid #e2e8f0;
            border-radius:.82rem;
            box-shadow:0 2px 7px rgba(15,23,42,.04);
        }
        .why-ico{
            width:31px;
            height:31px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .why-item h3{font-size:.78rem;font-weight:800;color:#0f172a;line-height:1.15}
        .why-item p{font-size:.63rem;color:#475569;line-height:1.2;margin-top:.05rem}

        /* ================= STRIP 4 FITUR TENGAH ================= */
        .strip-bar{
            background:linear-gradient(180deg,#ffffff 0%,#f4f8ff 100%);
            padding:.88rem 2rem;
            position:relative;
            z-index:12;
            border-bottom:5px solid #ffffff;
        }
        .strip-inner{
            max-width:1440px;
            margin:0 auto;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:.5rem;
        }
        .strip-col{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:.68rem;
            padding:.15rem .7rem;
            border-right:1px solid #dbe4f0;
        }
        .strip-col:last-child{border-right:none}
        .strip-badge{
            width:36px;
            height:36px;
            border-radius:10px;
            background:#eff6ff;
            color:#1d63ed;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        .strip-col h4{font-size:.82rem;font-weight:800;color:#0f172a}
        .strip-col p{font-size:.68rem;color:#475569;margin-top:1px}

        /* ================= BAGIAN 2: HERO BAWAH BIRU GELAP ================= */
        .hero-dark{
            position:relative;
            background:linear-gradient(105deg,#061333 0%,#0b2154 26%,#164499 54%,#5198e6 80%,#9ac6f5 100%);
            color:#ffffff;
            padding:1.6rem 2rem 2.6rem;
            overflow:hidden;
        }
        .hero-dark-bg{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center bottom;
            pointer-events:none;
            z-index:1;
        }
        .dark-skyline{
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            pointer-events:none;
            z-index:1;
        }
        .dots-bl{
            position:absolute;
            left:20px;
            bottom:18px;
            display:grid;
            grid-template-columns:repeat(4,5px);
            gap:6px;
            opacity:.85;
            z-index:4;
            pointer-events:none;
        }
        .dots-bl span{width:5px;height:5px;border-radius:50%;background:#ffffff}
        .corner-orange{
            position:absolute;
            right:-34px;
            bottom:-38px;
            width:145px;
            height:145px;
            border-radius:50%;
            background:linear-gradient(135deg,#f59e0b 0%,#ea580c 100%);
            z-index:3;
            pointer-events:none;
        }
        .hero-dark-inner{
            max-width:1440px;
            margin:0 auto;
            position:relative;
            z-index:5;
        }
        .dark-nav{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:1rem;
            margin-bottom:1.65rem;
            flex-wrap:wrap;
        }
        .dark-brand{display:flex;align-items:center;gap:.65rem;text-decoration:none;color:#ffffff}
        .dark-brand-title{font-size:1.38rem;font-weight:900;line-height:1.05;letter-spacing:-.02em}
        .dark-brand-sub{font-size:.66rem;color:#cbd5e1;font-weight:600}
        .dark-menu{display:flex;align-items:center;gap:.35rem;flex-wrap:wrap}
        .dark-link{
            display:inline-flex;
            align-items:center;
            gap:.38rem;
            padding:.42rem .95rem;
            border-radius:9999px;
            font-size:.8rem;
            font-weight:700;
            color:#e2e8f0;
            text-decoration:none;
        }
        .dark-link.active{background:#2563eb;color:#ffffff;box-shadow:0 4px 12px rgba(37,99,235,.4)}
        .dark-auth{display:flex;align-items:center;gap:.55rem}
        .dark-login{
            display:inline-flex;
            align-items:center;
            gap:.38rem;
            padding:.44rem 1.05rem;
            border-radius:9999px;
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.32);
            color:#ffffff;
            font-size:.8rem;
            font-weight:700;
            text-decoration:none;
        }
        .dark-reg{
            display:inline-flex;
            align-items:center;
            gap:.38rem;
            padding:.46rem 1.2rem;
            border-radius:9999px;
            background:linear-gradient(135deg,#f59e0b 0%,#ea580c 100%);
            color:#ffffff;
            font-size:.8rem;
            font-weight:800;
            text-decoration:none;
            box-shadow:0 5px 14px rgba(234,88,12,.35);
        }

        .dark-grid{
            display:grid;
            grid-template-columns:410px 1fr 315px;
            align-items:center;
            gap:1.25rem;
        }
        .dark-badge{
            display:inline-flex;
            align-items:center;
            gap:.42rem;
            padding:.36rem .9rem;
            border-radius:9999px;
            background:rgba(16,185,129,.16);
            border:1px solid rgba(52,211,153,.45);
            color:#d1fae5;
            font-size:.73rem;
            font-weight:700;
            margin-bottom:.75rem;
        }
        .dark-title{
            font-size:2.95rem;
            font-weight:900;
            line-height:1.01;
            letter-spacing:-.035em;
            margin-bottom:.85rem;
        }
        .dark-title .gold{color:#facc15}
        .dark-desc{
            font-size:.84rem;
            line-height:1.52;
            color:#dbeafe;
            margin-bottom:1.2rem;
            max-width:385px;
        }
        .dark-cta{display:flex;align-items:center;gap:.65rem;flex-wrap:wrap}
        .btn-gold{
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            padding:.72rem 1.3rem;
            border-radius:9999px;
            background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);
            color:#ffffff;
            font-size:.83rem;
            font-weight:800;
            text-decoration:none;
            box-shadow:0 8px 20px rgba(217,119,6,.38);
        }
        .btn-glass{
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            padding:.7rem 1.2rem;
            border-radius:9999px;
            background:rgba(15,23,42,.38);
            border:1px solid rgba(255,255,255,.38);
            color:#ffffff;
            font-size:.83rem;
            font-weight:700;
            text-decoration:none;
        }

        /* PANGGUNG TENGAH BAWAH: KOPER, KARDUS TITIPKIRIM & HP */
        .stage-center{
            position:relative;
            min-height:330px;
            display:flex;
            align-items:flex-end;
            justify-content:center;
        }
        .stage-podium{
            width:420px;
            max-width:100%;
            height:46px;
            border-radius:999px;
            background:linear-gradient(90deg,#0f172a 0%,#334155 50%,#0f172a 100%);
            border-top:2px solid #93c5fd;
            box-shadow:0 18px 34px rgba(2,6,23,.65);
            position:relative;
            z-index:1;
        }
        .stage-props{
            position:absolute;
            bottom:18px;
            display:flex;
            align-items:flex-end;
            justify-content:center;
            z-index:2;
        }
        .prop-suitcase{
            width:104px;
            height:190px;
            border-radius:18px 18px 10px 10px;
            background:linear-gradient(135deg,#475569 0%,#1e293b 60%,#0f172a 100%);
            border:2px solid #94a3b8;
            box-shadow:0 14px 28px rgba(2,6,23,.55);
            position:relative;
        }
        .prop-suitcase::before{
            content:'';
            position:absolute;
            top:-32px;
            left:50%;
            transform:translateX(-50%);
            width:38px;
            height:32px;
            border:3.5px solid #cbd5e1;
            border-bottom:none;
            border-radius:7px 7px 0 0;
        }
        .prop-suitcase::after{
            content:'';
            position:absolute;
            inset:16px 22px;
            border-left:2px solid rgba(255,255,255,.15);
            border-right:2px solid rgba(255,255,255,.15);
        }
        .prop-box{
            width:166px;
            height:142px;
            border-radius:10px;
            background:linear-gradient(180deg,#eab308 0%,#ca8a04 100%);
            color:#091736;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:.3rem;
            font-weight:900;
            font-size:1.2rem;
            box-shadow:0 16px 30px rgba(2,6,23,.55);
            border:1.5px solid #fef08a;
            margin-left:-16px;
            position:relative;
            z-index:2;
        }
        .prop-pin{
            position:absolute;
            top:-28px;
            left:12px;
            width:26px;
            height:26px;
            border-radius:50% 50% 50% 0;
            transform:rotate(-45deg);
            background:#ef4444;
            border:2px solid #ffffff;
            box-shadow:0 4px 10px rgba(0,0,0,.3);
        }
        .prop-phone{
            width:84px;
            height:162px;
            border-radius:16px;
            background:#091736;
            border:3px solid #e2e8f0;
            padding:6px;
            box-shadow:0 16px 30px rgba(2,6,23,.6);
            margin-left:-12px;
            position:relative;
            z-index:3;
        }
        .prop-phone-screen{
            width:100%;
            height:100%;
            border-radius:10px;
            background:linear-gradient(180deg,#ffffff 0%,#e0edff 100%);
            color:#091736;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:.25rem;
            font-size:.72rem;
            font-weight:900;
        }

        /* KARTU KEUNGGULAN KAMI */
        .keunggulan-card{
            background:rgba(255,255,255,.95);
            color:#0f172a;
            border-radius:1.4rem;
            padding:1rem;
            box-shadow:0 20px 40px rgba(2,6,23,.35);
        }
        .keunggulan-badge{
            display:inline-flex;
            align-items:center;
            gap:.45rem;
            background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%);
            color:#ffffff;
            padding:.44rem .95rem;
            border-radius:.85rem;
            font-size:.82rem;
            font-weight:800;
            margin-bottom:.85rem;
            box-shadow:0 6px 14px rgba(37,99,235,.28);
        }
        .keunggulan-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:.65rem;
        }
        .keunggulan-box{
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:1rem;
            padding:.78rem .55rem;
            text-align:center;
        }
        .keunggulan-circle{
            width:38px;
            height:38px;
            margin:0 auto .42rem;
            border-radius:11px;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .keunggulan-box h4{
            font-size:.76rem;
            font-weight:800;
            color:#0f172a;
            line-height:1.22;
        }

        @media(max-width:1120px){
            .hero-top-content,.dark-grid{grid-template-columns:1fr}
            .center-spacer{min-height:240px}
            .strip-inner{grid-template-columns:repeat(2,1fr)}
            .strip-col{border-right:none;justify-content:flex-start}
        }
        @media(max-width:768px){
            .nav-menu,.dark-menu{display:none}
            .hero-title,.dark-title{font-size:2.2rem}
            .strip-inner{grid-template-columns:1fr}
        }
    </style>
</head>
<body id="beranda">

<!-- BAGIAN 1: HERO ATAS FULL-BLEED DENGAN NAVBAR MENYATU -->
<section class="hero-top-wrapper">
    <img src="{{ asset('images/hero-traveler.jpg') }}" alt="Traveler TitipKirim" class="hero-top-bg">
    <div class="hero-top-overlay"></div>
    <div class="dots-tr"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>

    <svg class="waves-bottom" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path d="M0,66 C230,118 450,104 720,76 C990,48 1220,66 1440,52 L1440,120 L0,120 Z" fill="#ffffff" fill-opacity="0.98"/>
        <path d="M0,74 C210,120 400,102 600,82 L600,120 L0,120 Z" fill="#2563eb"/>
        <path d="M920,120 C1120,82 1290,68 1440,58 L1440,120 Z" fill="#f59e0b"/>
        <path d="M1080,120 C1220,96 1340,86 1440,82 L1440,120 Z" fill="#1e40af"/>
    </svg>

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

    <div class="hero-top-content">
        <div>
            <div class="badge-pill">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                Solusi Praktis Kirim Barang
            </div>
            <h1 class="hero-title">TitipKirim<br>Titip Barang Lewat<br><span class="accent">Perjalanan</span></h1>
            <p class="hero-text">TitipKirim menghubungkan pengirim barang dengan traveler yang memiliki rute perjalanan searah. Hemat biaya, aman, dan sampai tujuan dengan lebih mudah.</p>
            <div class="cta-row">
                <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="btn-blue">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Mulai Kirim Sekarang &rarr;
                </a>
                <a href="#panduan" class="btn-white">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    Lihat Cara Kerja
                </a>
            </div>
        </div>

        <div class="center-spacer"></div>

        <aside class="why-card">
            <div class="why-head">
                <div class="why-head-ico">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </div>
                <div>
                    <h2>Kenapa Memilih TitipKirim?</h2>
                    <p>Keuntungan untuk pengirim maupun traveler</p>
                </div>
            </div>
            <div class="why-body">
                <div class="why-item">
                    <div class="why-ico" style="background:#fef3c7;color:#f59e0b;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <div><h3>Rute Fleksibel</h3><p>Jadwal keberangkatan setiap hari.</p></div>
                </div>
                <div class="why-item">
                    <div class="why-ico" style="background:#dcfce7;color:#16a34a;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <div><h3>Tarif Terjangkau</h3><p>Biaya dihitung jelas per kilogram.</p></div>
                </div>
                <div class="why-item">
                    <div class="why-ico" style="background:#ffedd5;color:#ea580c;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 0C1.46 6.7 1.33 10.28 4 13l8 8 8-8c2.67-2.72 2.54-6.3.42-8.42z"/></svg>
                    </div>
                    <div><h3>Aman &amp; Terpercaya</h3><p>Barang lebih aman sampai tujuan.</p></div>
                </div>
                <div class="why-item">
                    <div class="why-ico" style="background:#dbeafe;color:#2563eb;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div><h3>Proses Cepat</h3><p>Pengiriman lebih mudah dan efisien.</p></div>
                </div>
            </div>
        </aside>
    </div>
</section>

<!-- STRIP 4 FITUR TENGAH -->
<section id="fitur" class="strip-bar">
    <div class="strip-inner">
        <div class="strip-col">
            <div class="strip-badge">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div><h4>Hemat Biaya</h4><p>Lebih terjangkau</p></div>
        </div>
        <div class="strip-col">
            <div class="strip-badge" style="background:#dcfce7;color:#16a34a;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div><h4>Aman &amp; Terpercaya</h4><p>Barang sampai aman</p></div>
        </div>
        <div class="strip-col">
            <div class="strip-badge">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
            </div>
            <div><h4>Layanan Support</h4><p>Siap membantu Anda</p></div>
        </div>
        <div class="strip-col">
            <div class="strip-badge" style="background:#fef3c7;color:#d97706;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
            </div>
            <div><h4>Harga Bersahabat</h4><p>Untuk semua kalangan</p></div>
        </div>
    </div>
</section>

<!-- BAGIAN 2: HERO BAWAH BIRU GELAP -->
<section id="tentang" class="hero-dark">
    <svg class="dark-skyline" viewBox="0 0 1440 460" preserveAspectRatio="none">
        <g fill="#ffffff" fill-opacity="0.06">
            <rect x="440" y="170" width="38" height="230"/>
            <rect x="490" y="130" width="46" height="270"/>
            <rect x="550" y="190" width="34" height="210"/>
            <rect x="920" y="160" width="42" height="240"/>
            <rect x="975" y="135" width="36" height="265"/>
            <rect x="1055" y="155" width="14" height="225"/>
            <polygon points="1048,155 1076,155 1062,125"/>
            <rect x="1038" y="365" width="48" height="35"/>
        </g>
        <path d="M770,225 Q865,195 945,145" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-dasharray="6 6" opacity="0.75"/>
    </svg>

    <div class="dots-bl">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>
    <div class="corner-orange"></div>

    <div class="hero-dark-inner">
        <div class="dark-nav">
            <a href="{{ url('/') }}" class="dark-brand">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.3"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                <div>
                    <div class="dark-brand-title">TitipKirim</div>
                    <div class="dark-brand-sub">Titip Barang Lewat Perjalanan</div>
                </div>
            </a>
            <div class="dark-menu">
                <a href="#beranda" class="dark-link active">Beranda</a>
                <a href="#tentang" class="dark-link">Tentang</a>
                <a href="#fitur" class="dark-link">Fitur</a>
                <a href="#panduan" class="dark-link">Panduan</a>
                <a href="#kontak" class="dark-link">Kontak</a>
            </div>
            <div class="dark-auth">
                @auth
                    <a href="{{ url('/dashboard') }}" class="dark-reg">Dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="dark-login">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="dark-reg">Daftar Sekarang &rarr;</a>
                    @endif
                @endauth
            </div>
        </div>

        <div class="dark-grid">
            <div>
                <div class="dark-badge">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.6"><polyline points="20 6 9 17 4 12"/></svg>
                    Lebih Mudah &bull; Lebih Hemat &bull; Lebih Aman
                </div>
                <h2 class="dark-title">Titip<span class="gold">Kirim</span><br>Titip Barang Lewat<br>Perjalanan</h2>
                <p class="dark-desc">Solusi cerdas untuk mengirim barang melalui traveler dengan rute searah. Hemat biaya, aman, dan sampai tujuan tepat waktu.</p>
                <div class="dark-cta">
                    <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="btn-gold">Mulai Kirim Sekarang &rarr;</a>
                    <a href="#panduan" class="btn-glass">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        Tonton Video
                    </a>
                </div>
            </div>

            <div class="stage-center">
                <div class="stage-props">
                    <div class="prop-suitcase"></div>
                    <div class="prop-box">
                        <div class="prop-pin"></div>
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#091736" stroke-width="2.4"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        <span>TitipKirim</span>
                    </div>
                    <div class="prop-phone">
                        <div class="prop-phone-screen">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1d4ed8" stroke-width="2.4"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            <span>TitipKirim</span>
                        </div>
                    </div>
                </div>
                <div class="stage-podium"></div>
            </div>

            <aside class="keunggulan-card">
                <div class="keunggulan-badge">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    Keunggulan Kami
                </div>
                <div class="keunggulan-grid">
                    <div class="keunggulan-box">
                        <div class="keunggulan-circle" style="background:#dbeafe;color:#2563eb;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>
                        </div>
                        <h4>Pengiriman<br>Lebih Cepat</h4>
                    </div>
                    <div class="keunggulan-box">
                        <div class="keunggulan-circle" style="background:#fef3c7;color:#d97706;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="8"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="9" y1="11" x2="15" y2="11"/></svg>
                        </div>
                        <h4>Biaya<br>Terjangkau</h4>
                    </div>
                    <div class="keunggulan-box">
                        <div class="keunggulan-circle" style="background:#dcfce7;color:#16a34a;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                        </div>
                        <h4>Aman &amp;<br>Terpercaya</h4>
                    </div>
                    <div class="keunggulan-box">
                        <div class="keunggulan-circle" style="background:#dbeafe;color:#1d4ed8;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                        </div>
                        <h4>Dukungan<br>24/7</h4>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

</body>
</html>