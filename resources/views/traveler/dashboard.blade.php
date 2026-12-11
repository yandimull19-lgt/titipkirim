@extends('layouts.app')
@section('title', 'Dashboard Traveler')
@section('heading', 'Dashboard Traveler')

@section('content')
{{-- WIDGET ORDER TERBUKA KHUSUS HALAMAN TRAVELER --}}
@if(auth()->check() && str_starts_with((string) auth()->user()->role, 'traveler'))
@php
    $bursaTitipan = \App\Models\Titipan::whereNull('traveler_id')->orderByDesc('id')->get();
@endphp
<div class="mb-6 rounded-2xl border border-indigo-200 bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <div>
            <h3 class="text-base font-extrabold text-slate-900">📦 Bursa Permintaan Pengiriman Terbuka</h3>
            <p class="text-xs text-slate-500">Ambil permintaan pengiriman yang searah dengan rute Anda dan tentukan Kos Jalan Kurir.</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
            {{ $bursaTitipan->count() }} Menunggu Traveler
        </span>
    </div>

    @if($bursaTitipan->isEmpty())
        <p class="text-xs text-slate-500 bg-slate-50 rounded-xl p-3.5 border border-slate-200">
            Saat ini belum ada permintaan rute terbuka baru dari pengirim.
        </p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($bursaTitipan as $bt)
                @php
                    $btAsal = $bt->asal ?? $bt->kota_asal ?? '-';
                    $btTujuan = $bt->tujuan ?? $bt->kota_tujuan ?? '-';
                    $btBerat = floatval($bt->berat ?? $bt->berat_kg ?? 1) ?: 1;
                    $btTarif = (int) ($bt->tarif_dasar_pengirim ?? 0) ?: (int) round($btBerat * 15000);
                    $btSender = \App\Models\User::find($bt->user_id)->name ?? 'Pengirim';
                @endphp
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <span class="inline-block text-[10px] font-extrabold px-2 py-0.5 rounded bg-amber-100 text-amber-800 mb-1">BELUM ADA TRAVELER</span>
                            <div class="font-extrabold text-slate-900 text-sm">{{ $bt->nama_barang ?? $bt->barang ?? 'Barang Titipan' }} ({{ $btBerat }} kg)</div>
                            <div class="text-xs font-bold text-indigo-700 mt-0.5">Rute: {{ $btAsal }} → {{ $btTujuan }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[10px] text-slate-400">Tarif Dasar Pengirim</div>
                            <div class="text-sm font-extrabold text-emerald-700">Rp {{ number_format($btTarif, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="text-xs text-slate-600 mb-3">
                        Pengirim: <strong>{{ $btSender }}</strong> • Penerima: <strong>{{ $bt->nama_penerima ?? '-' }}</strong>
                    </div>
                    <form action="{{ route('traveler.ambil.order', $bt->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input type="number" name="kos_jalan" min="0" step="1000" value="25000" required
                            class="w-36 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold"
                            placeholder="Kos Jalan (Rp)">
                        <button type="submit" class="flex-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold py-2 px-3 cursor-pointer">
                            Ambil Rute Ini
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endif
<div class="stats">
    <div class="card stat">
        <small>Total Perjalanan Saya</small>
        <strong>{{ $jumlahPerjalanan }}</strong>
    </div>
    <div class="card stat">
        <small>Perjalanan Aktif</small>
        <strong>{{ $perjalananAktif }}</strong>
    </div>
    <div class="card stat">
        <small>Titipan Masuk</small>
        <strong>{{ $titipanMasuk }}</strong>
    </div>
    <div class="card stat">
        <small>Menunggu Konfirmasi</small>
        <strong>{{ $titipanMenunggu }}</strong>
    </div>
</div>

<div class="card">
    <div class="top" style="margin-bottom: 12px;">
        <h3 style="margin: 0;">Permintaan Titipan Terbaru</h3>
        <div class="actions">
            <a class="btn sm" href="{{ route('perjalanan.create') }}">+ Tambah Perjalanan</a>
            <a class="btn light sm" href="{{ route('titipan.incoming') }}">Lihat Semua Titipan Masuk</a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Pengirim</th>
                <th>Barang</th>
                <th>Rute</th>
                <th>Biaya</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permintaanTerbaru as $t)
                <tr>
                    <td>{{ $t->pengirim->name }}</td>
                    <td><strong>{{ $t->nama_barang }}</strong> ({{ $t->berat_kg }} kg)</td>
                    <td>{{ $t->perjalanan->kota_asal }} &rarr; {{ $t->perjalanan->kota_tujuan }}</td>
                    <td>Rp {{ number_format($t->biaya_titip, 0, ',', '.') }}</td>
                    <td><span class="badge">{{ ucfirst(str_replace('_', ' ', $t->status)) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada permintaan titipan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection