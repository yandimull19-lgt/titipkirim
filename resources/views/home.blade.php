<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{
            width:100%;
            height:100%;
            background:#eef6ff;
            overflow:hidden;
        }
        .art-stage{
            position:relative;
            width:100%;
            height:100%;
            line-height:0;
        }
        .art-stage img{
            display:block;
            width:100%;
            height:100%;
            object-fit:fill;
            user-select:none;
            -webkit-user-drag:none;
        }
        .hs{
            position:absolute;
            display:block;
            border-radius:9999px;
            cursor:pointer;
            background:transparent;
            transition:background .15s ease;
            z-index:20;
        }
        .hs:hover{
            background:rgba(29,78,216,.14);
        }
        .hs-brand{top:1.0%;left:3.4%;width:16.8%;height:8.8%;border-radius:14px}
        .hs-beranda{top:2.1%;left:29.5%;width:8.2%;height:5.6%}
        .hs-tentang{top:2.1%;left:38.1%;width:6.8%;height:5.6%}
        .hs-fitur{top:2.1%;left:45.2%;width:5.5%;height:5.6%}
        .hs-panduan{top:2.1%;left:51.0%;width:7.2%;height:5.6%}
        .hs-kontak{top:2.1%;left:58.5%;width:6.5%;height:5.6%}

        .hs-masuk{top:1.7%;left:76.8%;width:7.9%;height:6.6%;z-index:30}
        .hs-daftar{top:1.7%;left:85.2%;width:11.3%;height:6.6%;z-index:30}

        .hs-mulai{top:55.1%;left:5.0%;width:18.5%;height:6.7%;z-index:30}
        .hs-carakerja{top:55.1%;left:24.2%;width:13.0%;height:6.7%;z-index:30}
    </style>
</head>
<body>
    <div class="art-stage" id="beranda">
        @php
            $imgPath = public_path('images/hero-referensi.png');
            $imgUrl = file_exists($imgPath)
                ? asset('images/hero-referensi.png') . '?v=' . filemtime($imgPath)
                : asset('images/hero-final.jpg');
        @endphp
        <img src="{{ $imgUrl }}" alt="TitipKirim - Titip Barang Lewat Perjalanan">

        <a href="/" class="hs hs-brand" title="TitipKirim"></a>
        <a href="#beranda" class="hs hs-beranda" title="Beranda"></a>
        <a href="#beranda" class="hs hs-tentang" title="Tentang"></a>
        <a href="#beranda" class="hs hs-fitur" title="Fitur"></a>
        <a href="#beranda" class="hs hs-panduan" title="Panduan"></a>
        <a href="#beranda" class="hs hs-kontak" title="Kontak"></a>

        <a href="/login" class="hs hs-masuk" title="Masuk"></a>
        @auth
            <a href="/dashboard" class="hs hs-daftar" title="Dashboard"></a>
        @else
            <a href="/register" class="hs hs-daftar" title="Daftar Sekarang"></a>
        @endauth

        <a href="{{ Auth::check() ? '/perjalanan' : '/register' }}" class="hs hs-mulai" title="Mulai Kirim Sekarang"></a>
        <a href="#beranda" class="hs hs-carakerja" title="Lihat Cara Kerja"></a>
    </div>
</body>
</html>
<div style="position: relative; width: 100%; height: 100%; pointer-events: none; user-select: none;">
    <div style="position: absolute; z-index: 20; left: 34%; top: 54%; width: 7.5%;">
        <svg viewBox="0 0 220 110" style="width: 100%; height: auto;" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="110" cy="98" rx="92" ry="8" fill="rgba(15, 23, 42, 0.35)"/>
            <path d="M22 72 L30 48 C34 38 45 32 60 32 L132 32 C148 32 158 39 168 50 L195 56 C204 58 208 65 208 74 L208 84 C208 89 204 92 198 92 L24 92 C18 92 15 88 15 82 Z" fill="#F8FAFC" stroke="#1E3A8A" stroke-width="3"/>
            <path d="M20 75 L204 75 L204 82 L20 82 Z" fill="#2563EB"/>
            <path d="M44 52 L54 38 L100 38 L100 52 Z" fill="#1E293B"/>
            <path d="M107 52 L107 38 L142 38 C150 38 156 44 161 52 Z" fill="#1E293B"/>
            <path d="M56 40 L72 40 L62 50 L48 50 Z" fill="#60A5FA" opacity="0.5"/>
            <path d="M112 40 L128 40 L118 50 L109 50 Z" fill="#60A5FA" opacity="0.5"/>
            <path d="M196 60 L206 63 L206 70 L196 69 Z" fill="#FACC15"/>
            <rect x="17" y="60" width="6" height="10" rx="2" fill="#EF4444"/>
            <circle cx="56" cy="90" r="16" fill="#0F172A"/>
            <circle cx="56" cy="90" r="9" fill="#CBD5E1"/>
            <circle cx="56" cy="90" r="4" fill="#475569"/>
            <circle cx="166" cy="90" r="16" fill="#0F172A"/>
            <circle cx="166" cy="90" r="9" fill="#CBD5E1"/>
            <circle cx="166" cy="90" r="4" fill="#475569"/>
        </svg>
    </div>
    <div style="position: absolute; z-index: 25; left: 42%; top: 54.5%; width: 4.6%;">
        <svg viewBox="0 0 150 130" style="width: 100%; height: auto;" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="75" cy="118" rx="58" ry="7" fill="rgba(15, 23, 42, 0.35)"/>
            <circle cx="34" cy="100" r="18" fill="#0F172A"/>
            <circle cx="34" cy="100" r="10" fill="#94A3B8"/>
            <circle cx="116" cy="100" r="18" fill="#0F172A"/>
            <circle cx="116" cy="100" r="10" fill="#94A3B8"/>
            <rect x="14" y="48" width="28" height="24" rx="4" fill="#D97706" stroke="#78350F" stroke-width="2.5"/>
            <line x1="14" y1="58" x2="42" y2="58" stroke="#FDE68A" stroke-width="2"/>
            <path d="M34 98 L54 74 L92 74 L112 98" fill="none" stroke="#1E293B" stroke-width="6" stroke-linecap="round"/>
            <path d="M44 72 L86 72 L98 54 L108 56 L96 82 L42 82 Z" fill="#2563EB" stroke="#1E3A8A" stroke-width="2"/>
            <path d="M62 72 L66 44 L84 46 L86 68 Z" fill="#1D4ED8"/>
            <path d="M68 72 L76 94 L88 94" fill="none" stroke="#1E293B" stroke-width="7" stroke-linecap="round"/>
            <path d="M78 50 L98 56" fill="none" stroke="#1D4ED8" stroke-width="6" stroke-linecap="round"/>
            <circle cx="75" cy="30" r="13" fill="#0F172A"/>
            <path d="M77 25 L88 27 L87 34 L77 33 Z" fill="#38BDF8"/>
            <circle cx="106" cy="58" r="4" fill="#FACC15"/>
        </svg>
    </div>
</div>

