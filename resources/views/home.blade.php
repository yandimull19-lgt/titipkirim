<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{width:100%;height:100%;overflow-x:hidden;background:#e5f1ff;font-family:'Segoe UI',system-ui,sans-serif}
        .canvas-stage{
            position:relative;
            width:100%;
            max-width:1920px;
            aspect-ratio:16 / 9;
            margin:0 auto;
            background:url("{{ asset('images/hero-referensi.png') }}") center top / 100% 100% no-repeat;
        }
        /* Hotspot interaktif transparan tepat di atas tombol pada desain */
        .hotspot{position:absolute;display:block;border-radius:9999px;cursor:pointer;transition:background .15s}
        .hotspot:hover{background:rgba(255,255,255,.14)}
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
    </div>
</body>
</html>
