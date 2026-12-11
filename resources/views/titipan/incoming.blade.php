@extends('layouts.app')

@section('title', 'Titipan Masuk')

@section('content')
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
<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>&#128230;</span> Konfirmasi Rute Traveler ({{ auth()->user()->name }})
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Titipan Masuk</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Setiap pengirim yang menitipkan barang pada rute Anda masuk ke daftar ini. Diskusikan detail paket lewat <strong>Chat TitipKirim</strong> lalu klik <strong>Terima</strong> atau <strong>Tolak</strong>.
            </p>
        </div>
        <div class="bg-white/15 backdrop-blur-xs px-4 py-3 rounded-2xl border border-white/20">
            <p class="text-[11px] text-blue-100 font-semibold">Total Titipan Rute Anda</p>
            <p class="text-xl font-extrabold">{{ $titipans->total() ?? $titipans->count() }} Paket</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs md:text-sm font-bold flex items-center gap-2">
        <span>&#10003;</span> {{ session('success') }}
    </div>
@endif

<!-- Tabel Daftar Titipan -->
<div class="bg-white rounded-3xl shadow-xs border border-slate-200/80 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-sm">&#128203;</span>
            <h2 class="text-sm md:text-base font-extrabold text-slate-800">Daftar Permintaan Titipan pada Jadwal Rute Anda</h2>
        </div>
        <span class="text-xs font-bold text-slate-500">Menampilkan {{ $titipans->count() }} data</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-5">Resi &amp; Barang</th>
                    <th class="py-3.5 px-4">Pengirim &amp; Penerima</th>
                    <th class="py-3.5 px-4">Rute Perjalanan</th>
                    <th class="py-3.5 px-4">Berat &amp; Biaya</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-5 text-right">Komunikasi &amp; Konfirmasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs md:text-sm">
                @forelse($titipans as $titipan)
                    @php
                        $kodeResi = '#TK-' . str_pad($titipan->id, 5, '0', STR_PAD_LEFT);
                        $statusRaw = strtolower($titipan->status ?? 'menunggu');
                        $beratTampil = $titipan->berat_kg ?? $titipan->berat ?? 0;
                        $biayaTampil = $titipan->biaya_titip ?? $titipan->total_harga ?? 0;
                        $badgeClass = match($statusRaw) {
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'dalam_perjalanan', 'dijemput', 'diterima', 'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'ditolak', 'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                        $pengirimNama = $titipan->user->name ?? 'Pengirim';
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-5">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-extrabold mb-1">{{ $kodeResi }}</span>
                            <div class="font-extrabold text-slate-900">{{ $titipan->nama_barang }}</div>
                            @if(!empty($titipan->catatan))
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $titipan->catatan }}</div>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-800">{{ $pengirimNama }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Penerima: <strong>{{ $titipan->nama_penerima ?? '-' }}</strong></div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                                {{ $titipan->perjalanan->kota_asal ?? 'Asal' }} <span class="text-blue-600">&rarr;</span> {{ $titipan->perjalanan->kota_tujuan ?? 'Tujuan' }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-extrabold text-slate-800">{{ $beratTampil }} kg</div>
                            @if($biayaTampil > 0)
                                <div class="text-[11px] font-bold text-emerald-600">Rp {{ number_format($biayaTampil, 0, ',', '.') }}</div>
{{-- Form Penentuan Kos Jalan oleh Traveler --}}
<form action="{{ url('/titipan/' . $titipan->id . '/kos-jalan') }}" method="POST" style="margin-top:6px; display:flex; align-items:center; gap:4px; background:#fffbeb; border:1px solid #f59e0b; padding:4px 6px; border-radius:6px; width:fit-content;">
    @csrf
    <span style="font-size:0.68rem; font-weight:700; color:#92400e;">+Kos Jalan:</span>
    <input type="number" name="kos_jalan" value="{{ $titipan->kos_jalan ?? 0 }}" min="0" step="1000" placeholder="Rp" style="width:78px; padding:2px 5px; font-size:0.72rem; border:1px solid #d97706; border-radius:4px; background:#fff; color:#0f172a; font-weight:700;" required>
    <button type="submit" style="background:#d97706; color:#fff; border:none; padding:3px 7px; border-radius:4px; font-size:0.68rem; font-weight:700; cursor:pointer;">Set</button>
</form>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-extrabold capitalize {{ $badgeClass }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ str_replace('_', ' ', $statusRaw) }}
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                <button type="button" onclick="openShopeeChat({{ $titipan->id }})"
                                        class="px-3 py-1.5 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-bold cursor-pointer"
                                        title="Diskusikan detail barang dengan pengirim sebelum/sesudah konfirmasi">
                                    &#128172; Chat Pengirim
                                </button>

                                @if(in_array($statusRaw, ['menunggu', 'pending']))
                                    <form action="{{ route('titipan.status', $titipan->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">
                                            &#10003; Terima
                                        </button>
                                    </form>
                                    <form action="{{ route('titipan.status', $titipan->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menolak permintaan titipan ini?')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-extrabold cursor-pointer">
                                            &#10005; Tolak
                                        </button>
                                    </form>
                                @elseif(!in_array($statusRaw, ['ditolak', 'dibatalkan']))
                                    <a href="{{ route('titipan.updates') }}" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold">
                                        Update Posisi &rarr;
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 px-6 text-center text-xs text-slate-400">
                            Belum ada permintaan titipan masuk untuk rute perjalanan Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($titipans, 'links') && $titipans->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">{{ $titipans->links() }}</div>
    @endif
</div>
@endsection