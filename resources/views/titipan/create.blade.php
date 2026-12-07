@extends('layouts.app')

@section('title', 'Form Titip Barang')

@section('content')
<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>📦</span> Pengajuan Penitipan Baru
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Form Titip Barang</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Lengkapi detail barang dan informasi penerima untuk rute perjalanan yang dipilih.
            </p>
        </div>

        <a href="{{ route('perjalanan.index') }}"
           class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-semibold text-xs backdrop-blur-sm transition inline-flex items-center gap-2 self-start md:self-auto">
            <span>←</span>
            <span>Kembali ke Rute Traveler</span>
        </a>
    </div>
</div>

<!-- Info Rute Perjalanan Terpilih -->
<div class="max-w-4xl bg-white rounded-3xl p-5 md:p-6 border border-blue-200/80 shadow-sm mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg font-bold shrink-0">
                🧭
            </div>
            <div>
                <div class="flex items-center gap-2 text-sm md:text-base font-extrabold text-slate-800">
                    <span>{{ $perjalanan->kota_asal }}</span>
                    <span class="text-blue-600">→</span>
                    <span>{{ $perjalanan->kota_tujuan }}</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Traveler: <span class="font-bold text-slate-700">{{ $perjalanan->user->name ?? $perjalanan->traveler->name ?? 'Traveler' }}</span>
                    • Berangkat: <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($perjalanan->tanggal_berangkat)->format('d M Y') }}</span>
                    @if(!empty($perjalanan->jam_berangkat))
                        ({{ \Carbon\Carbon::parse($perjalanan->jam_berangkat)->format('H:i') }} WIB)
                    @endif
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3 bg-slate-50 px-4 py-2.5 rounded-2xl border border-slate-100">
            <div>
                <p class="text-[10px] font-semibold text-slate-400 uppercase">Maks. Kapasitas</p>
                <p class="text-xs font-extrabold text-emerald-600">{{ $perjalanan->kapasitas_kg }} kg</p>
            </div>
            <div class="h-7 w-px bg-slate-200"></div>
            <div>
                <p class="text-[10px] font-semibold text-slate-400 uppercase">Tarif / kg</p>
                <p class="text-xs font-extrabold text-blue-600">
                    Rp {{ number_format($perjalanan->tarif_per_kg, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Form Titip Barang -->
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

    <form method="POST" action="{{ route('titipan.store', $perjalanan->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <input type="hidden" name="perjalanan_id" value="{{ $perjalanan->id }}">

        <!-- Baris 1: Nama Barang & Berat Barang -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="md:col-span-2">
                <label for="nama_barang" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Nama Barang <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama_barang" name="nama_barang"
                       value="{{ old('nama_barang') }}" required
                       placeholder="Contoh: Dokumen / Paket Makanan / Pakaian"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="berat_kg" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Berat Barang (kg) <span class="text-rose-500">*</span>
                </label>
                <input type="number" step="0.1" min="0.1" max="{{ $perjalanan->kapasitas_kg }}"
                       id="berat_kg" name="berat_kg"
                       value="{{ old('berat_kg') }}" required
                       placeholder="Contoh: 2.5"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Baris 2: Deskripsi Barang -->
        <div>
            <label for="deskripsi_barang" class="block text-xs font-bold text-slate-700 mb-1.5">
                Deskripsi Barang <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <textarea id="deskripsi_barang" name="deskripsi_barang" rows="2"
                      placeholder="Keterangan isi paket, ukuran kemasan, atau catatan khusus untuk traveler..."
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">{{ old('deskripsi_barang') }}</textarea>
        </div>

        <hr class="border-slate-100">

        <!-- Baris 3: Nama Penerima & Nomor HP Penerima -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="nama_penerima" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Nama Penerima <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama_penerima" name="nama_penerima"
                       value="{{ old('nama_penerima') }}" required
                       placeholder="Nama lengkap penerima di kota tujuan"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="no_hp_penerima" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Nomor HP Penerima <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="no_hp_penerima" name="no_hp_penerima"
                       value="{{ old('no_hp_penerima') }}" required
                       placeholder="Contoh: 081234567890"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Baris 4: Alamat Lengkap Penerima -->
        <div>
            <label for="alamat_penerima" class="block text-xs font-bold text-slate-700 mb-1.5">
                Alamat Lengkap Penerima <span class="text-rose-500">*</span>
            </label>
            <textarea id="alamat_penerima" name="alamat_penerima" rows="2" required
                      placeholder="Masukkan alamat lengkap atau titik temu serah terima barang..."
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">{{ old('alamat_penerima') }}</textarea>
        </div>

        <!-- Baris 5: Estimasi Total Biaya Titip -->
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-xs font-bold text-slate-700">Total Biaya Titip (Rp)</p>
                <p class="text-[11px] text-slate-500">Dihitung otomatis dari berat barang × tarif per kg</p>
            </div>
            <div class="w-full sm:w-56">
                <input type="text" id="total_biaya_display" readonly value="Rp 0"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-blue-200 text-sm font-extrabold text-blue-700 text-right focus:outline-none">
                <input type="hidden" id="total_biaya" name="biaya_titip" value="{{ old('biaya_titip', 0) }}">
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('perjalanan.index') }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Kirim Permintaan Titip</span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const beratInput = document.getElementById('berat_kg');
        const totalDisplay = document.getElementById('total_biaya_display');
        const totalHidden = document.getElementById('total_biaya');
        const tarifPerKg = {{ (float) ($perjalanan->tarif_per_kg ?? 0) }};

        function hitungBiaya() {
            const berat = parseFloat(beratInput.value) || 0;
            const total = Math.round(berat * tarifPerKg);
            totalHidden.value = total;
            totalDisplay.value = 'Rp ' + total.toLocaleString('id-ID');
        }

        beratInput.addEventListener('input', hitungBiaya);
        hitungBiaya();
    });
</script>
@endsection