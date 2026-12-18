@extends('layouts.app')

@section('title', 'Manajemen Perjalanan')

@section('content')
<div class="mb-4 flex justify-end"><!-- TK_EXPORT_PDF -->
<a href="{{ route('admin.trips.export.pdf') }}" target="_blank" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">Export PDF</a>
</div>
@php
    $daftarPerjalanan = $perjalanans ?? $trips ?? collect();
    $totalPerjalanan = method_exists($daftarPerjalanan, 'total') ? $daftarPerjalanan->total() : $daftarPerjalanan->count();
@endphp

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>🧭</span> Monitoring Rute & Armada
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Manajemen Perjalanan</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Pantau seluruh jadwal rute perjalanan traveler, jenis transportasi, sisa kapasitas bagasi, dan tarif pengiriman.
            </p>
        </div>

        <div class="flex items-center gap-2.5 bg-white/15 backdrop-blur-sm px-4 py-2.5 rounded-2xl border border-white/20 self-start md:self-auto">
            <span class="text-xs text-blue-100">Total Rute:</span>
            <span class="text-base font-extrabold text-amber-300">{{ $totalPerjalanan }} Perjalanan</span>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Tabel Perjalanan dalam Card Putih -->
<div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-extrabold text-slate-800">Daftar Jadwal Perjalanan Traveler</h2>
            <p class="text-[11px] text-slate-500">Data rute keberangkatan yang terdaftar pada sistem TitipKirim.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-4 px-6">Traveler</th>
                    <th class="py-4 px-5">Rute Perjalanan</th>
                    <th class="py-4 px-5">Tanggal Berangkat</th>
                    <th class="py-4 px-5">Transportasi</th>
                    <th class="py-4 px-5">Kapasitas</th>
                    <th class="py-4 px-5">Tarif / kg</th>
                    <th class="py-4 px-5 text-center">Status</th><th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($daftarPerjalanan as $trip)
                    @php
                        $statusRaw = strtolower($trip->status ?? 'tersedia');
                        $isTersedia = in_array($statusRaw, ['tersedia', 'aktif', 'open']);
                        $badgeStatus = $isTersedia
                            ? 'bg-emerald-100 text-emerald-700 border-emerald-200'
                            : 'bg-slate-100 text-slate-600 border-slate-200';
                        $travelerName = $trip->user->name ?? $trip->traveler->name ?? 'Traveler';
                        $tanggal = $trip->tanggal_berangkat
                            ? \Carbon\Carbon::parse($trip->tanggal_berangkat)->format('d M Y')
                            : '-';
                    @endphp
                    <tr class="hover:bg-blue-50/30 transition">
                        <!-- Traveler -->
                        <td class="py-4 px-6 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-cyan-500 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
                                    {{ strtoupper(substr($travelerName, 0, 1)) }}
                                </div>
                                <span class="font-extrabold text-slate-800">{{ $travelerName }}</span>
                            </div>
                        </td>

                        <!-- Rute -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-2 font-bold text-slate-800">
                                <span>{{ $trip->kota_asal }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[11px] font-extrabold">→</span>
                                <span>{{ $trip->kota_tujuan }}</span>
                            </div>
                        </td>

                        <!-- Tanggal Berangkat -->
                        <td class="py-4 px-5 whitespace-nowrap text-slate-600 font-semibold">
                            📅 {{ $tanggal }}
                        </td>

                        <!-- Transportasi -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                {{ $trip->jenis_transportasi ?? $trip->transportasi ?? '-' }}
                            </span>
                        </td>

                        <!-- Kapasitas -->
                        <td class="py-4 px-5 whitespace-nowrap font-bold text-slate-700">
                            {{ rtrim(rtrim(number_format((float)($trip->kapasitas_kg ?? 0), 2, '.', ''), '0'), '.') }} kg
                        </td>

                        <!-- Tarif/kg -->
                        <td class="py-4 px-5 whitespace-nowrap font-extrabold text-blue-700">
                            Rp {{ number_format((float)($trip->tarif_per_kg ?? 0), 0, ',', '.') }}
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-5 whitespace-nowrap text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $badgeStatus }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ ucfirst($trip->status ?? 'Tersedia') }}
                            </span>
                        </td>

                        <!-- Aksi Edit & Hapus -->
                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('perjalanan.edit', $trip->id) }}"
                                   class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-500 text-amber-700 hover:text-white border border-amber-200 text-[11px] font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('perjalanan.destroy', $trip->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal perjalanan ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 text-[11px] font-bold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-500">
                            Belum ada data perjalanan terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($daftarPerjalanan, 'hasPages') && $daftarPerjalanan->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $daftarPerjalanan->links() }}
        </div>
    @endif
</div>
@endsection