@extends('layouts.app')

@section('title', 'Pembayaran Titipan')

@section('content')
@php
    $daftarTitipan = $titipans ?? collect();
    $belumBayarList = $daftarTitipan->whereNotIn('status_pembayaran', ['dibayar', 'lunas', 'paid']);
    $lunasList = $daftarTitipan->whereIn('status_pembayaran', ['dibayar', 'lunas', 'paid']);
    $totalBelumBayar = $totalBelumBayar ?? $belumBayarList->sum('biaya_pengiriman');
    $totalLunas = $totalLunas ?? $lunasList->sum('biaya_pengiriman');
@endphp

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>💳</span> Tagihan & Konfirmasi Pembayaran
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Pembayaran Ongkos Titip</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Selesaikan pembayaran ongkos kirim barang titipan Anda agar traveler dapat segera memproses pengiriman.
            </p>
        </div>

        <div class="flex items-center gap-2.5 bg-white/15 backdrop-blur-sm px-4 py-2.5 rounded-2xl border border-white/20 self-start md:self-auto">
            <span class="text-xs text-blue-100">Tagihan Aktif:</span>
            <span class="text-base font-extrabold text-amber-300">{{ $belumBayarList->count() }} Item</span>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        {{ $errors->first() }}
    </div>
@endif

<!-- 2 Kartu Ringkasan Pembayaran -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex items-center justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-[11px] font-bold mb-2">
                <span>⏳</span> Perlu Dibayar
            </span>
            <p class="text-xs font-semibold text-slate-500">Total Tagihan Belum Lunas</p>
            <h2 class="text-2xl md:text-3xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format((float)$totalBelumBayar, 0, ',', '.') }}
            </h2>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex items-center justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold mb-2">
                <span>✅</span> Sudah Lunas
            </span>
            <p class="text-xs font-semibold text-slate-500">Total Pembayaran Selesai</p>
            <h2 class="text-2xl md:text-3xl font-extrabold text-emerald-600 mt-1">
                Rp {{ number_format((float)$totalLunas, 0, ',', '.') }}
            </h2>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>
</div>

<!-- Daftar Tagihan & Riwayat Pembayaran -->
<div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-extrabold text-slate-800">Daftar Tagihan Titipan Anda</h2>
            <p class="text-[11px] text-slate-500">Pilih metode pembayaran (DANA, OVO, GoPay, QRIS, Transfer Bank, atau COD) lalu klik Bayar.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-4 px-6">Barang & Rute</th>
                    <th class="py-4 px-5">Traveler</th>
                    <th class="py-4 px-5">Nominal Tagihan</th>
                    <th class="py-4 px-5">Status</th>
                    <th class="py-4 px-6 text-right">Aksi Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($daftarTitipan as $item)
                    @php
                        $statusBayar = strtolower($item->status_pembayaran ?? 'belum_bayar');
                        $isLunas = in_array($statusBayar, ['dibayar', 'lunas', 'paid']);
                        $asal = $item->perjalanan->kota_asal ?? '-';
                        $tujuan = $item->perjalanan->kota_tujuan ?? '-';
                        $travelerName = $item->perjalanan->user->name ?? 'Traveler';
                        $nominal = $item->biaya_pengiriman ?? 0;
                    @endphp
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6">
                            <p class="font-extrabold text-slate-800 capitalize">{{ $item->nama_barang }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $asal }} → {{ $tujuan }} • Berat {{ $item->berat_kg }} kg
                            </p>
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-semibold text-slate-700">
                            {{ $travelerName }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-extrabold text-blue-700">
                            Rp {{ number_format((float)$nominal, 0, ',', '.') }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            @if($isLunas)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    Lunas ({{ strtoupper($item->metode_pembayaran ?? 'DANA') }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    Belum Bayar
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            @if(!$isLunas)
                                <form action="{{ route('titipan.pay', $item->id) }}" method="POST" class="inline-flex items-center justify-end gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="metode_pembayaran"
                                            class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-white text-xs font-bold text-slate-700 focus:border-blue-500 focus:outline-none cursor-pointer">
                                        <option value="DANA">DANA</option>
                                        <option value="OVO">OVO</option>
                                        <option value="GoPay">GoPay</option>
                                        <option value="QRIS">QRIS</option>
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                                    </select>
                                    <button type="submit"
                                            class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                        Bayar
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] font-bold text-emerald-600">✔ Terkonfirmasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">
                            Belum ada tagihan pembayaran titipan. Silakan buat titipan terlebih dahulu di menu Rute Traveler.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection