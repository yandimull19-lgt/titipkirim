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
        <div style="display: inline-flex; flex-direction: row; align-items: center; justify-content: flex-end; gap: 0.45rem; white-space: nowrap;">
    <a href="{{ url('/perjalanan-saya') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem; padding: 0.48rem 0.9rem; background: #2563eb; color: #ffffff; border-radius: 9999px; font-size: 0.78rem; font-weight: 700; text-decoration: none; white-space: nowrap; line-height: 1.2;">
        <span>Titip Barang</span><span>&rarr;</span>
    </a>
    <form action="{{ route('perjalanan.destroy.custom', $perjalanan->id) }}" method="POST" style="margin: 0; display: inline-flex;" onsubmit="return confirm('Yakin ingin menghapus data rute perjalanan ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" title="Hapus Rute" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.3rem; padding: 0.48rem 0.85rem; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 9999px; font-size: 0.78rem; font-weight: 700; cursor: pointer; white-space: nowrap; line-height: 1.2;">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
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
