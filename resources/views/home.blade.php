<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKirim - Titip Barang Lewat Perjalanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F3F6FB] text-slate-800 flex flex-col">

    <!-- Navbar -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/70 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-400 text-slate-900 font-extrabold text-sm flex items-center justify-center shadow-sm">
                    📦
                </div>
                <div>
                    <span class="font-extrabold text-base tracking-tight text-[#0F2C67] block leading-none">
                        TITIPKIRIM
                    </span>
                    <span class="text-[10px] font-medium text-slate-400 hidden sm:block">
                        Sistem Informasi Penitipan & Logistik Perjalanan
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition">
                        Ke Dashboard →
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-bold shadow-sm shadow-blue-900/15 transition">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-12 md:py-16">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                <!-- Kolom Kiri -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-100/80 text-[#0F388A] text-xs font-bold">
                        <span>🚀</span>
                        <span>Solusi Kirim Paket Antarkota Lebih Hemat & Terpantau</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#0B2358] leading-[1.18] tracking-tight">
                        Kirim Barang Lebih Cepat Lewat Perjalanan Traveler Terpercaya
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        TitipKirim menghubungkan pengirim barang antarkota dengan traveler yang memiliki ruang bagasi kosong. Hemat biaya, aman, dan terpantau dari penjemputan hingga tiba di tujuan.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-blue-600/25 transition">
                                Buka Dashboard Saya →
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="px-6 py-3 rounded-xl bg-gradient-to-r from-[#0F388A] to-[#1D56C9] hover:opacity-95 text-white text-xs sm:text-sm font-bold shadow-md shadow-blue-900/20 transition">
                                Mulai Kirim / Jadi Traveler →
                            </a>
                            <a href="{{ route('login') }}"
                               class="px-6 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs sm:text-sm font-bold shadow-sm transition">
                                Sudah Punya Akun
                            </a>
                        @endauth
                    </div>

                    <!-- Highlight Ringkas -->
                    <div class="pt-4 grid grid-cols-3 gap-4 max-w-md border-t border-slate-200/80">
                        <div>
                            <p class="text-base sm:text-lg font-extrabold text-[#0F388A]">Antarkota</p>
                            <p class="text-[11px] text-slate-500">Rute fleksibel harian</p>
                        </div>
                        <div>
                            <p class="text-base sm:text-lg font-extrabold text-blue-600">Transparan</p>
                            <p class="text-[11px] text-slate-500">Tarif jelas per kg</p>
                        </div>
                        <div>
                            <p class="text-base sm:text-lg font-extrabold text-emerald-600">5 Tahap</p>
                            <p class="text-[11px] text-slate-500">Pelacakan real-time</p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Kartu Keunggulan -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-xl shadow-blue-950/5">
                        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#0F388A] to-[#2563EB] text-white flex items-center justify-center text-base shadow-sm">
                                ✨
                            </div>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-800">Kenapa Memilih TitipKirim?</h2>
                                <p class="text-[11px] text-slate-400">Keuntungan untuk pengirim maupun traveler</p>
                            </div>
                        </div>

                        <div class="space-y-3.5">
                            <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-slate-50/80 border border-slate-100">
                                <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-sm shrink-0">🧭</span>
                                <div>
                                    <h3 class="text-xs font-extrabold text-slate-800">Rute Fleksibel</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Jadwal keberangkatan setiap hari antarkota.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-slate-50/80 border border-slate-100">
                                <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-sm shrink-0">💰</span>
                                <div>
                                    <h3 class="text-xs font-extrabold text-slate-800">Tarif Transparan</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                        Biaya dihitung jelas per kilogram barang.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 rounded-2xl bg-slate