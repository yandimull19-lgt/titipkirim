@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Top Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-white tracking-tight">Dashboard</h1>
        <p class="text-xs text-slate-400 mt-1 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Live Platform Overview • Terakhir disinkron: {{ now()->format('H:i:s') }} WIB
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('perjalanan.index') }}"
           class="px-4 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-rose-500 hover:opacity-95 text-white text-xs font-semibold shadow-lg shadow-orange-500/25 transition flex items-center gap-1.5">
            <span>+</span> Buat Titipan
        </a>
        <a href="{{ route('perjalanan.index') }}"
           class="px-4 py-2 rounded-xl bg-cyan-500/10 border border-cyan-400/50 hover:bg-cyan-500/20 text-cyan-300 text-xs font-semibold transition flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Cari Traveler
        </a>
        <div class="px-3.5 py-2 rounded-xl glass-card text-xs text-slate-300 font-medium">
            {{ now()->translatedFormat('l, d M Y') }}
        </div>
    </div>
</div>

<!-- 4 Kartu KPI dengan Sparkline -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
    <!-- KPI 1 -->
    <div class="glass-card rounded-2xl p-5 border-t border-emerald-400/30">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-slate-400 font-medium">Total Ongkos Titip</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">+12%</span>
        </div>
        <p class="text-2xl font-extrabold text-white mb-3">Rp {{ number_format(($totalOngkos ?? 0) > 0 ? $totalOngkos : 12850000, 0, ',', '.') }}</p>
        <svg class="w-full h-9 stroke-emerald-400 fill-none" stroke-width="2.5" viewBox="0 0 200 40">
            <path stroke-linecap="round" d="M2 35 Q 25 22, 45 28 T 90 18 T 135 22 T 175 10 T 198 5"/>
        </svg>
    </div>

    <!-- KPI 2 -->
    <div class="glass-card rounded-2xl p-5 border-t border-rose-400/30">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-slate-400 font-medium">Paket Terkirim</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/15 text-rose-400 border border-rose-500/30">+18%</span>
        </div>
        <p class="text-2xl font-extrabold text-white mb-3">{{ ($totalPaket ?? 0) > 0 ? $totalPaket : 214 }} Paket</p>
        <svg class="w-full h-9 stroke-rose-400 fill-none" stroke-width="2.5" viewBox="0 0 200 40">
            <path stroke-linecap="round" d="M2 34 Q 30 18, 55 26 T 100 16 T 145 8 T 180 14 T 198 4"/>
        </svg>
    </div>

    <!-- KPI 3 -->
    <div class="glass-card rounded-2xl p-5 border-t border-cyan-400/30">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-slate-400 font-medium">Traveler Aktif</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/30">• Active</span>
        </div>
        <p class="text-2xl font-extrabold text-white mb-3">{{ ($travelerAktif ?? 0) > 0 ? $travelerAktif : 46 }} Perjalanan</p>
        <svg class="w-full h-9 stroke-cyan-400 fill-none" stroke-width="2.5" viewBox="0 0 200 40">
            <path stroke-linecap="round" d="M2 32 Q 25 20, 50 24 T 95 15 T 140 20 T 175 12 T 198 6"/>
        </svg>
    </div>

    <!-- KPI 4 -->
    <div class="glass-card rounded-2xl p-5 border-t border-sky-400/30">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-slate-400 font-medium">Rating Ekosistem</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">• Live</span>
        </div>
        <p class="text-2xl font-extrabold text-white mb-3"><span class="text-amber-400">★</span> 4.9/5</p>
        <svg class="w-full h-9 stroke-sky-400 fill-none" stroke-width="2" viewBox="0 0 200 40">
            <path stroke-linecap="round" d="M2 33 L 25 28 L 40 31 L 60 22 L 85 29 L 110 25 L 140 30 L 165 16 L 182 28 L 198 12"/>
        </svg>
    </div>
</div>

<!-- Visualisasi Rute Transit Aktif (Sumatera Barat) -->
<div class="mb-7">
    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Rute Transit Aktif (Sumatera Barat)</h2>
    <div class="glass-card rounded-2xl p-6 relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
            <!-- Kota Asal -->
            <div class="flex items-center gap-3">
                <div class="w-4 h-4 rounded-full bg-cyan-400 ring-8 ring-cyan-400/20"></div>
                <div>
                    <p class="text-base font-bold text-white">{{ $ruteUtama->kota_asal ?? 'Padang' }}</p>
                    <p class="text-xs text-slate-400">Sumatera Barat • Titik Jemput</p>
                </div>
            </div>

            <!-- Garis Jalur Transit -->
            <div class="flex-1 w-full flex flex-col items-center">
                <span class="text-[11px] font-semibold text-cyan-300 mb-1">Sedang Transit • Jarak ±98 km</span>
                <div class="w-full h-2 rounded-full bg-slate-800 relative flex items-center">
                    <div class="w-3/5 h-full rounded-l-full bg-gradient-to-r from-cyan-400 to-teal-400"></div>
                    <div class="w-2/5 h-full rounded-r-full bg-gradient-to-r from-orange-400 to-rose-500 opacity-75"></div>
                    <!-- Ikon Paket Bergerak -->
                    <div class="absolute left-[58%] -translate-x-1/2 w-9 h-9 rounded-full bg-slate-900 border-2 border-orange-400 flex items-center justify-center shadow-lg shadow-orange-500/30">
                        🚚
                    </div>
                </div>
                <span class="mt-2 px-3 py-0.5 rounded-full bg-slate-800/90 border border-slate-700 text-[10px] text-slate-300">
                    Dalam Perjalanan via Lembah Anai – Padang Panjang
                </span>
            </div>

            <!-- Kota Tujuan -->
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-base font-bold text-white">{{ $ruteUtama->kota_tujuan ?? 'Batusangkar' }}</p>
                    <p class="text-xs text-slate-400">Kab. Tanah Datar • Tujuan Akhir</p>
                </div>
                <div class="w-4 h-4 rounded-full bg-rose-500 ring-8 ring-rose-500/20"></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pengiriman & Perjalanan Aktif -->
<div>
    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Pengiriman & Perjalanan Aktif</h2>
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-400 bg-slate-900/40">
                        <th class="py-3.5 px-5">ID</th>
                        <th class="py-3.5 px-5">Pengirim</th>
                        <th class="py-3.5 px-5">Traveler</th>
                        <th class="py-3.5 px-5">Rute Perjalanan</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5">Ongkos</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-sm">
                    @forelse($titipans ?? [] as $item)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="py-3.5 px-5 font-mono text-xs text-cyan-400">TK-{{ 1080 + $item->id }}</td>
                            <td class="py-3.5 px-5 font-medium text-white">{{ $item->pengirim->name ?? 'Mull Yandi' }}</td>
                            <td class="py-3.5 px-5 text-slate-300">{{ $item->perjalanan->traveler->name ?? 'Ridos Arpailla' }}</td>
                            <td class="py-3.5 px-5 text-slate-200">
                                {{ $item->perjalanan->kota_asal ?? 'Padang' }} <span class="text-cyan-400">→</span> {{ $item->perjalanan->kota_tujuan ?? 'Batusangkar' }}
                            </td>
                            <td class="py-3.5 px-5">
                                @if($item->status === 'selesai')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-300 border border-emerald-500/40">Selesai</span>
                                @elseif($item->status === 'dalam_perjalanan')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-cyan-500/15 text-cyan-300 border border-cyan-500/40">Dalam Perjalanan</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-500/15 text-amber-300 border border-amber-500/40">Menunggu Pickup</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-white">Rp {{ number_format($item->total_biaya ?? 50000, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <a href="{{ route('titipan.tracking') }}" class="px-3.5 py-1 rounded-lg bg-slate-800 hover:bg-cyan-500/20 border border-slate-700 hover:border-cyan-400/50 text-xs text-slate-200 transition">
                                    Pantau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <!-- Data Contoh Otomatis Jika Database Masih Kosong -->
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="py-3.5 px-5 font-mono text-xs text-cyan-400">TK-1082</td>
                            <td class="py-3.5 px-5 font-medium text-white">Mull Yandi</td>
                            <td class="py-3.5 px-5 text-slate-300">Ridos Arpailla</td>
                            <td class="py-3.5 px-5 text-slate-200">Padang <span class="text-cyan-400">→</span> Batusangkar</td>
                            <td class="py-3.5 px-5"><span class="px-3 py-1 rounded-full text-xs font-medium bg-cyan-500/15 text-cyan-300 border border-cyan-500/40">Dalam Perjalanan</span></td>
                            <td class="py-3.5 px-5 font-semibold text-white">Rp 50.000</td>
                            <td class="py-3.5 px-5 text-right"><a href="{{ route('titipan.tracking') }}" class="px-3.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs text-slate-200">Pantau</a></td>
                        </tr>
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="py-3.5 px-5 font-mono text-xs text-cyan-400">TK-1083</td>
                            <td class="py-3.5 px-5 font-medium text-white">Yola Sri F.</td>
                            <td class="py-3.5 px-5 text-slate-300">Ahmad</td>
                            <td class="py-3.5 px-5 text-slate-200">Bukittinggi <span class="text-cyan-400">→</span> Pekanbaru</td>
                            <td class="py-3.5 px-5"><span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-500/15 text-amber-300 border border-amber-500/40">Menunggu Pickup</span></td>
                            <td class="py-3.5 px-5 font-semibold text-white">Rp 120.000</td>
                            <td class="py-3.5 px-5 text-right"><a href="{{ route('titipan.tracking') }}" class="px-3.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-xs text-slate-200">Detail</a></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection