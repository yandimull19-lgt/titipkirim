@extends('layouts.app')

@section('title', 'Tambah Perjalanan')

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
                <span>✈️</span> {{ (auth()->user()->role ?? "") === "pengirim" ? "Permintaan Titipan Baru" : "Rute Traveler Baru" }}
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">{{ (auth()->user()->role ?? "") === "pengirim" ? "Buat Permintaan Titipan & Rute" : "Tambah Jadwal Perjalanan" }}</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                {{ (auth()->user()->role ?? "") === "pengirim" ? "Tentukan kota asal, kota tujuan, serta detail barang dan penerima agar Traveler dapat segera memproses titipanmu." : "Publikasikan rute perjalananmu agar pengirim dapat menitipkan barang dengan mudah." }}
            </p>
        </div>

        <a href="{{ route('perjalanan.index') }}"
           class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs backdrop-blur-sm transition inline-flex items-center gap-2 self-start md:self-auto">
            <span>←</span>
            <span>Kembali ke Daftar Rute</span>
        </a>
    </div>
</div>

<!-- Kartu Form Tambah Perjalanan -->
<div class="max-w-4xl bg-white rounded-3xl p-6 md:p-8 border border-slate-200/70 shadow-sm">
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            <p class="font-bold mb-1">Periksa kembali data yang dimasukkan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('perjalanan.store') }}" class="space-y-6">
        @csrf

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
                    <input type="text" name="kota_asal" value="{{ old('kota_asal', 'Batusangkar') }}" required placeholder="Contoh: Batusangkar (Lokasi jemput barang)" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500">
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
                    <input type="text" id="kota_tujuan" name="kota_tujuan" value="{{ old('kota_tujuan') }}" required
                           placeholder="Contoh: Padang"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>
            </div>
        </div>

        <!-- Baris 2: Tanggal Berangkat & Jam Berangkat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @if((auth()->user()->role ?? '') !== 'pengirim')
<div>
                <label for="tanggal_berangkat" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Tanggal Berangkat <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" value="{{ old('tanggal_berangkat') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="jam_berangkat" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Jam Berangkat <span class="text-rose-500">*</span>
                </label>
                <input type="time" id="jam_berangkat" name="jam_berangkat" value="{{ old('jam_berangkat', '08:00') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Estimasi Tiba -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="tanggal_tiba" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Estimasi Tanggal Tiba <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <input type="date" id="tanggal_tiba" name="tanggal_tiba" value="{{ old('tanggal_tiba', $perjalanan->tanggal_tiba ?? '') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="jam_tiba" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Estimasi Jam Tiba <span class="text-slate-400 font-normal">(WIB)</span>
                </label>
                <input type="time" id="jam_tiba" name="jam_tiba" value="{{ old('jam_tiba', $perjalanan->jam_tiba ?? '15:00') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Baris 3: Jenis Transportasi, Kapasitas & Tarif -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="jenis_transportasi" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Jenis Transportasi <span class="text-rose-500">*</span>
                </label>
                <select id="jenis_transportasi" name="jenis_transportasi" required
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                    <option value="">-- Pilih Transportasi --</option>
                    <option value="Mobil Pribadi" {{ old('jenis_transportasi') == 'Mobil Pribadi' ? 'selected' : '' }}>Mobil Pribadi</option>
                    <option value="Travel / Minibus" {{ old('jenis_transportasi') == 'Travel / Minibus' ? 'selected' : '' }}>Travel / Minibus</option>
                    <option value="Sepeda Motor" {{ old('jenis_transportasi') == 'Sepeda Motor' ? 'selected' : '' }}>Sepeda Motor</option>
                    <option value="Bus Antar Kota" {{ old('jenis_transportasi') == 'Bus Antar Kota' ? 'selected' : '' }}>Bus Antar Kota</option>
                    <option value="Pesawat" {{ old('jenis_transportasi') == 'Pesawat' ? 'selected' : '' }}>Pesawat</option>
                </select>
            </div>

            <div>
                <label for="kapasitas_kg" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kapasitas Tersedia (kg) <span class="text-rose-500">*</span>
                </label>
                <input type="number" step="0.5" min="1" id="kapasitas_kg" name="kapasitas_kg"
                       value="{{ old('kapasitas_kg', 10) }}" required placeholder="Contoh: 15"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="tarif_per_kg" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Tarif per kg (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" step="1000" min="1000" id="tarif_per_kg" name="tarif_per_kg"
                       value="{{ old('tarif_per_kg', 10000) }}" required placeholder="Contoh: 15000"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Baris 4: Catatan -->
        @endif
<div>
            <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">
                Catatan Tambahan <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <textarea id="catatan" name="catatan" rows="3"
                      placeholder="Contoh: Menerima dokumen, makanan kering, dan paket ukuran sedang. Titik kumpul di Kampus UIN Batusangkar."
                      class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">{{ old('catatan') }}</textarea>
        </div>

        <!-- Tombol Simpan -->
        @if((auth()->user()->role ?? '') === 'pengirim')
    <div style="grid-column: 1 / -1; width:100%; margin-top:0.5rem; margin-bottom:1.25rem; padding:1.25rem; border-radius:1rem; background:#fffbeb; border:1px solid #fde68a;">
        <div style="font-size:0.75rem; font-weight:800; letter-spacing:0.05em; text-transform:uppercase; color:#92400e; margin-bottom:0.85rem;">
            📦 Detail Barang & Penerima (Permintaan Titipan Baru)
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1rem;">
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; color:#334155; margin-bottom:0.35rem;">Nama Barang Titipan *</label>
                <input type="text" name="nama_barang" required placeholder="Contoh: Paket Pakaian & Oleh-oleh" style="width:100%; padding:0.65rem 0.85rem; border-radius:0.75rem; border:1px solid #cbd5e1; background:#fff; font-size:0.875rem;">
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; color:#334155; margin-bottom:0.35rem;">Estimasi Berat (Kg) *</label>
                <input type="number" name="berat_kg" value="2" min="1" required style="width:100%; padding:0.65rem 0.85rem; border-radius:0.75rem; border:1px solid #cbd5e1; background:#fff; font-size:0.875rem;">
<div class="mt-3">
    <label class="block text-xs font-bold text-slate-700 mb-1">Tarif Dasar Pengirim (Rp) — <span class="text-blue-600">Tentukan Langsung</span></label>
    <input type="number" name="tarif_dasar_pengirim" min="5000" step="1000" value="30000" required
        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"
        placeholder="Contoh: 35000">
    <p class="text-[11px] text-slate-500 mt-1">Nominal ongkos dasar yang Anda ajukan langsung untuk pengiriman barang ini (di luar Kos Jalan Kurir).</p>
</div>
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; color:#334155; margin-bottom:0.35rem;">Nama Penerima di Kota Tujuan *</label>
                <input type="text" name="nama_penerima" required placeholder="Contoh: Rina Marlina" style="width:100%; padding:0.65rem 0.85rem; border-radius:0.75rem; border:1px solid #cbd5e1; background:#fff; font-size:0.875rem;">
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; color:#334155; margin-bottom:0.35rem;">No. HP / WhatsApp Penerima *</label>
                <input type="text" name="no_hp_penerima" required placeholder="0812xxxxxxxx" style="width:100%; padding:0.65rem 0.85rem; border-radius:0.75rem; border:1px solid #cbd5e1; background:#fff; font-size:0.875rem;">
            </div>
            <div style="grid-column:1 / -1;">
                <label style="display:block; font-size:0.8rem; font-weight:700; color:#334155; margin-bottom:0.35rem;">Alamat Lengkap Penerima *</label>
                <input type="text" name="alamat_penerima" required placeholder="Contoh: Jl. Dago No. 45, Kec. Coblong, Bandung" style="width:100%; padding:0.65rem 0.85rem; border-radius:0.75rem; border:1px solid #cbd5e1; background:#fff; font-size:0.875rem;">
            </div>
        </div>
        <div style="margin-top:0.9rem; padding:0.65rem 0.85rem; border-radius:0.75rem; background:#eff6ff; border:1px solid #bfdbfe; font-size:0.78rem; color:#1e40af;">
            ℹ️ <strong>Catatan Jadwal:</strong> Tanggal berangkat, estimasi jam tiba, transportasi, dan tarif akan diisi & dikonfirmasi langsung oleh <strong>Traveler</strong> setelah permintaan ini dikirim.
        </div>
    </div>
@endif
<div class="pt-2 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('perjalanan.index') }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                Batal
            </a>
            
<button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>{{ (auth()->user()->role ?? "") === "pengirim" ? "Kirim Permintaan Titipan" : "Simpan Perjalanan" }}</span>
            </button>
        </div>
    </form>
</div>
<style>
    /* Rapikan semua input & textarea agar seragam, tinggi pas, dan tidak belang */
    form[action*="perjalanan"] input[type="text"],
    form[action*="perjalanan"] input[type="number"],
    form[action*="perjalanan"] input[type="tel"],
    form[action*="perjalanan"] select,
    form[action*="perjalanan"] textarea {
        width: 100% !important;
        box-sizing: border-box !important;
        padding: 0.72rem 0.95rem !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        background-color: #f8fafc !important;
        color: #0f172a !important;
        font-size: 0.88rem !important;
        transition: all 0.2s ease !important;
        outline: none !important;
    }

    form[action*="perjalanan"] input:focus,
    form[action*="perjalanan"] select:focus,
    form[action*="perjalanan"] textarea:focus {
        background-color: #ffffff !important;
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    }

    form[action*="perjalanan"] label {
        display: block !important;
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        margin-bottom: 0.42rem !important;
    }

    /* Rapikan grid Detail Barang & Penerima menjadi 2 kolom seimbang agar tidak ada ruang kosong janggal */
    .detail-barang-grid-clean {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 1rem 1.25rem !important;
    }
    .detail-barang-grid-clean .full-span-clean {
        grid-column: 1 / -1 !important;
    }

    @media (max-width: 768px) {
        .detail-barang-grid-clean {
            grid-template-columns: 1fr !important;
        }
    }
    /* Beri jarak kiri ekstra pada input yang memiliki ikon pin di dalamnya agar teks tidak menabrak ikon */
    form[action*="perjalanan"] .relative input[type="text"],
    form[action*="perjalanan"] .asal-wrapped input[type="text"],
    form[action*="perjalanan"] input[name*="tujuan"],
    form[action*="perjalanan"] input[name*="asal"] {
        padding-left: 2.55rem !important;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Samakan tampilan input Kota Asal dengan Kota Tujuan (tambahkan ikon pin & jarak rapi)
    const asalInput = document.querySelector('input[placeholder*="Batusangkar"]');
    if (asalInput && !asalInput.parentElement.classList.contains('asal-wrapped')) {
        const wrapper = document.createElement('div');
        wrapper.className = 'asal-wrapped';
        wrapper.style.cssText = 'position:relative; display:flex; align-items:center;';
        asalInput.parentNode.insertBefore(wrapper, asalInput);
        wrapper.appendChild(asalInput);

        const icon = document.createElement('span');
        icon.innerHTML = '📍';
        icon.style.cssText = 'position:absolute; left:0.85rem; font-size:0.9rem; pointer-events:none; opacity:0.75;';
        wrapper.insertBefore(icon, asalInput);
        asalInput.style.setProperty('padding-left', '2.35rem', 'important');
    }

    // 2. Ubah grid 3-kolom tidak simetris di kotak kuning "Detail Barang & Penerima" menjadi 2-kolom seimbang
    const alamatInput = document.querySelector('input[placeholder*="Dago"]');
    if (alamatInput) {
        const alamatGroup = alamatInput.closest('div');
        const gridContainer = alamatGroup ? alamatGroup.parentElement : null;
        if (gridContainer) {
            gridContainer.classList.add('detail-barang-grid-clean');
            if (alamatGroup) alamatGroup.classList.add('full-span-clean');
        }
    }
});
</script>
@endsection