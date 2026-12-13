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
    </div></body>
</html>
