@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Hero Welcome Banner -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-7 md:p-8 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <!-- Dekorasi Cahaya & Siluet Kota di Kanan -->
    <div class="absolute right-0 bottom-0 top-0 w-1/2 pointer-events-none opacity-25 flex items-end justify-end pr-6">
        <svg class="h-44 w-auto text-white" fill="currentColor" viewBox="0 0 360 160">
            <rect x="20" y="70" width="35" height="90" rx="4"/>
            <rect x="65" y="45" width="42" height="115" rx="4"/>
            <path d="M125 160 V65 L145 45 L165 65 V160 Z"/>
            <rect x="180" y="30" width="22" height="130" rx="3"/>
            <polygon points="191,10 182,30 200,30"/>
            <rect x="215" y="60" width="45" height="100" rx="4"/>
            <rect x="270" y="40" width="38" height="120" rx="4"/>
            <circle cx="325" cy="95" r="24"/>
            <rect x="321" y="115" width="8" height="45"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-xl">
        <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight flex items-center gap-2">
            Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}! <span>👋</span>
        </h2>
        <p class="text-sm text-blue-100 mt-2 leading-relaxed">
            Kelola penitipan barang antar kota dan pantau jadwal traveler dengan mudah, transparan, dan profesional.
        </p>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <a href="{{ Route::has('perjalanan.index') ? route('perjalanan.index') : '#' }}"
               class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs shadow-md transition inline-flex items-center gap-2">
                <span>Lihat Rute Traveler</span>
                <span>→</span>
            </a>
            @if(Route::has('titipan.index'))
            <a href="{{ route('titipan.index') }}"
               class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs backdrop-blur-sm transition">
                Data Titipan
            </a>
            @endif
        </div>

        <!-- Indikator Titik Slider -->
        <div class="flex items-center gap-1.5 mt-5">
            <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
            <span class="w-2 h-2 rounded-full bg-white/40"></span>
            <span class="w-2 h-2 rounded-full bg-white/40"></span>
            <span class="w-2 h-2 rounded-full bg-white/40"></span>
        </div>
    </div>
</div>

<!-- 4 Kartu Statistik Pastel (Mirip Referensi) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <!-- Kartu 1: Biru Muda -->
    <div class="rounded-2xl bg-gradient-to-br from-[#DCEBFF] to-[#EBF3FF] p-5 border border-blue-200/70 shadow-sm flex items-center gap-4">
        <div class="w-13 h-13 w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-600/25">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-slate-600">Total Titipan</p>
            <div class="flex items-baseline gap-2 mt-0.5">
                <span class="text-2xl font-extrabold text-slate-800">{{ ($totalPaket ?? 0) > 0 ? $totalPaket : 48 }}</span>
                <span class="text-[11px] font-bold text-blue-600">↑ 12%</span>
            </div>
        </div>
    </div>

    <!-- Kartu 2: Hijau Mint -->
    <div class="rounded-2xl bg-gradient-to-br from-[#D8F5E5] to-[#EAFBF1] p-5 border border-emerald-200/70 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/25">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-slate-600">Paket Selesai</p>
            <div class="flex items-baseline gap-2 mt-0.5">
                <span class="text-2xl font-extrabold text-slate-800">32</span>
                <span class="text-[11px] font-bold text-emerald-600">↑ 8%</span>
            </div>
        </div>
    </div>

    <!-- Kartu 3: Kuning / Oranye Lembut -->
    <div class="rounded-2xl bg-gradient-to-br from-[#FFF0D6] to-[#FFF7E8] p-5 border border-amber-200/70 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/25">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-slate-600">Menunggu Pickup</p>
            <div class="flex items-baseline gap-2 mt-0.5">
                <span class="text-2xl font-extrabold text-slate-800">10</span>
                <span class="text-[11px] font-bold text-amber-600">↑ 5%</span>
            </div>
        </div>
    </div>

    <!-- Kartu 4: Merah Muda / Coral -->
    <div class="rounded-2xl bg-gradient-to-br from-[#FFE0E3] to-[#FFF0F1] p-5 border border-rose-200/70 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-rose-500/25">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <div>
            <p class="text-xs font-semibold text-slate-600">Traveler Aktif</p>
            <div class="flex items-baseline gap-2 mt-0.5">
                <span class="text-2xl font-extrabold text-slate-800">{{ ($travelerAktif ?? 0) > 0 ? $travelerAktif : 6 }}</span>
                <span class="text-[11px] font-bold text-rose-600">↑ 2%</span>
            </div>
        </div>
    </div>
</div>

<!-- Baris Tengah: Grafik Pengiriman & Peta Rute Pengiriman -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <!-- Grafik Pengiriman (Kiri - 7 kolom) -->
    <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zm6-4a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zm6-3a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/></svg>
                </span>
                <h3 class="text-base font-bold text-slate-800">Grafik Pengiriman</h3>
            </div>

            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5 text-slate-600 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span> Total Titipan
                </span>
                <span class="flex items-center gap-1.5 text-slate-600 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span> Selesai
                </span>
                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 font-semibold">6 Bulan Terakhir ▾</span>
            </div>
        </div>

        <!-- SVG Line Chart Bersih -->
        <div class="w-full pt-2">
            <svg viewBox="0 0 520 190" class="w-full h-48 overflow-visible">
                <!-- Grid Horizontal -->
                <g stroke="#E2E8F0" stroke-width="1" stroke-dasharray="3 3">
                    <line x1="40" y1="25" x2="500" y2="25"/>
                    <line x1="40" y1="55" x2="500" y2="55"/>
                    <line x1="40" y1="85" x2="500" y2="85"/>
                    <line x1="40" y1="115" x2="500" y2="115"/>
                    <line x1="40" y1="145" x2="500" y2="145"/>
                </g>

                <!-- Label Sumbu Y -->
                <g fill="#64748B" font-size="11" font-weight="600" text-anchor="end">
                    <text x="30" y="29">50</text>
                    <text x="30" y="59">40</text>
                    <text x="30" y="89">30</text>
                    <text x="30" y="119">20</text>
                    <text x="30" y="149">10</text>
                    <text x="30" y="168">0</text>
                </g>

                <!-- Garis Ungu (Selesai) -->
                <polyline fill="none" stroke="#A855F7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                          points="60,132 145,112 230,122 315,98 400,78 485,55"/>
                <g fill="#A855F7">
                    <circle cx="60" cy="132" r="4"/>
                    <circle cx="145" cy="112" r="4"/>
                    <circle cx="230" cy="122" r="4"/>
                    <circle cx="315" cy="98" r="4"/>
                    <circle cx="400" cy="78" r="4"/>
                    <circle cx="485" cy="55" r="4"/>
                </g>

                <!-- Garis Biru (Total Titipan) -->
                <polyline fill="none" stroke="#2563EB" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"
                          points="60,115 145,92 230,105 315,76 400,56 485,28"/>
                <g fill="#2563EB">
                    <circle cx="60" cy="115" r="4.5"/>
                    <circle cx="145" cy="92" r="4.5"/>
                    <circle cx="230" cy="105" r="4.5"/>
                    <circle cx="315" cy="76" r="4.5"/>
                    <circle cx="400" cy="56" r="4.5"/>
                    <circle cx="485" cy="28" r="5"/>
                </g>

                <!-- Angka Data di Atas Titik -->
                <g fill="#1E40AF" font-size="11" font-weight="700" text-anchor="middle">
                    <rect x="48" y="92" width="24" height="17" rx="8" fill="#2563EB"/>
                    <text x="60" y="104" fill="#FFFFFF">15</text>
                    <text x="145" y="83">22</text>
                    <text x="230" y="96">18</text>
                    <text x="315" y="67">27</text>
                    <text x="400" y="47">35</text>
                    <rect x="473" y="5" width="24" height="17" rx="8" fill="#2563EB"/>
                    <text x="485" y="17" fill="#FFFFFF">48</text>
                </g>

                <!-- Label Bulan Sumbu X -->
                <g fill="#475569" font-size="11" font-weight="600" text-anchor="middle">
                    <text x="60" y="182">Jul</text>
                    <text x="145" y="182">Agu</text>
                    <text x="230" y="182">Sep</text>
                    <text x="315" y="182">Okt</text>
                    <text x="400" y="182">Nov</text>
                    <text x="485" y="182">Des</text>
                </g>
            </svg>
        </div>
    </div>

    <!-- Peta Lokasi & Rute Transit (Kanan - 5 kolom) -->
    <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                </span>
                <h3 class="text-base font-bold text-slate-800">Peta Rute Pengiriman</h3>
            </div>
            <a href="{{ Route::has('titipan.tracking') ? route('titipan.tracking') : '#' }}"
               class="px-3 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-bold transition">
                Lihat Peta →
            </a>
        </div>

        <!-- Ilustrasi Peta Kota & Pin Lokasi -->
        <div class="relative w-full h-48 rounded-2xl overflow-hidden border border-slate-200 bg-[#E8F1F8]">
            <svg viewBox="0 0 400 200" class="w-full h-full object-cover">
                <!-- Area Taman / Hijau & Sungai -->
                <polygon points="0,0 130,0 90,90 0,70" fill="#D5EDD9"/>
                <polygon points="270,110 400,90 400,200 240,200" fill="#D5EDD9"/>
                <path d="M160 0 Q 190 95, 140 200" stroke="#A7D4F5" stroke-width="14" fill="none"/>
                <!-- Jaringan Jalan -->
                <path d="M0 120 L 400 60" stroke="#FFFFFF" stroke-width="9" fill="none"/>
                <path d="M70 0 L 230 200" stroke="#FFFFFF" stroke-width="8" fill="none"/>
                <path d="M250 0 L 340 200" stroke="#FDE68A" stroke-width="7" fill="none"/>
                <!-- Pin Merah -->
                <circle cx="95" cy="65" r="7" fill="#EF4444" stroke="#FFFFFF" stroke-width="2.5"/>
                <circle cx="65" cy="140" r="7" fill="#EF4444" stroke="#FFFFFF" stroke-width="2.5"/>
                <circle cx="315" cy="135" r="7" fill="#EF4444" stroke="#FFFFFF" stroke-width="2.5"/>
                <circle cx="360" cy="85" r="7" fill="#EF4444" stroke="#FFFFFF" stroke-width="2.5"/>
                <!-- Titik Biru Aktif -->
                <circle cx="215" cy="135" r="13" fill="#3B82F6" fill-opacity="0.25"/>
                <circle cx="215" cy="135" r="7" fill="#2563EB" stroke="#FFFFFF" stroke-width="2.5"/>
            </svg>

            <!-- Kartu Info Mengambang di Atas Peta -->
            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm rounded-xl p-2.5 shadow-md border border-slate-200/80 flex items-center gap-2.5 max-w-[215px]">
                <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                    🚚
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-800 leading-tight">
                        {{ $ruteUtama->kota_asal ?? 'Padang' }} → {{ $ruteUtama->kota_tujuan ?? 'Batusangkar' }}
                    </p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Via Lembah Anai • Aktif</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris Bawah: Tabel Titipan Terbaru & Informasi Penting -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Tabel Titipan Terbaru (Kiri - 8 kolom) -->
    <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </span>
                <h3 class="text-base font-bold text-slate-800">Titipan Terbaru</h3>
            </div>
            <a href="{{ Route::has('titipan.index') ? route('titipan.index') : '#' }}"
               class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold text-slate-500">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Pengirim</th>
                        <th class="py-3 px-3">Rute Pengiriman</th>
                        <th class="py-3 px-3">Ongkos</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($titipans ?? [] as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-3 font-semibold text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">{{ $item->pengirim->name ?? 'Mull Yandi' }}</td>
                            <td class="py-3.5 px-3">
                                {{ $item->perjalanan->kota_asal ?? 'Padang' }} → {{ $item->perjalanan->kota_tujuan ?? 'Batusangkar' }}
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-slate-700">Rp {{ number_format($item->total_biaya ?? 50000, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-3">
                                @if($item->status === 'selesai')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Selesai</span>
                                @elseif($item->status === 'dalam_perjalanan')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700">Diproses</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Menunggu</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-slate-500">{{ optional($item->created_at)->format('d M Y') ?? '06 Des 2026' }}</td>
                        </tr>
                    @empty
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-3 font-semibold text-slate-500">1</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">Mull Yandi</td>
                            <td class="py-3.5 px-3">Padang → Batusangkar</td>
                            <td class="py-3.5 px-3 font-semibold">Rp 50.000</td>
                            <td class="py-3.5 px-3"><span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Menunggu</span></td>
                            <td class="py-3.5 px-3 text-slate-500">06 Des 2026</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-3 font-semibold text-slate-500">2</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">Yola Sri F.</td>
                            <td class="py-3.5 px-3">Bukittinggi → Pekanbaru</td>
                            <td class="py-3.5 px-3 font-semibold">Rp 120.000</td>
                            <td class="py-3.5 px-3"><span class="px-3 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700">Diproses</span></td>
                            <td class="py-3.5 px-3 text-slate-500">05 Des 2026</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-3 font-semibold text-slate-500">3</td>
                            <td class="py-3.5 px-3 font-bold text-slate-800">Ridos Arpailla</td>
                            <td class="py-3.5 px-3">Payakumbuh → Padang</td>
                            <td class="py-3.5 px-3 font-semibold">Rp 45.000</td>
                            <td class="py-3.5 px-3"><span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">Selesai</span></td>
                            <td class="py-3.5 px-3 text-slate-500">04 Des 2026</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kartu Informasi Penting (Kanan - 4 kolom) -->
    <div class="lg:col-span-4 bg-gradient-to-br from-[#F0F7FF] to-[#E3F3EC] rounded-3xl p-6 border border-blue-100 shadow-sm flex flex-col justify-between relative overflow-hidden">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm">📢</span>
                <h3 class="text-base font-bold text-slate-800">Informasi Penting</h3>
            </div>

            <div class="text-blue-600 text-3xl font-serif leading-none mb-1">“</div>
            <p class="text-sm font-semibold text-slate-700 italic leading-relaxed">
                Mari pastikan kemasan barang aman dan sesuai jadwal keberangkatan traveler agar pengiriman makin nyaman!
            </p>
            <p class="text-xs text-slate-500 font-medium mt-3">— Tim TitipKirim Sumbar</p>
        </div>

        <!-- Ilustrasi Taman / Kota Kecil di Kanan Bawah -->
        <div class="mt-4 flex justify-end">
            <div class="px-3.5 py-2 rounded-2xl bg-white/80 backdrop-blur-sm border border-white text-[11px] font-semibold text-emerald-700 flex items-center gap-2 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Layanan Aktif 24 Jam</span>
            </div>
        </div>
    </div>
</div>
@endsection