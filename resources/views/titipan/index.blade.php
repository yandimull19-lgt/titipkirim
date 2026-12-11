@extends('layouts.app')

@section('title', 'Riwayat & Data Titipan')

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
                <span>📦</span> Daftar Pengiriman & Penilaian
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">
                {{ auth()->user()->role === 'admin' ? 'Semua Data Titipan' : 'Riwayat Titipan Saya' }}
            </h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Pantau detail barang titipan beserta foto paket, status pengiriman, dan berikan ulasan bintang untuk traveler setelah paket selesai.
            </p>
        </div>

        <a href="{{ route('perjalanan.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-extrabold shadow-md transition self-start md:self-auto">
            <span>+ Buat Titipan Baru</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        {{ $errors->first() }}
    </div>
@endif

<!-- Daftar Kartu Titipan -->
<div class="space-y-4">
    @forelse($titipans as $item)
        @php
            $status = strtolower($item->status ?? 'menunggu');
            $isSelesai = in_array($status, ['selesai', 'diterima', 'terkirim', 'completed']);
            $statusBadge = match(true) {
                $isSelesai => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                in_array($status, ['dalam_perjalanan', 'dikirim', 'diambil']) => 'bg-blue-100 text-blue-700 border-blue-200',
                $status === 'dibatalkan' => 'bg-rose-100 text-rose-700 border-rose-200',
                default => 'bg-amber-100 text-amber-700 border-amber-200',
            };
            $isLunas = in_array(strtolower($item->status_pembayaran ?? ''), ['dibayar', 'lunas', 'paid']);
            $asal = $item->perjalanan->kota_asal ?? '-';
            $tujuan = $item->perjalanan->kota_tujuan ?? '-';
            $travelerName = $item->perjalanan->traveler->name ?? $item->perjalanan->user->name ?? 'Traveler';
            $nominal = $item->biaya_titip ?? $item->biaya_pengiriman ?? 0;
        @endphp

        <div class="bg-white rounded-3xl p-5 md:p-6 border border-slate-200/70 shadow-sm hover:shadow-md transition">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <!-- Kiri: Foto Barang + Info Utama -->
                <div class="flex items-start gap-4">
                    @if(!empty($item->foto_barang))
                        <a href="{{ asset('storage/' . $item->foto_barang) }}" target="_blank" title="Klik untuk perbesar foto">
                            <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}"
                                 class="w-20 h-20 rounded-2xl object-cover border border-slate-200 shrink-0 shadow-sm hover:opacity-90 transition">
                        </a>
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex flex-col items-center justify-center shrink-0">
                            <span class="text-2xl">📦</span>
                            <span class="text-[9px] font-bold text-slate-400 mt-0.5">Tanpa Foto</span>
                        </div>
                    @endif

                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[11px] font-bold text-slate-400">#TK-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $statusBadge }}">
                                {{ ucwords(str_replace('_', ' ', $status)) }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $isLunas ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $isLunas ? '✔ Lunas' : '⏳ Belum Bayar' }}
                            </span>
                        </div>

                        <h3 class="text-base font-extrabold text-slate-800 capitalize">{{ $item->nama_barang }}</h3>
                        <p class="text-xs font-semibold text-blue-700 mt-0.5">
                            {{ $asal }} → {{ $tujuan }} • Berat {{ $item->berat_kg }} kg
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Traveler: <span class="font-bold text-slate-700">{{ $travelerName }}</span> •
                            Penerima: <span class="font-bold text-slate-700">{{ $item->nama_penerima }}</span>
                        </p>
                        @if(!empty($item->catatan))
                            <p class="text-[11px] text-slate-400 italic mt-0.5">Catatan: "{{ $item->catatan }}"</p>
                        @endif
                    </div>
                </div>

                <!-- Kanan: Nominal + Aksi / Rating Shopee -->
                <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-3 border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-100">
                    <div class="lg:text-right">
                        <p class="text-[11px] text-slate-400 font-semibold">Total Ongkos Titip</p>
                        <p class="text-lg font-extrabold text-blue-700">Rp {{ number_format((float)$nominal, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if(!$isLunas)
                            <a href="{{ route('titipan.payments') }}"
                               class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-sm transition">
                                Bayar Sekarang
                            </a>
                        @endif

                        <a href="{{ route('titipan.tracking') }}"
                           class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Lacak Paket
                        </a>
                    @if(($item->status ?? '') === 'menunggu')
                        <form action="{{ route('titipan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus/membatalkan titipan ini?');" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#ef4444; color:#fff; border:none; padding:8px 14px; border-radius:9999px; font-size:12px; font-weight:700; cursor:pointer;">
                                🗑️ Hapus
                            </button>
                        </form>
                    @endif

                        @if($isSelesai && empty($item->rating) && auth()->id() === $item->pengirim_id)
                            <button type="button"
                                    onclick="document.getElementById('modal-rate-{{ $item->id }}').classList.remove('hidden')"
                                    class="px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                ★ Nilai Traveler
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tampilan Hasil Ulasan Jika Sudah Dinilai -->
            @if(!empty($item->rating))
                <div class="mt-4 pt-3.5 border-t border-slate-100 bg-amber-50/50 rounded-2xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-700">Penilaian Anda:</span>
                        <div class="flex items-center text-amber-400 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $item->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <span class="text-xs font-extrabold text-amber-700">({{ $item->rating }}/5)</span>
                    </div>
                    @if(!empty($item->ulasan))
                        <p class="text-xs text-slate-600 italic">"{{ $item->ulasan }}"</p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Modal Nilai Pesanan / Traveler ala Shopee -->
        @if($isSelesai && empty($item->rating) && auth()->id() === $item->pengirim_id)
            <div id="modal-rate-{{ $item->id }}" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800">Nilai Layanan Traveler</h3>
                            <p class="text-[11px] text-slate-500">{{ $item->nama_barang }} • Traveler: {{ $travelerName }}</p>
                        </div>
                        <button type="button"
                                onclick="document.getElementById('modal-rate-{{ $item->id }}').classList.add('hidden')"
                                class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <form action="{{ route('titipan.rate', $item->id) }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Kualitas Pengiriman Traveler</label>
                            <div class="grid grid-cols-5 gap-2 text-center">
                                @foreach([1 => 'Buruk', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'] as $star => $label)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $star }}" class="peer sr-only" {{ $star === 5 ? 'checked' : '' }}>
                                        <div class="py-2.5 px-1 rounded-2xl border border-slate-200 peer-checked:border-amber-400 peer-checked:bg-amber-50 transition">
                                            <div class="text-lg text-amber-400">★ {{ $star }}</div>
                                            <div class="text-[10px] font-bold text-slate-600">{{ $label }}</div>
                                        </div>
                                    </label>
                                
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
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tulis Ulasan Pengalaman Anda</label>
                            <textarea name="ulasan" rows="3"
                                      placeholder="Contoh: Barang sampai dengan aman, traveler ramah dan tepat waktu!"
                                      class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:border-blue-500 focus:outline-none"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button"
                                    onclick="document.getElementById('modal-rate-{{ $item->id }}').classList.add('hidden')"
                                    class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
                                Nanti Saja
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-extrabold shadow-sm cursor-pointer">
                                Kirim Penilaian
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @empty
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/70 shadow-sm">
            <p class="text-sm font-bold text-slate-700">Belum ada riwayat titipan barang.</p>
            <p class="text-xs text-slate-500 mt-1 mb-4">Pilih rute traveler yang tersedia untuk mulai menitipkan barang Anda.</p>
            <a href="{{ route('perjalanan.index') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm">
                Cari Rute Traveler
            </a>
        </div>
    @endforelse
</div>

@if(method_exists($titipans, 'hasPages') && $titipans->hasPages())
    <div class="mt-6">
        {{ $titipans->links() }}
    </div>
@endif
@endsection