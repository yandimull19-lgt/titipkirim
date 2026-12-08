@extends('layouts.app')

@section('title', 'Tambah Perjalanan')

@section('content')
<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>✈️</span> Rute Traveler Baru
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Tambah Jadwal Perjalanan</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Publikasikan rute perjalananmu agar pengirim dapat menitipkan barang dengan mudah.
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
                    <input type="text" id="kota_asal" name="kota_asal" value="{{ old('kota_asal') }}" required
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
        @else
    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800 flex items-center gap-2 mb-4">
        <span>ℹ️</span>
        <span><strong>Jadwal Berangkat, Estimasi Tiba, Transportasi & Tarif</strong> akan diisi dan dikonfirmasi langsung oleh <strong>Traveler</strong> setelah Anda mengirim permintaan titipan ini.</span>
    </div>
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
        <div class="pt-2 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('perjalanan.index') }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                Batal
            </a>
            @if((auth()->user()->role ?? '') === 'pengirim')
    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 space-y-3 mb-4">
        <div class="text-xs font-bold uppercase tracking-wider text-amber-800">Detail Barang & Penerima (Permintaan Titipan Baru)</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang Titipan</label>
                <input type="text" name="nama_barang" required placeholder="Contoh: Paket Pakaian & Oleh-oleh" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Berat (Kg)</label>
                <input type="number" name="berat_kg" value="2" min="1" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Penerima di Kota Tujuan</label>
                <input type="text" name="nama_penerima" required placeholder="Nama penerima di Bandung" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp Penerima</label>
                <input type="text" name="no_hp_penerima" required placeholder="0812xxxxxxxx" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap Penerima</label>
                <input type="text" name="alamat_penerima" required placeholder="Contoh: Jl. Dago No. 45, Kec. Coblong, Bandung" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
    </div>
@endif
<button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Simpan Perjalanan</span>
            </button>
        </div>
    </form>
</div>
@endsection