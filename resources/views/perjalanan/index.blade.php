@extends('layouts.app')

@section('title', 'Cari Rute Traveler')

@section('content')
<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>🧭</span> Jadwal Perjalanan Aktif
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Cari Rute Traveler</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Temukan traveler terpercaya sesuai rute kota tujuan dan jadwal keberangkatanmu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto">
            <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 0.4rem; white-space: nowrap;">
        <a href="{{ url('/perjalanan-saya') }}"
               class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs backdrop-blur-sm transition inline-flex items-center gap-2">
                <span>📋</span>
                <span>Perjalanan Saya</span>
            </a>

            @if(Route::has('perjalanan.create'))
            <a href="{{ route('perjalanan.create') }}"
               class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs shadow-md transition inline-flex items-center gap-2">
                <span>+</span>
                <span>Buka Jadwal Perjalanan</span>
            </a>
            @endif
        </div>
    </div>
</div>

<!-- Kartu Form Filter Pencarian -->
<div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm mb-6">
    <form method="GET" action="{{ route('perjalanan.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <!-- Kota Asal -->
        <div class="md:col-span-3">
            <label for="kota_asal" class="block text-xs font-bold text-slate-700 mb-1.5">Kota Asal</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-blue-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v4m0 12v4M2 12h4m12 0h4"/></svg>
                </span>
                <input type="text" id="kota_asal" name="kota_asal" value="{{ request('kota_asal') }}"
                       placeholder="Contoh: Batusangkar"
                       class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Kota Tujuan -->
        <div class="md:col-span-3">
            <label for="kota_tujuan" class="block text-xs font-bold text-slate-700 mb-1.5">Kota Tujuan</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-rose-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <input type="text" id="kota_tujuan" name="kota_tujuan" value="{{ request('kota_tujuan') }}"
                       placeholder="Contoh: Padang"
                       class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Tanggal Berangkat -->
        <div class="md:col-span-3">
            <label for="tanggal_berangkat" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berangkat</label>
            <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" value="{{ request('tanggal_berangkat') }}"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
        </div>

        <!-- Tombol Aksi -->
        <div class="md:col-span-3 flex items-center gap-2">
            <button type="submit"
                    class="flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-600/25 transition flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Cari Rute</span>
            </button>
            <a href="{{ route('perjalanan.index') }}"
               class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Kartu Tabel Daftar Rute Perjalanan -->
<div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            </span>
            <h2 class="text-base font-bold text-slate-800">Daftar Rute Perjalanan Tersedia</h2>
        </div>
        <span class="text-xs font-semibold text-slate-500">
            Menampilkan {{ $perjalanans->count() ?? 0 }} rute
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] uppercase tracking-wider font-bold text-slate-500">
                    <th class="py-3.5 px-4 rounded-tl-xl">Rute Perjalanan</th>
                    <th class="py-3.5 px-4">Tanggal & Jam</th>
                    <th class="py-3.5 px-4">Traveler</th>
                    <th class="py-3.5 px-4">Transportasi</th>
                    <th class="py-3.5 px-4">Kapasitas</th>
                    <th class="py-3.5 px-4">Tarif/kg</th>
                    <th class="py-3.5 px-4 text-right rounded-tr-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                @forelse($perjalanans as $perjalanan)
                    <tr class="hover:bg-blue-50/40 transition">
                        <td class="py-4 px-4 font-bold text-slate-800">
                            <div class="flex items-center gap-2">
                                <span>{{ $perjalanan->kota_asal }}</span>
                                <span class="text-blue-500 font-extrabold">→</span>
                                <span>{{ $perjalanan->kota_tujuan }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-slate-600">
                            <div class="font-semibold text-slate-800">
                                {{ \Carbon\Carbon::parse($perjalanan->tanggal_berangkat)->translatedFormat('d M Y') }}
                            </div>
                            <div class="text-[11px] text-slate-400">
                                Pukul {{ $perjalanan->jam_berangkat ?? '08:00' }} WIB
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center">
                                    {{ strtoupper(substr($perjalanan->traveler->name ?? $perjalanan->user->name ?? 'T', 0, 1)) }}
                                </div>
                                <span class="font-semibold text-slate-800">{{ $perjalanan->traveler->name ?? $perjalanan->user->name ?? 'Traveler' }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold">
                                {{ $perjalanan->jenis_transportasi ?? $perjalanan->transportasi ?? 'Mobil / Travel' }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">
                                {{ $perjalanan->kapasitas_kg ?? $perjalanan->kapasitas_tersedia ?? 10 }} kg
                            </span>
                        </td>
                        <td class="py-4 px-4 font-bold text-blue-600">
                            Rp {{ number_format($perjalanan->tarif_per_kg ?? $perjalanan->harga_per_kg ?? 10000, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-4 text-right">
                            @if(Route::has('titipan.create'))
                                <div style="display: inline-flex; flex-direction: row; align-items: center; justify-content: flex-end; gap: 0.5rem; white-space: nowrap;">
    <a href="{{ route('titipan.create', $perjalanan->id) }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; padding: 0.5rem 0.95rem; background: #2563eb; color: #ffffff; border-radius: 9999px; font-size: 0.78rem; font-weight: 700; text-decoration: none; white-space: nowrap; line-height: 1.2;">
        <span>Titip Barang</span><span>&rarr;</span>
    </a>
    <form action="{{ route('perjalanan.destroy.custom', $perjalanan->id) }}" method="POST" style="margin: 0; display: inline-flex;" onsubmit="return confirm('Yakin ingin menghapus data rute perjalanan ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" title="Hapus Rute" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.3rem; padding: 0.5rem 0.85rem; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 9999px; font-size: 0.78rem; font-weight: 700; cursor: pointer; white-space: nowrap; line-height: 1.2;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>Hapus</span>
        </button>
    </form>
</div>
    </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Tidak ditemukan perjalanan yang sesuai</p>
                                <p class="text-xs text-slate-400 mt-1">
                                    Coba ubah kata kunci kota asal/tujuan atau klik tombol Reset untuk melihat semua jadwal.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


@if(auth()->check())
@php
    $myTitipans = \Illuminate\Support\Facades\DB::table('titipans')
        ->leftJoin('perjalanans as pj', 'titipans.perjalanan_id', '=', 'pj.id')
        ->leftJoin('users as pj_tv', 'pj.user_id', '=', 'pj_tv.id')
        ->where('titipans.pengirim_id', auth()->id())
        ->select(
            'titipans.*',
            \Illuminate\Support\Facades\DB::raw('COALESCE(pj_tv.name, "Menunggu Traveler") as nama_traveler'),
            \Illuminate\Support\Facades\DB::raw('COALESCE(pj.kota_asal, "-") as rute_asal'),
            \Illuminate\Support\Facades\DB::raw('COALESCE(pj.kota_tujuan, "-") as rute_tujuan')
        )
        ->orderByDesc('titipans.id')
        ->get();
@endphp

@if($myTitipans->count() > 0)
<div style="margin-top: 2rem; background: #ffffff; border-radius: 1rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;">
    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-weight: 800; font-size: 0.95rem; color: #0f172a;">
                &#128230; Barang Titipan Saya di Rute Perjalanan ({{ $myTitipans->count() }} Paket)
            </div>
            <p style="font-size: 0.75rem; color: #64748b; margin: 0.2rem 0 0 0;">
                Kelola, edit, batalkan, atau lacak status barang titipan Anda
            </p>
        </div>
        <a href="{{ route('titipan.index') }}" style="font-size: 0.78rem; font-weight: 700; color: #2563eb; text-decoration: none;">
            Lihat Semua Riwayat &rarr;
        </a>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left; min-width: 820px;">
            <thead style="background: #f8fafc; color: #64748b; font-size: 0.72rem; text-transform: uppercase;">
                <tr>
                    <th style="padding: 0.85rem 1.25rem;">Resi &amp; Barang</th>
                    <th style="padding: 0.85rem 1rem;">Rute &amp; Traveler</th>
                    <th style="padding: 0.85rem 1rem;">Penerima &amp; Berat</th>
                    <th style="padding: 0.85rem 1rem;">Status</th>
                    <th style="padding: 0.85rem 1.25rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($myTitipans as $tItem)
                @php
                    $st = strtolower(trim($tItem->status ?? 'menunggu'));
                    $bisaEditHapus = in_array($st, ['menunggu', 'pending', 'menunggu konfirmasi', 'dijemput', '']);
                    $isSelesai = in_array($st, ['selesai', 'diterima penerima', 'sampai']);
                @endphp
                <tr style="border-top: 1px solid #f1f5f9;">
                    <td style="padding: 0.9rem 1.25rem;">
                        <span style="font-size: 0.72rem; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 0.15rem 0.45rem; border-radius: 0.25rem; display: inline-block; margin-bottom: 0.25rem;">
                            #{{ $tItem->kode_resi ?? 'TK-' . str_pad($tItem->id, 5, '0', STR_PAD_LEFT) }}
                        </span>
                        <div style="font-weight: 700; color: #0f172a;">{{ $tItem->nama_barang ?? 'Paket' }}</div>
                    </td>
                    <td style="padding: 0.9rem 1rem;">
                        <div style="font-weight: 600; color: #1e293b;">{{ $tItem->rute_asal }} &rarr; {{ $tItem->rute_tujuan }}</div>
                        <div style="font-size: 0.75rem; color: #64748b;">Traveler: <strong>{{ $tItem->nama_traveler }}</strong></div>
                    </td>
                    <td style="padding: 0.9rem 1rem;">
                        <div style="font-weight: 600; color: #334155;">Penerima: {{ $tItem->nama_penerima ?? '-' }}</div>
                        <div style="font-size: 0.75rem; color: #64748b;">{{ $tItem->berat ?? 1 }} kg &bull; <span style="font-weight: 600; color: #15803d;">Rp {{ number_format($tItem->biaya ?? $tItem->total_harga ?? 15000, 0, ',', '.') }}</span></div>
                    </td>
                    <td style="padding: 0.9rem 1rem;">
                        @if($bisaEditHapus)
                            <span style="padding: 0.25rem 0.65rem; display: inline-flex; align-items: center; gap: 0.25rem; white-space: nowrap; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #fef3c7; color: #b45309;">&bull; {{ ucwords(str_replace('_', ' ', $tItem->status ?: 'Menunggu')) }}</span>
                        @elseif($isSelesai)
                            <span style="padding: 0.25rem 0.65rem; display: inline-flex; align-items: center; gap: 0.25rem; white-space: nowrap; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #dcfce7; color: #15803d;">&bull; Selesai</span>
                        @else
                            <span style="padding: 0.25rem 0.65rem; display: inline-flex; align-items: center; gap: 0.25rem; white-space: nowrap; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #dbeafe; color: #1d4ed8;">&bull; {{ ucwords(str_replace('_', ' ', $tItem->status)) }}</span>
                        @endif
                    </td>
                    <td style="padding: 0.9rem 1.25rem;">
                        <div style="display: inline-flex; align-items: center; gap: 0.4rem; white-space: nowrap;">
                            <a href="{{ url('/pelacakan-barang?id=' . $tItem->id) }}" style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.4rem 0.75rem; background: #2563eb; color: #ffffff; border-radius: 0.5rem; font-size: 0.74rem; font-weight: 700; text-decoration: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                <span>Lacak</span>
                            </a>
                            @if($bisaEditHapus)
                                <a href="{{ url('/perjalanan/' . ($tItem->perjalanan_id ?? 1) . '/titip?edit=' . $tItem->id) }}" style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.4rem 0.75rem; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; border-radius: 0.5rem; font-size: 0.74rem; font-weight: 700; text-decoration: none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    <span>Edit</span>
                                </a>
                            @endif
                            <form action="{{ route('titipan.destroy', $tItem->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus data titipan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.4rem 0.75rem; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 0.5rem; font-size: 0.74rem; font-weight: 700; cursor: pointer;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endif
@endsection
