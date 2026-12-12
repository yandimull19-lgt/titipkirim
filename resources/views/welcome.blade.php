<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{width:100%;height:100vh;overflow:hidden;background:#e5f1ff;font-family:'Plus Jakarta Sans',sans-serif}
        .canvas-stage{
            position:relative;
            width:100vw;
            height:100vh;
            background:url("{{ file_exists(public_path('images/hero-final.jpg')) ? asset('images/hero-final.jpg') : asset('images/hero-referensi.png') }}") center / 100% 100% no-repeat;
        }
        .hotspot{position:absolute;display:block;border-radius:9999px;cursor:pointer;transition:background .15s;z-index:10}
        .hotspot:hover{background:rgba(255,255,255,.18)}
        .hs-brand{top:1.8%;left:4.5%;width:17.5%;height:7%;border-radius:12px}
        .hs-beranda{top:2.3%;left:29.3%;width:8.2%;height:5.2%}
        .hs-tentang{top:2.3%;left:38.2%;width:6.8%;height:5.2%}
        .hs-fitur{top:2.3%;left:45.4%;width:5.5%;height:5.2%}
        .hs-panduan{top:2.3%;left:51.5%;width:6.8%;height:5.2%}
        .hs-kontak{top:2.3%;left:58.9%;width:6.2%;height:5.2%}
        .hs-masuk{top:2.2%;left:76.7%;width:8%;height:5.5%}
        .hs-daftar{top:2.2%;left:85.4%;width:11%;height:5.5%}
        .hs-mulai{top:55.1%;left:5.1%;width:18.3%;height:6.6%}
        .hs-carakerja{top:55.1%;left:24.2%;width:12.6%;height:6.6%}

        .mull-card-overlay{
            position:absolute;
            top:64.2%;
            left:5.2%;
            width:22.2%;
            height:12.6%;
            background:#ffffff;
            border-radius:14px;
            display:flex;
            align-items:center;
            gap:.65rem;
            padding:.45rem .65rem;
            z-index:15;
            box-shadow:0 4px 14px rgba(15,23,42,.06);
        }
        .mull-photo{
            width:54px;
            height:54px;
            border-radius:12px;
            object-fit:cover;
            object-position:center 18%;
            border:2px solid #2563eb;
            flex-shrink:0;
        }
        .mull-text h4{font-size:.82rem;font-weight:800;color:#091736;line-height:1.15}
        .mull-verified{font-size:.64rem;font-weight:700;color:#16a34a;margin-top:2px}
        .mull-rating{font-size:.62rem;color:#475569;font-weight:600;margin-top:1px}
        .mull-route{
            display:inline-block;
            font-size:.58rem;
            font-weight:700;
            color:#1d63ed;
            background:#eff6ff;
            border:1px solid #bfdbfe;
            padding:1px 6px;
            border-radius:6px;
            margin-top:3px;
        }
    </style>
</head>
<body>
    <div class="canvas-stage">
        <a href="{{ url('/') }}" class="hotspot hs-brand" title="TitipKirim"></a>
        <a href="{{ url('/') }}" class="hotspot hs-beranda" title="Beranda"></a>
        <a href="#tentang" class="hotspot hs-tentang" title="Tentang"></a>
        <a href="#fitur" class="hotspot hs-fitur" title="Fitur"></a>
        <a href="#panduan" class="hotspot hs-panduan" title="Panduan"></a>
        <a href="#kontak" class="hotspot hs-kontak" title="Kontak"></a>

        @auth
            <a href="{{ url('/dashboard') }}" class="hotspot hs-daftar" title="Dashboard"></a>
        @else
            <a href="{{ route('login') }}" class="hotspot hs-masuk" title="Masuk"></a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="hotspot hs-daftar" title="Daftar Sekarang"></a>
            @endif
        @endauth

        <a href="{{ Auth::check() ? url('/perjalanan') : route('register') }}" class="hotspot hs-mulai" title="Mulai Kirim Sekarang"></a>
        <a href="#panduan" class="hotspot hs-carakerja" title="Lihat Cara Kerja"></a>

        <div class="mull-card-overlay">
            <img src="{{ file_exists(public_path('images/mull-yandi.jpg')) ? asset('images/mull-yandi.jpg') : asset('images/titipkirim-showcase.png') }}" alt="Mull Yandi" class="mull-photo">
            <div class="mull-text">
                <h4>Mull Yandi</h4>
                <div class="mull-verified">&#10004; Traveler Terverifikasi</div>
                <div class="mull-rating">&#9733; 4.9 (142 Titipan) &bull; Mitra Aktif</div>
                <div class="mull-route">Rute: Jakarta - Surabaya</div>
            </div>
        </div>
    </div>
</body>
</html>
