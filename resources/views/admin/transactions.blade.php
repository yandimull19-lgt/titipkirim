@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
@php
    $daftarTransaksi = $transaksis ?? $transactions ?? $titipans ?? collect();
    $totalLunas = $totalLunas ?? $totalPaid ?? $daftarTransaksi->whereIn('status_pembayaran', ['dibayar', 'lunas', 'paid'])->sum('biaya_pengiriman');
    $totalBelumBayar = $totalBelumBayar ?? $totalPending ?? $daftarTransaksi->whereNotIn('status_pembayaran', ['dibayar', 'lunas', 'paid'])->sum('biaya_pengiriman');
@endphp

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>💳</span> Keuangan & Rekapitulasi Pembayaran
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Laporan Transaksi & Pembayaran</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Pantau seluruh transaksi ongkos titip barang, metode pembayaran pengirim, dan status pelunasan.
            </p>
        </div>

        <div class="flex items-center gap-2.5 bg-white/15 backdrop-blur-sm px-4 py-2.5 rounded-2xl border border-white/20 self-start md:self-auto">
            <span class="text-xs text-blue-100">Jumlah Transaksi:</span>
            <span class="text-base font-extrabold text-amber-300">{{ method_exists($daftarTransaksi, 'total') ? $daftarTransaksi->total() : $daftarTransaksi->count() }} Data</span>
        </div>
    </div>
</div>

<!-- 2 Kartu Ringkasan Keuangan -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <!-- Total Pembayaran Lunas -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex items-center justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold mb-2">
                <span>✅</span> Sudah Terverifikasi
            </span>
            <p class="text-xs font-semibold text-slate-500">Total Pembayaran Lunas</p>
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

    <!-- Menunggu Pelunasan -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex items-center justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-[11px] font-bold mb-2">
                <span>⏳</span> Tagihan Berjalan
            </span>
            <p class="text-xs font-semibold text-slate-500">Menunggu Pelunasan</p>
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
</div>

<!-- Tabel Rincian Transaksi -->
<div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-extrabold text-slate-800">Rincian Transaksi Titipan</h2>
            <p class="text-[11px] text-slate-500">Riwayat tagihan ongkos kirim antara Pengirim dan Traveler.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-4 px-6">Tanggal</th>
                    <th class="py-4 px-5">Barang</th>
                    <th class="py-4 px-5">Pengirim</th>
                    <th class="py-4 px-5">Traveler</th>
                    <th class="py-4 px-5">Nominal</th>
                    <th class="py-4 px-5">Metode</th>
                    <th class="py-4 px-6 text-right">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($daftarTransaksi as $trx)
                    @php
                        $statusBayar = strtolower($trx->status_pembayaran ?? 'belum_bayar');
                        $isLunas = in_array($statusBayar, ['dibayar', 'lunas', 'paid', 'selesai']);
                        $badgeBayar = $isLunas
                            ? 'bg-emerald-100 text-emerald-700 border-emerald-200'
                            : 'bg-amber-100 text-amber-700 border-amber-200';
                        $labelBayar = $isLunas ? 'Lunas / Dibayar' : 'Belum Bayar';
                        $tanggalTrx = $trx->created_at
                            ? \Carbon\Carbon::parse($trx->created_at)->format('d M Y')
                            : '-';
                        $pengirimName = $trx->pengirim->name ?? $trx->user->name ?? '-';
                        $travelerName = $trx->perjalanan->user->name ?? $trx->perjalanan->traveler->name ?? '-';
                        $nominal = $trx->biaya_pengiriman ?? $trx->total_biaya ?? $trx->nominal ?? 0;
                        $metode = $trx->metode_pembayaran ?? $trx->payment_method ?? null;
                    @endphp
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6 whitespace-nowrap text-slate-600 font-semibold">
                            📅 {{ $tanggalTrx }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <p class="font-extrabold text-slate-800 capitalize">{{ $trx->nama_barang ?? '-' }}</p>
                            @if(!empty($trx->berat_kg))
                                <span class="text-[11px] text-slate-400">Berat: {{ $trx->berat_kg }} kg</span>
                            @endif
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-semibold text-slate-700">
                            {{ $pengirimName }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-semibold text-slate-700">
                            {{ $travelerName }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-extrabold text-blue-700">
                            Rp {{ number_format((float)$nominal, 0, ',', '.') }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            @if($metode)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-bold text-[11px] uppercase">
                                    {{ $metode }}
                                </span>
                            @else
                                <span class="text-slate-400 italic">Belum dipilih</span>
                            @endif
                        </td>

                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $badgeBayar }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ $labelBayar }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-500">
                            Belum ada data transaksi pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($daftarTransaksi, 'hasPages') && $daftarTransaksi->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $daftarTransaksi->links() }}
        </div>
    @endif
</div>
@endsection