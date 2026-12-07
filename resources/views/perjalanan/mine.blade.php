@extends('layouts.app')

@section('title', 'Perjalanan Saya')

@section('content')
<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>🧭</span> Manajemen Rute Traveler
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Perjalanan Saya</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Kelola jadwal keberangkatan, kuota bagasi, dan status rute perjalananmu.
            </p>
        </div>

        <a href="{{ route('perjalanan.create') }}"
           class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs shadow-md transition inline-flex items-center gap-2 self-start md:self-auto">
            <span>+</span>
            <span>Tambah Perjalanan</span>
        </a>
    </div>
</div>

<!-- Notifikasi Sukses (Jika Ada) -->
@if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2.5">
        <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Kartu Tabel Perjalanan Saya -->
<div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
            </span>
            <h2 class="text-base font-bold text-slate-800">Daftar Jadwal Perjalanan Anda</h2>
        </div>
        <span class="text-xs font-semibold text-slate-500">
            Total {{ $perjalanans->count() ?? 0 }} jadwal
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] uppercase tracking-wider font-bold text-slate-500">
                    <th class="py-3.5 px-4 rounded-tl-xl">Rute</th>
                    <th class="py-3.5 px-4">Tanggal</th>
                    <th class="py-3.5 px-4">Kapasitas</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right rounded-tr-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                @forelse($perjalanans as $perjalanan)
                    <tr class="hover:bg-blue-50/40 transition">
                        <!-- Rute -->
                        <td class="py-4 px-4 font-bold text-slate-800">
                            <div class="flex items-center gap-2">
                                <span>{{ $perjalanan->kota_asal }}</span>
                                <span class="text-blue-500 font-extrabold">→</span>
                                <span>{{ $perjalanan->kota_tujuan }}</span>
                            </div>
                            @if(!empty($perjalanan->jenis_transportasi))
                                <p class="text-[11px] font-normal text-slate-400 mt-0.5">
                                    {{ $perjalanan->jenis_transportasi }} • Rp {{ number_format($perjalanan->tarif_per_kg ?? 0, 0, ',', '.') }}/kg
                                </p>
                            @endif
                        </td>

                        <!-- Tanggal -->
                        <td class="py-4 px-4 text-slate-600 font-medium">
                            <div>{{ \Carbon\Carbon::parse($perjalanan->tanggal_berangkat)->format('d-m-Y') }}</div>
                            @if(!empty($perjalanan->jam_berangkat))
                                <div class="text-[11px] text-slate-400">Pukul {{ $perjalanan->jam_berangkat }} WIB</div>
                            @endif
                        </td>

                        <!-- Kapasitas -->
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 font-bold">
                                {{ $perjalanan->kapasitas_kg ?? $perjalanan->kapasitas_tersedia ?? 0 }} kg
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-4">
                            @php
                                $status = strtolower($perjalanan->status ?? 'tersedia');
                            @endphp
                            @if($status === 'tersedia' || $status === 'aktif')
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                    Tersedia
                                </span>
                            @elseif($status === 'selesai')
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                                    Selesai
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">
                                    {{ ucfirst($perjalanan->status ?? 'Tersedia') }}
                                </span>
                            @endif
                        </td>

                        <!-- Aksi (Edit & Hapus) -->
                        <td class="py-4 px-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                @if(Route::has('perjalanan.edit'))
                                    <a href="{{ route('perjalanan.edit', $perjalanan->id) }}"
                                       class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/70 font-bold transition inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                @endif

                                @if(Route::has('perjalanan.destroy'))
                                    <form action="{{ route('perjalanan.destroy', $perjalanan->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal perjalanan ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/70 font-bold transition inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 px-4 text-center">
                            <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum ada jadwal perjalanan</p>
                                <p class="text-xs text-slate-400 mt-1 mb-4">
                                    Tambahkan rute perjalanan pertamamu agar pengirim dapat menemukanmu.
                                </p>
                                <a href="{{ route('perjalanan.create') }}"
                                   class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
                                    + Tambah Perjalanan
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection