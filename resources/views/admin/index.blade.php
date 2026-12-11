@extends('layouts.app')

@section('title', 'Admin')
@section('heading', 'Panel Admin')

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
    <div class="card">
        <h3>Data Pengguna</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Peran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengguna as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->no_hp ?? '-' }}</td>
                        <td>{{ ucfirst($u->role) }}</td>
                    </tr>
                
{{-- Form Penentuan Kos Jalan oleh Traveler --}}
<div style="margin-top:8px;">
    <form action="{{ url('/titipan/' . $u->id . '/kos-jalan') }}" method="POST" style="display:inline-flex; flex-wrap:wrap; align-items:center; gap:6px; background:#fffbeb; border:1px solid #f59e0b; padding:6px 10px; border-radius:8px;">
        @csrf
        <span style="font-size:0.75rem; font-weight:700; color:#92400e;">🛣️ Kos Jalan (Rp):</span>
        <input type="number" name="kos_jalan" value="{{ $u->kos_jalan ?? 0 }}" min="0" step="1000" placeholder="Contoh: 15000" style="width:110px; padding:4px 8px; font-size:0.78rem; border:1px solid #d97706; border-radius:6px; background:#fff; color:#0f172a; font-weight:600;" required>
        <button type="submit" style="background:#d97706; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:0.75rem; font-weight:700; cursor:pointer;">Simpan Kos Jalan</button>
    </form>
</div>
@endforeach
            </tbody>
        </table>
        <div style="margin-top: 14px;">{{ $pengguna->links() }}</div>
    </div>

    <div class="card">
        <h3>Perjalanan Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Traveler</th>
                    <th>Rute</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($perjalanans as $p)
                    <tr>
                        <td>{{ $p->traveler->name }}</td>
                        <td>{{ $p->kota_asal }} → {{ $p->kota_tujuan }}</td>
                        <td>{{ $p->tanggal_berangkat->format('d-m-Y') }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data perjalanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>Titipan Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Pengirim</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($titipans as $t)
                    <tr>
                        <td>{{ $t->nama_barang }}</td>
                        <td>{{ $t->pengirim->name }}</td>
                        <td>Rp {{ number_format($t->biaya_titip, 0, ',', '.') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $t->status)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data titipan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection