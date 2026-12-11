@extends('layouts.app')

@section('title', 'Edit Perjalanan')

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
                <span>✏️</span> Perbarui Jadwal Rute
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Edit Jadwal Perjalanan</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Perbarui informasi rute, kuota kapasitas, tarif, atau status perjalananmu.
            </p>
        </div>

        <a href="{{ url('/perjalanan-saya') }}"
           class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs backdrop-blur-sm transition inline-flex items-center gap-2 self-start md:self-auto">
            <span>←</span>
            <span>Kembali ke Perjalanan Saya</span>
        </a>
    </div>
</div>

<!-- Kartu Form Edit Perjalanan -->
<div class="max-w-4xl bg-white rounded-3xl p-6 md:p-8 border border-slate-200/70 shadow-sm">
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            <p class="font-bold mb-1">Periksa kembali data yang dimasukkan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                
{{-- Form Penentuan Kos Jalan oleh Traveler --}}
<div style="margin-top:8px;">
    <form action="{{ url('/titipan/' . $item->id . '/kos-jalan') }}" method="POST" style="display:inline-flex; flex-wrap:wrap; align-items:center; gap:6px; background:#fffbeb; border:1px solid #f59e0b; padding:6px 10px; border-radius:8px;">
        @csrf
        <span style="font-size:0.75rem; font-weight:700; color:#92400e;">🛣️ Kos Jalan (Rp):</span>
        <input type="number" name="kos_jalan" value="{{ $item->kos_jalan ?? 0 }}" min="0" step="1000" placeholder="Contoh: 15000" style="width:110px; padding:4px 8px; font-size:0.78rem; border:1px solid #d97706; border-radius:6px; background:#fff; color:#0f172a; font-weight:600;" required>
        <button type="submit" style="background:#d97706; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:0.75rem; font-weight:700; cursor:pointer;">Simpan Kos Jalan</button>
    </form>
</div>
@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('perjalanan.update', $perjalanan->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Baris 1: Kota Asal & Kota Tujuan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="kota_asal" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kota Asal <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-blue-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v4m0 12v4M2 12h4m12 0h4"/></svg>
                    </span>
                    <input type="text" id="kota_asal" name="kota_asal"
                           value="{{ old('kota_asal', $perjalanan->kota_asal) }}" required
                           placeholder="Contoh: Batusangkar"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>
            </div>

            <div>
                <label for="kota_tujuan" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kota Tujuan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-rose-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <input type="text" id="kota_tujuan" name="kota_tujuan"
                           value="{{ old('kota_tujuan', $perjalanan->kota_tujuan) }}" required
                           placeholder="Contoh: Jambi"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>
            </div>
        </div>

        <!-- Baris 2: Tanggal Berangkat & Jam Berangkat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="tanggal_berangkat" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Tanggal Berangkat <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="tanggal_berangkat" name="tanggal_berangkat"
                       value="{{ old('tanggal_berangkat', \Carbon\Carbon::parse($perjalanan->tanggal_berangkat)->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="jam_berangkat" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Jam Berangkat <span class="text-rose-500">*</span>
                </label>
                <input type="time" id="jam_berangkat" name="jam_berangkat"
                       value="{{ old('jam_berangkat', \Carbon\Carbon::parse($perjalanan->jam_berangkat)->format('H:i')) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Baris 3: Jenis Transportasi, Kapasitas & Tarif -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="jenis_transportasi" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Jenis Transportasi <span class="text-rose-500">*</span>
                </label>
                @php $transport = old('jenis_transportasi', $perjalanan->jenis_transportasi); @endphp
                <select id="jenis_transportasi" name="jenis_transportasi" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                    <option value="">-- Pilih Transportasi --</option>
                    <option value="Mobil Pribadi" {{ $transport == 'Mobil Pribadi' ? 'selected' : '' }}>Mobil Pribadi</option>
                    <option value="Travel / Minibus" {{ $transport == 'Travel / Minibus' ? 'selected' : '' }}>Travel / Minibus</option>
                    <option value="Sepeda Motor" {{ $transport == 'Sepeda Motor' ? 'selected' : '' }}>Sepeda Motor</option>
                    <option value="Bus Antar Kota" {{ $transport == 'Bus Antar Kota' ? 'selected' : '' }}>Bus Antar Kota</option>
                    <option value="Pesawat" {{ $transport == 'Pesawat' ? 'selected' : '' }}>Pesawat</option>
                </select>
            </div>

            <div>
                <label for="kapasitas_kg" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kapasitas (kg) <span class="text-rose-500">*</span>
                </label>
                <input type="number" step="0.5" min="0.5" id="kapasitas_kg" name="kapasitas_kg"
                       value="{{ old('kapasitas_kg', $perjalanan->kapasitas_kg) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="tarif_per_kg" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Tarif per kg (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" step="500" min="0" id="tarif_per_kg" name="tarif_per_kg"
                       value="{{ old('tarif_per_kg', $perjalanan->tarif_per_kg) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Baris 4: Status & Catatan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Status Perjalanan <span class="text-rose-500">*</span>
                </label>
                @php $statusVal = strtolower(old('status', $perjalanan->status ?? 'tersedia')); @endphp
                <select id="status" name="status" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                    <option value="tersedia" {{ $statusVal == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="penuh" {{ $statusVal == 'penuh' ? 'selected' : '' }}>Penuh</option>
                    <option value="berangkat" {{ $statusVal == 'berangkat' ? 'selected' : '' }}>Berangkat</option>
                    <option value="selesai" {{ $statusVal == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Catatan <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <textarea id="catatan" name="catatan" rows="2"
                          placeholder="Catatan tambahan untuk pengirim..."
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">{{ old('catatan', $perjalanan->catatan) }}</textarea>
            </div>
        </div>

        <!-- Tombol Simpan Perubahan -->
        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ url('/perjalanan-saya') }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection