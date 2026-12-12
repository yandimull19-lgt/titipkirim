@extends('layouts.app')

@section('title', 'Cari Rute Traveler')

@section('content')

                                <a href="{{ url('/pelacakan-barang?id=' . $item->id) }}" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #2563eb; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                    &#128269; Lacak
                                </a>
                                <!-- Tombol Edit -->
                                <a href="{{ url('/perjalanan/' . ($item->perjalanan_id ?? 1) . '/titip?edit=' . $item->id) }}" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #f59e0b; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                    &#9999;&#65039; Edit
                                </a>
                                <!-- Tombol Hapus -->
                                <form action="{{ route('titipan.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan & menghapus titipan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #dc2626; color: #ffffff; border: none; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                                        &#128465; Hapus
                                    </button>
                                </form>
                            @elseif($isSelesai)
                                <a href="{{ url('/pelacakan-barang?id=' . $item->id) }}" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #2563eb; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                    &#128269; Detail
                                </a>
                                @if(Route::has('titipan.rate'))
                                <button onclick="alert('Berikan nilai rating untuk kurir Anda')" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #16a34a; color: #ffffff; border: none; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                                    &rarr; Beri Nilai
                                </button>
                                @endif
                            @else
                                <!-- Status Diterima / Dalam Perjalanan -->
                                <a href="{{ url('/pelacakan-barang?id=' . $item->id) }}" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #2563eb; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                    &#128269; Lacak Sampai Tujuan
                                </a>
                                <a href="{{ url('/pelacakan-barang?id=' . $item->id . '#chat') }}" style="display: inline-flex; align-items: center; padding: 0.35rem 0.65rem; background: #1e3a8a; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                    &#128172; Chat
                                </a>
                                <span style="display: inline-flex; align-items: center; gap: 0.2rem; font-size: 0.68rem; color: #64748b; font-style: italic; background: #f1f5f9; padding: 0.2rem 0.4rem; border-radius: 0.25rem;">
                                    &#128274; Terkunci (Sedang Diantar)
                                </span>
                            @endif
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
                            <span style="padding: 0.25rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #fef3c7; color: #b45309;">&bull; {{ $tItem->status ?: 'Menunggu' }}</span>
                        @elseif($isSelesai)
                            <span style="padding: 0.25rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #dcfce7; color: #15803d;">&bull; Selesai</span>
                        @else
                            <span style="padding: 0.25rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #dbeafe; color: #1d4ed8;">&bull; {{ $tItem->status }}</span>
                        @endif
                    </td>
                    <td style="padding: 0.9rem 1.25rem;">
                        <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; align-items: center;">
                            <a href="{{ url('/pelacakan-barang?id=' . $tItem->id) }}" style="padding: 0.35rem 0.65rem; background: #2563eb; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                &#128269; Lacak
                            </a>
                            @if($bisaEditHapus)
                                <a href="{{ url('/perjalanan/' . ($tItem->perjalanan_id ?? 1) . '/titip?edit=' . $tItem->id) }}" style="padding: 0.35rem 0.65rem; background: #f59e0b; color: #ffffff; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; text-decoration: none;">
                                    &#9998; Edit
                                </a>
                            @endif
                            <form action="{{ route('titipan.destroy', $tItem->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data titipan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 0.35rem 0.65rem; background: #dc2626; color: #ffffff; border: none; border-radius: 0.375rem; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                                    &#128465; Hapus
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
