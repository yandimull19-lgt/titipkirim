@php
    $openOrders = \App\Models\Titipan::whereNull('traveler_id')
        ->orderByDesc('id')
        ->get()
        ->filter(function($o) {
            $skip = array_filter(explode(',', (string) ($o->ditolak_oleh ?? '')));
            return !in_array((string) auth()->id(), $skip);
        });
@endphp

<div id="bursaRuteTerbukaPanel" class="mb-6 rounded-2xl border border-blue-200 bg-blue-50/60 p-4">
    <div class="flex items-center justify-between mb-3">
        <div>
            <h3 class="text-sm font-extrabold text-blue-950">📢 Bursa Rute Pengiriman Tersedia (Pilih Ambil atau Lewati)</h3>
            <p class="text-xs text-blue-700">Order baru dari Pengirim yang belum diambil Traveler mana pun. Ambil jika searah dengan perjalanan Anda.</p>
        </div>
        <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-blue-600 text-white">{{ $openOrders->count() }} Order Terbuka</span>
    </div>

    @if($openOrders->isEmpty())
        <div class="text-xs text-slate-500 bg-white rounded-xl p-3 border border-blue-100">
            Belum ada permintaan rute baru yang menunggu Traveler saat ini.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($openOrders as $ord)
                @php
                    $oAsal = $ord->asal ?? $ord->kota_asal ?? '-';
                    $oTujuan = $ord->tujuan ?? $ord->kota_tujuan ?? '-';
                    $oBerat = floatval($ord->berat ?? $ord->berat_kg ?? 1) ?: 1;
                    $oTarifPengirim = (int) ($ord->tarif_dasar_pengirim ?? 0) ?: (int) round($oBerat * 15000);
                    $oPengirim = \App\Models\User::find($ord->user_id)->name ?? 'Pengirim';
                @endphp
                <div class="rounded-xl bg-white p-3.5 border border-blue-200 shadow-sm">
                    <div class="flex justify-between items-start gap-2 mb-2">
                        <div>
                            <span class="inline-block text-[10px] font-extrabold px-2 py-0.5 rounded bg-amber-100 text-amber-800 mb-1">MENUNGGU TRAVELER</span>
                            <div class="font-extrabold text-slate-900 text-sm">{{ $ord->nama_barang ?? $ord->barang ?? 'Paket Titipan' }} ({{ $oBerat }} kg)</div>
                            <div class="text-xs font-bold text-blue-700 mt-0.5">📍 {{ $oAsal }} → {{ $oTujuan }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[10px] text-slate-400">Tarif Dasar Pengirim</div>
                            <div class="text-sm font-extrabold text-emerald-700">Rp {{ number_format($oTarifPengirim, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="text-xs text-slate-600 mb-3">
                        Pengirim: <strong>{{ $oPengirim }}</strong> • Penerima: <strong>{{ $ord->nama_penerima ?? $ord->penerima ?? '-' }}</strong>
                    </div>

                    <form action="{{ route('titipan.ambil.rute', $ord->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input type="number" name="kos_jalan" min="0" step="1000" value="25000" required
                            class="w-32 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-bold"
                            placeholder="Kos Jalan (Rp)">
                        <button type="submit" class="flex-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold py-1.5 px-3 cursor-pointer">
                            ✅ Ambil Rute Ini
                        </button>
                    </form>
                    <form action="{{ route('titipan.lewati.rute', $ord->id) }}" method="POST" class="mt-1.5 text-right">
                        @csrf
                        <button type="submit" class="text-[11px] font-semibold text-slate-400 hover:text-rose-600 cursor-pointer">
                            ✕ Tidak Searah (Lewati)
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - TitipKirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EEF3FA;
            color: #1E293B;
        }
        .sidebar-navy {
            background: linear-gradient(180deg, #0A1D42 0%, #0E2A63 55%, #163E8C 100%);
        }
        .nav-active {
            background: linear-gradient(90deg, #2563EB 0%, #3B82F6 100%);
            box-shadow: 0 8px 20px -4px rgba(37, 99, 235, 0.45);
        }
    </style>
</head>
<body class="min-h-screen flex antialiased">

    @php
        $role = auth()->user()->role ?? 'pengirim';
    @endphp

    <!-- Sidebar Kiri (Navy Elegan) -->
    <aside class="w-64 sidebar-navy text-white flex flex-col justify-between shrink-0 fixed inset-y-0 left-0 z-30 rounded-r-3xl shadow-xl overflow-y-auto">
        <div class="p-6">
            <!-- Brand Logo -->
            <div class="flex flex-col items-center text-center mb-6 pt-2">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/30 mb-3">
                    <svg class="w-8 h-8 text-[#0A1D42]" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h1 class="text-xl font-extrabold tracking-wide text-white">TITIPKIRIM</h1>
                <p class="text-[11px] text-blue-200/80 leading-tight mt-1">Sistem Informasi Penitipan<br>& Logistik Perjalanan</p>
                <span class="mt-2.5 px-3 py-0.5 rounded-full bg-white/15 text-[10px] font-bold uppercase tracking-wider text-amber-300">
                    Role: {{ $role }}
                </span>
            </div>

            <!-- Menu Navigasi Sesuai Role -->
            <nav class="space-y-1.5 text-sm font-medium">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                    <span>Dashboard</span>
                </a>

                @if($role === 'admin')
                    <p class="px-4 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-blue-300/60">Manajemen Admin</p>

                    <a href="{{ route('admin.users') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Kelola Pengguna</span>
                    </a>

                    <a href="{{ route('admin.trips') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.trips*') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Data Perjalanan</span>
                    </a>

                    <a href="{{ route('titipan.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.index') || request()->routeIs('admin.shipments*') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Data Titipan</span>
                    </a>

                    <a href="{{ route('admin.transactions') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.transactions*') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <span>Transaksi & Bayar</span>
                    </a>

                    <a href="{{ route('titipan.tracking') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.tracking') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Lacak & Update Status</span>
                    </a>

                @elseif($role === 'traveler')
                    <p class="px-4 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-blue-300/60">Menu Traveler</p>

                    <a href="{{ route('perjalanan.mine') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('perjalanan.mine') || request()->routeIs('perjalanan.edit') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Perjalanan Saya</span>
                    </a>

                    <a href="{{ route('perjalanan.create') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('perjalanan.create') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span>Buat Jadwal Rute</span>
                    </a>

                    <a href="{{ route('titipan.incoming') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.incoming') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        <span>Titipan Masuk</span>
                    </a>

                    <a href="{{ route('titipan.updates') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.updates') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Update Pengiriman</span>
                    </a>

                @else
                    <p class="px-4 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-blue-300/60">Menu Pengirim</p>

                    <a href="{{ route('perjalanan.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('perjalanan.*') || request()->routeIs('titipan.create') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Rute Traveler</span>
                    </a>

                    <a href="{{ route('titipan.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.index') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Riwayat Titipan</span>
                    </a>

                    <a href="{{ route('titipan.payments') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.payments') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <span>Pembayaran</span>
                    </a>

                    <a href="{{ route('titipan.tracking') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('titipan.tracking') ? 'nav-active text-white font-semibold' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Lacak Barang</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Kartu Aksi Bawah Sesuai Role -->
        <!-- Tombol Chat Langsung Pojok Kanan Atas (Ala Shopee) -->
<button type="button" onclick="openShopeeChat()" title="Chat Langsung Pengirim / Traveler / Penerima"
        class="relative w-10 h-10 rounded-full bg-white hover:bg-blue-50 border border-slate-200/80 flex items-center justify-center text-slate-600 hover:text-[#0F388A] shadow-xs transition cursor-pointer shrink-0">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <span id="shopeeChatBadge" class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center shadow">0</span>
</button>
<div class="relative p-5 pt-2">
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 relative z-10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-blue-500/30 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white">Butuh Bantuan?</p>
                        <p class="text-[10px] text-blue-200">Hubungi Admin TitipKirim</p>
                    </div>
                </div>
                @if($role === 'traveler')
                    <a href="{{ route('perjalanan.create') }}"
                       class="w-full py-2 px-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-bold flex items-center justify-center gap-1.5 shadow-md transition">
                        <span>+ Tambah Rute</span>
                        <span>→</span>
                    </a>
                @else
                    <a href="{{ route('perjalanan.index') }}"
                       class="w-full py-2 px-3 rounded-xl bg-blue-500 hover:bg-blue-400 text-white text-xs font-semibold flex items-center justify-center gap-1.5 shadow-md transition">
                        <span>Buat Titipan</span>
                        <span>→</span>
                    </a>
                @endif
            </div>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="flex-1 ml-64 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="px-8 pt-5 pb-3 flex items-center justify-between gap-4">
            <!-- Search Input Terhubung ke Rute Perjalanan -->
            <form action="{{ route('perjalanan.index') }}" method="GET" class="relative w-full max-w-md">
                <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari rute kota atau traveler lalu tekan Enter..."
                       class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-white border border-slate-200/80 text-sm text-slate-700 placeholder-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30">
            </form>

            <!-- Notifikasi & Profil User -->
            <div class="flex items-center gap-4">
                <!-- Tombol Chat Langsung Pojok Kanan Atas (Ala Shopee) -->
<button type="button" onclick="openShopeeChat()" title="Chat Langsung Pengirim / Traveler / Penerima"
        class="relative w-10 h-10 rounded-full bg-white hover:bg-blue-50 border border-slate-200/80 flex items-center justify-center text-slate-600 hover:text-[#0F388A] shadow-xs transition cursor-pointer shrink-0">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <span id="shopeeChatBadge" class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center shadow">0</span>
</button>
<a href="{{ $role === 'traveler' ? route('titipan.incoming') : route('titipan.tracking') }}"
                   title="Lihat Aktivitas Pengiriman"
                   class="relative w-10 h-10 rounded-full bg-white border border-slate-200/80 flex items-center justify-center text-slate-600 hover:bg-slate-50 shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">3</span>
                </a>

                <div class="flex items-center gap-2.5 bg-white pl-2 pr-3.5 py-1.5 rounded-full border border-slate-200/80 shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-500 text-white font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="leading-tight">
                        <span class="block text-xs font-bold text-slate-700">{{ auth()->user()->name ?? 'User' }}</span>
                        <span class="block text-[10px] text-slate-400 capitalize">{{ $role }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" title="Keluar" class="text-[11px] text-rose-500 hover:text-rose-700 font-semibold ml-1.5 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Konten Halaman -->
        <main class="px-8 pb-10 pt-2 flex-1">
            @yield('content')
        </main>
    </div>


<!-- Floating Button + Modal Chat Langsung Ala Shopee -->
<button type="button" onclick="openShopeeChat()"
        class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-gradient-to-r from-[#0F388A] to-[#1D56C9] hover:brightness-110 text-white text-xs font-extrabold shadow-xl shadow-blue-900/25 transition cursor-pointer">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <span>Chat TitipKirim</span>
    <span id="shopeeChatFloatBadge" class="hidden px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px]">0</span>
</button>

<div id="shopeeChatModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-[1px] flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white w-full sm:max-w-3xl h-[85vh] sm:h-[540px] rounded-t-3xl sm:rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <!-- Header Modal Chat -->
        <div class="bg-gradient-to-r from-[#0F388A] to-[#1D56C9] px-5 py-3.5 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-white/15 flex items-center justify-center font-extrabold">&#128172;</div>
                <div>
                    <h3 class="text-sm font-extrabold leading-tight">Chat Langsung TitipKirim</h3>
                    <p class="text-[11px] text-blue-100">Komunikasi langsung Pengirim, Traveler &amp; Penerima per No. Resi</p>
                </div>
            </div>
        <div id="chatChannelBar" style="display:flex; gap:0.4rem; padding:0.5rem 0.85rem; background:#f8fafc; border-radius:0.85rem; flex-wrap:nowrap; align-items:center; white-space:nowrap;">
            @php $uRole = auth()->user()->role ?? 'pengirim'; @endphp
            <span style="font-size:0.72rem; font-weight:700; color:#64748b; margin-right:0.25rem;">Saluran Chat:</span>
            @if($uRole === 'admin')
                <button type="button" onclick="setChatChannel('admin_pengirim', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#1d4ed8; color:#fff; border:none; cursor:pointer;">📦 Admin ↔ Pengirim</button>
                <button type="button" onclick="setChatChannel('admin_penerima', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#e2e8f0; color:#334155; border:none; cursor:pointer;">🏠 Admin ↔ Penerima</button>
            @elseif($uRole === 'traveler')
                <button type="button" onclick="setChatChannel('pengirim_traveler', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#1d4ed8; color:#fff; border:none; cursor:pointer;">📦 Kurir ↔ Pengirim</button>
                <button type="button" onclick="setChatChannel('traveler_penerima', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#e2e8f0; color:#334155; border:none; cursor:pointer;">🏠 Kurir ↔ Penerima</button>
            @else
                <button type="button" onclick="setChatChannel('pengirim_traveler', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#1d4ed8; color:#fff; border:none; cursor:pointer;">🚗 Pengirim ↔ Kurir</button>
                <button type="button" onclick="setChatChannel('admin_pengirim', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#e2e8f0; color:#334155; border:none; cursor:pointer;">🛡️ Pengirim ↔ Admin</button>
            @endif
            <input type="hidden" id="activeChatChannel" name="channel" value="{{ $uRole === 'admin' ? 'admin_pengirim' : 'pengirim_traveler' }}">
        </div>
        <script>
            window.setChatChannel = function(ch, btn) {
                const inp = document.getElementById('activeChatChannel');
                if (inp) inp.value = ch;
                document.querySelectorAll('.chat-ch-btn').forEach(b => {
                    b.style.background = '#e2e8f0';
                    b.style.color = '#334155';
                });
                if (btn) {
                    btn.style.background = '#1d4ed8';
                    btn.style.color = '#fff';
                }
                const placeholderMap = {
                    'admin_pengirim': 'Tulis pesan Admin untuk Pengirim...',
                    'admin_penerima': 'Tulis pesan Admin untuk Penerima...',
                    'pengirim_traveler': 'Tulis pesan koordinasi Pengirim ↔ Kurir...',
                    'traveler_penerima': 'Tulis pesan koordinasi Kurir ↔ Penerima...'
                };
                const msgInput = document.querySelector('input[placeholder*="Tulis pesan"]');
                if (msgInput && placeholderMap[ch]) msgInput.placeholder = placeholderMap[ch];
                const targetBadge = document.getElementById('activeChannelTargetLabel');
                const targetNames = {
                    'admin_pengirim': '🔒 Ruang Privat: Admin ↔ Pengirim',
                    'admin_penerima': '🔒 Ruang Privat: Admin ↔ Penerima',
                    'pengirim_traveler': '🔒 Ruang Privat: Pengirim ↔ Kurir / Traveler',
                    'traveler_penerima': '🔒 Ruang Privat: Kurir / Traveler ↔ Penerima'
                };
                if (targetBadge && targetNames[ch]) targetBadge.textContent = targetNames[ch];
                if (typeof loadChatMessages === 'function') loadChatMessages();
                else if (typeof fetchMessages === 'function') fetchMessages();
            };
        </script>
            <button type="button" onclick="closeShopeeChat()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center cursor-pointer">&#10005;</button>
        </div>

        <!-- Body Chat: Kiri Daftar Paket, Kanan Ruang Obrolan -->
        <div class="flex-1 flex overflow-hidden">
            <!-- Daftar Room per Resi -->
            <div class="w-1/3 border-r border-slate-200 bg-slate-50/70 overflow-y-auto" id="chatRoomList">
                <div class="p-4 text-xs text-slate-400 text-center">Memuat daftar obrolan...</div>
            </div>

            <!-- Area Pesan -->
            <div class="w-2/3 flex flex-col bg-[#F4F7FB]">
                <div id="chatActiveHeader" class="px-4 py-2.5 bg-white border-b border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p id="chatActiveTitle" class="text-xs font-extrabold text-slate-800">Pilih paket titipan di sebelah kiri</p>
                        <p id="chatActiveSub" class="text-[11px] text-slate-500">Klik salah satu resi untuk mulai berkirim pesan</p>
                    </div>
                </div>

                <div id="chatMessagesBox" class="flex-1 p-4 overflow-y-auto space-y-2.5">
                    <div class="h-full flex items-center justify-center text-xs text-slate-400 text-center px-6">
                        Pilih nomor resi di panel kiri untuk melihat &amp; membalas chat secara langsung di dalam aplikasi.
                    </div>
                </div>

                <!-- Quick Replies ala Shopee -->
                <div id="chatQuickReplies" class="hidden px-3 py-1.5 bg-white border-t border-slate-100 flex gap-1.5 overflow-x-auto">
                    <button type="button" onclick="kirimCepat('Halo, posisi paket saat ini sudah sampai mana ya?')" class="shrink-0 px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold cursor-pointer">Posisi paket dimana?</button>
                    <button type="button" onclick="kirimCepat('Barang sudah siap dijemput di titik awal.')" class="shrink-0 px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold cursor-pointer">Barang siap dijemput</button>
                    <button type="button" onclick="kirimCepat('Terima kasih, paket sudah diterima dengan aman!')" class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold cursor-pointer">Paket sudah diterima</button>
                </div>

                <!-- Input Kirim Pesan -->
                <form id="chatSendForm" onsubmit="submitShopeeChat(event)" class="hidden p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                    <input type="text" id="chatInputText" placeholder="Tulis pesan untuk Traveler / Penerima..." autocomplete="off"
                           class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-blue-500">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-extrabold transition cursor-pointer">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let activeChatTitipanId = null;
let chatPollTimer = null;

function openShopeeChat(titipanId = null) {
    document.getElementById('shopeeChatModal').classList.remove('hidden');
    loadChatRooms(titipanId);
    if (chatPollTimer) clearInterval(chatPollTimer);
    chatPollTimer = setInterval(() => {
        if (activeChatTitipanId) loadChatMessages(activeChatTitipanId, false);
    }, 4000);
}

function closeShopeeChat() {
    document.getElementById('shopeeChatModal').classList.add('hidden');
    if (chatPollTimer) clearInterval(chatPollTimer);
}

function updateChatBadges(count) {
    ['shopeeChatBadge', 'shopeeChatFloatBadge'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        if (count > 0) {
            el.textContent = count;
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    });
}

async function loadChatRooms(autoSelectId = null) {
    try {
        const res = await fetch('/chat/rooms' + (autoSelectId ? '?titipan_id=' + autoSelectId : ''), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        updateChatBadges(data.unread || 0);

        const listEl = document.getElementById('chatRoomList');
        if (!data.rooms || data.rooms.length === 0) {
            listEl.innerHTML = '<div class="p-4 text-xs text-slate-400 text-center">Belum ada transaksi titipan untuk dichat.</div>';
            return;
        }

        listEl.innerHTML = data.rooms.map(r => `
            <button type="button" onclick="selectChatRoom(${r.titipan_id}, '${r.resi} • ${r.nama_barang.replace(/'/g, "\\'")}', 'Rute: ${r.rute} | Kurir: ${r.traveler.replace(/'/g, "\\'")} | Penerima: ${r.penerima.replace(/'/g, "\\'")}')"
                    class="w-full text-left p-3 border-b border-slate-200/70 hover:bg-white transition cursor-pointer ${activeChatTitipanId == r.titipan_id ? 'bg-white border-l-4 border-l-blue-700' : ''}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] font-extrabold text-blue-800">${r.resi}</span>
                    ${r.unread > 0 ? `<span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[9px] font-bold">${r.unread}</span>` : `<span class="text-[10px] text-slate-400">${r.last_time}</span>`}
                </div>
                <p class="text-xs font-bold text-slate-800 truncate mt-0.5">${r.nama_barang}</p>
                <p class="text-[10px] text-slate-500 truncate">${r.rute}</p>
                <p class="text-[11px] text-slate-400 truncate mt-1">${r.last_message}</p>
            </button>
        `).join('');

        const targetId = autoSelectId || activeChatTitipanId || data.rooms[0].titipan_id;
        const targetRoom = data.rooms.find(x => x.titipan_id == targetId) || data.rooms[0];
        if (targetRoom) {
            selectChatRoom(targetRoom.titipan_id, `${targetRoom.resi} • ${targetRoom.nama_barang}`, `Rute: ${targetRoom.rute} | Kurir: ${targetRoom.traveler} | Penerima: ${targetRoom.penerima}`);
        }
    } catch (e) {}
}

function selectChatRoom(id, title, sub) {
    activeChatTitipanId = id;
    document.getElementById('chatActiveTitle').textContent = title;
    document.getElementById('chatActiveSub').textContent = sub;
    document.getElementById('chatSendForm').classList.remove('hidden');
    document.getElementById('chatQuickReplies').classList.remove('hidden');
    loadChatMessages(id, true);
}

async function loadChatMessages(id, scrollBottom = true) {
    const res = await fetch(`/chat/${id}/messages`, { credentials: "same-origin", headers: { "Accept": "application/json" } });
    const data = await res.json();
    const box = document.getElementById('chatMessagesBox');

    if (!data.messages || data.messages.length === 0) {
        box.innerHTML = '<div class="h-full flex items-center justify-center text-xs text-slate-400 text-center">Belum ada pesan. Kirim pesan pertama untuk koordinasi pengiriman!</div>';
        return;
    }

    box.innerHTML = data.messages.map(m => `
        <div class="flex flex-col ${m.is_me ? 'items-end' : 'items-start'} group">
            <span class="text-[10px] text-slate-400 mb-0.5 px-1">${m.is_me ? 'Anda' : m.nama} (${m.peran}) • ${m.waktu}</span>
            <div class="max-w-[80%] px-3.5 py-2 rounded-2xl text-xs leading-relaxed shadow-2xs ${m.is_me ? 'bg-[#0F388A] text-white rounded-br-xs' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-xs'}">
                <span id="msgText_${m.id}">${m.isi}</span>
            </div>
            ${m.is_me ? `
                <div class="flex items-center gap-2 mt-1 px-1">
                    <button type="button" onclick="editShopeeChat(${m.id})"
                            class="text-[10px] font-bold text-blue-600 hover:text-blue-800 hover:underline cursor-pointer">
                        Edit
                    </button>
                    <span class="text-slate-300 text-[10px]">•</span>
                    <button type="button" onclick="hapusShopeeChat(${m.id})"
                            class="text-[10px] font-bold text-rose-500 hover:text-rose-700 hover:underline cursor-pointer">
                        Hapus
                    </button>
                </div>
            ` : ''}
        </div>
    `).join('');

    if (scrollBottom) {
        box.scrollTop = box.scrollHeight;
    }
}

async function editShopeeChat(pesanId) {
    const spanEl = document.getElementById('msgText_' + pesanId);
    const teksLama = spanEl ? spanEl.textContent.trim() : '';
    const teksBaru = prompt('Edit pesan chat:', teksLama);
    if (teksBaru === null || teksBaru.trim() === '' || teksBaru.trim() === teksLama) return;

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    await fetch(`/chat/message/${pesanId}`, {
        method: 'PUT',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ isi_pesan: teksBaru.trim() })
    });

    await loadChatMessages(activeChatTitipanId, false);
    loadChatRooms(activeChatTitipanId);
}

async function hapusShopeeChat(pesanId) {
    if (!confirm('Hapus pesan ini dari obrolan?')) return;

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    await fetch(`/chat/message/${pesanId}`, {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        }
    });

    await loadChatMessages(activeChatTitipanId, false);
    loadChatRooms(activeChatTitipanId);
}

function kirimCepat(teks) {
    document.getElementById('chatInputText').value = teks;
    document.getElementById('chatSendForm').dispatchEvent(new Event('submit'));
}

async function submitShopeeChat(e) {
    e.preventDefault();
    const input = document.getElementById('chatInputText');
    const isi = input.value.trim();
    if (!isi || !activeChatTitipanId) return;

    input.value = '';
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    await fetch(`/chat/${activeChatTitipanId}/send`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ isi_pesan: isi })
    });

    await loadChatMessages(activeChatTitipanId, true);
    loadChatRooms(activeChatTitipanId);
}

document.addEventListener('DOMContentLoaded', () => {
    fetch('/chat/rooms' + (autoSelectId ? '?titipan_id=' + autoSelectId : ''), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } }).then(r => r.json()).then(d => updateChatBadges(d.unread || 0)).catch(() => {});
});
</script>

<script>
window.updateChatPartnerSubtitle = function() {
    const ch = document.getElementById('activeChatChannel')?.value || 'pengirim_traveler';
    const subEl = Array.from(document.querySelectorAll('div, p, span')).find(el =>
        el.children.length === 0 &&
        el.textContent.includes('Rute:') &&
        (el.textContent.includes('Kurir:') || el.textContent.includes('Lawan Chat:'))
    );
    if (!subEl) return;
    if (!subEl.dataset.origText) subEl.dataset.origText = subEl.textContent.trim();
    const orig = subEl.dataset.origText;
    const ruteStr = (orig.match(/Rute:\s*[^|]+/) || [''])[0].trim();
    const kurirStr = (orig.match(/Kurir:\s*[^|]+/) || ['Kurir: Mull Yandi'])[0].trim();
    const penerimaStr = (orig.match(/Penerima:\s*[^|]+/) || ['Penerima'])[0].trim();

    if (ch === 'admin_pengirim') {
        subEl.textContent = `${ruteStr} | Lawan Chat: Pengirim Paket`;
    } else if (ch === 'admin_penerima') {
        subEl.textContent = `${ruteStr} | Lawan Chat: ${penerimaStr}`;
    } else if (ch === 'pengirim_traveler') {
        const myRole = '{{ auth()->user()->role ?? "pengirim" }}';
        subEl.textContent = myRole === 'traveler' ? `${ruteStr} | Lawan Chat: Pengirim Paket` : `${ruteStr} | Lawan Chat: ${kurirStr}`;
    } else if (ch === 'traveler_penerima') {
        subEl.textContent = `${ruteStr} | Lawan Chat: ${penerimaStr}`;
    }
};

// Pastikan saat tombol saluran chat diklik, pesan langsung dimuat ulang untuk channel baru
window.setChatChannel = function(ch, btn) {
    const inp = document.getElementById('activeChatChannel');
    if (inp) inp.value = ch;
    document.querySelectorAll('.chat-ch-btn').forEach(b => {
        b.style.background = '#e2e8f0';
        b.style.color = '#334155';
    });
    if (btn) {
        btn.style.background = '#1d4ed8';
        btn.style.color = '#fff';
    }
    const placeholderMap = {
        'admin_pengirim': 'Tulis pesan Admin untuk Pengirim...',
        'admin_penerima': 'Tulis pesan Admin untuk Penerima...',
        'pengirim_traveler': 'Tulis pesan untuk Kurir / Traveler...',
        'traveler_penerima': 'Tulis pesan untuk Penerima...'
    };
    const msgInput = document.querySelector('input[placeholder*="Tulis pesan"]');
    if (msgInput && placeholderMap[ch]) msgInput.placeholder = placeholderMap[ch];

    window.updateChatPartnerSubtitle();
    if (typeof window.activeChatTitipanId !== 'undefined' && window.activeChatTitipanId && typeof loadChatMessages === 'function') {
        loadChatMessages(window.activeChatTitipanId);
    }
};

// Sisipkan channel aktif pada setiap fetch ke /chat/
(function() {
    const origFetch = window.fetch;
    window.fetch = function(url, opts = {}) {
        const ch = document.getElementById('activeChatChannel')?.value || 'pengirim_traveler';
        if (typeof url === 'string' && url.includes('/chat')) {
            if (!opts.method || opts.method.toUpperCase() === 'GET') {
                const sep = url.includes('?') ? '&' : '?';
                if (!url.includes('channel=')) url = url + sep + 'channel=' + encodeURIComponent(ch);
            } else if (opts.method.toUpperCase() === 'POST' && typeof opts.body === 'string') {
                try {
                    const bodyObj = JSON.parse(opts.body);
                    bodyObj.channel = ch;
                    opts.body = JSON.stringify(bodyObj);
                } catch (e) {}
            }
        }
        const p = origFetch.call(this, url, opts);
        p.then(() => setTimeout(window.updateChatPartnerSubtitle, 60)).catch(() => {});
        return p;
    };
})();
</script>
<script>
window.__lastKnownChatCount = window.__lastKnownChatCount ?? null;

window.showIncomingChatToast = function(senderName, text, channelLabel) {
    let toast = document.getElementById('titipkirimChatToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'titipkirimChatToast';
        toast.style.cssText = 'position:fixed; top:1.1rem; right:1.1rem; z-index:99999; background:#1e293b; color:#fff; padding:0.75rem 1rem; border-radius:0.85rem; box-shadow:0 10px 25px rgba(15,23,42,0.25); font-size:0.8rem; max-width:310px; display:none; cursor:pointer; border-left:4px solid #3b82f6;';
        toast.onclick = function() {
            toast.style.display = 'none';
            const chatBtn = Array.from(document.querySelectorAll('button')).find(b => b.textContent.includes('Chat TitipKirim'));
            if (chatBtn) chatBtn.click();
        };
        document.body.appendChild(toast);
    }
    toast.innerHTML = `<div style="font-weight:800; color:#93c5fd; font-size:0.72rem; margin-bottom:0.15rem;">💬 Pesan Masuk (${channelLabel})</div>
        <div style="font-weight:700;">${senderName}</div>
        <div style="color:#e2e8f0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${text}</div>`;
    toast.style.display = 'block';
    clearTimeout(window.__chatToastTimer);
    window.__chatToastTimer = setTimeout(() => { toast.style.display = 'none'; }, 4500);
};

window.updateChannelNotifBadges = function(unreadMap) {
    const channelNames = {
        'admin_pengirim': 'Admin ↔ Pengirim',
        'admin_penerima': 'Admin ↔ Penerima',
        'pengirim_traveler': 'Pengirim ↔ Kurir',
        'traveler_penerima': 'Kurir ↔ Penerima'
    };
    document.querySelectorAll('.chat-ch-btn').forEach(btn => {
        const onclickStr = btn.getAttribute('onclick') || '';
        const match = onclickStr.match(/setChatChannel\('([^']+)'/);
        if (!match) return;
        const ch = match[1];
        const count = (unreadMap && unreadMap[ch]) ? parseInt(unreadMap[ch], 10) : 0;

        let badge = btn.querySelector('.ch-unread-badge');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'ch-unread-badge';
                badge.style.cssText = 'display:inline-flex; align-items:center; justify-content:center; margin-left:0.4rem; min-width:1.15rem; height:1.15rem; padding:0 0.3rem; border-radius:9999px; background:#ef4444; color:#fff; font-size:0.65rem; font-weight:800;';
                btn.appendChild(badge);
            }
            badge.textContent = count;
        } else if (badge) {
            badge.remove();
        }
    });
};

// Pantau respons endpoint chat untuk memperbarui badge saluran & memunculkan toast saat ada pesan baru
(function() {
    const origFetch = window.fetch;
    window.fetch = async function(url, opts = {}) {
        const res = await origFetch.apply(this, arguments);
        if (typeof url === 'string' && url.includes('/chat')) {
            res.clone().json().then(data => {
                if (data && data.unread_by_channel) {
                    window.updateChannelNotifBadges(data.unread_by_channel);
                }
                const msgs = Array.isArray(data) ? data : (data.messages || null);
                if (Array.isArray(msgs)) {
                    const incoming = msgs.filter(m => !m.is_me);
                    if (window.__lastKnownChatCount !== null && incoming.length > window.__lastKnownChatCount) {
                        const newest = incoming[incoming.length - 1];
                        const chMap = {
                            'admin_pengirim': 'Admin ↔ Pengirim',
                            'admin_penerima': 'Admin ↔ Penerima',
                            'pengirim_traveler': 'Pengirim ↔ Kurir',
                            'traveler_penerima': 'Kurir ↔ Penerima'
                        };
                        window.showIncomingChatToast(
                            newest.nama || newest.sender_name || 'Pesan Baru',
                            newest.isi_pesan || newest.pesan || newest.message || '',
                            chMap[newest.channel] || 'TitipKirim'
                        );
                    }
                    window.__lastKnownChatCount = incoming.length;
                }
            }).catch(() => {});
        }
        return res;
    };
})();
</script>

</body>
</html>