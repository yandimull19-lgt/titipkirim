@extends('layouts.app')

@section('title', 'Status & Pelacakan Barang')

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
<!-- Leaflet Map CSS & JS (Gratis Tanpa API Key) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<style>
    .leaflet-container {
        z-index: 10 !important;
        font-family: inherit;
    }
    .courier-pin {
        background: #ffffff;
        border: 3px solid #1D56C9;
        border-radius: 9999px;
        box-shadow: 0 6px 16px rgba(15, 56, 138, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .city-pin-start {
        background: #0F388A;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        border-radius: 9999px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
    }
    .city-pin-end {
        background: #EE4D2D;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        border-radius: 9999px;
        box-shadow: 0 4px 10px rgba(238,77,45,0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
    }
</style>

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>📍</span> Monitoring Peta & Estimasi Tiba Real-Time
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Status & Pelacakan Barang</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Pantau posisi perjalanan traveler di peta, estimasi tanggal tiba, serta riwayat waktu pengiriman barang titipanmu.
            </p>
        </div>

        <a href="{{ route('perjalanan.index') }}"
           class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs shadow-md transition inline-flex items-center gap-2 self-start md:self-auto">
            <span>+</span>
            <span>Titip Barang Baru</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@php
    $daftarTitipan = $titipans ?? $pelacakans ?? collect();
    $tahapan = [
        1 => ['key' => 'menunggu', 'label' => '1. Dikemas / Menunggu'],
        2 => ['key' => 'diterima', 'label' => '2. Diterima'],
        3 => ['key' => 'dijemput', 'label' => '3. Dijemput'],
        4 => ['key' => 'dalam_perjalanan', 'label' => '4. Dalam Perjalanan'],
        5 => ['key' => 'selesai', 'label' => '5. Selesai'],
    ];
    $canUpdateStatus = in_array(auth()->user()->role ?? '', ['admin', 'traveler']);
@endphp

@if($daftarTitipan->count() > 0)
    <div class="space-y-6">
        @foreach($daftarTitipan as $titipan)
            
@php
    $dbStatus = strtolower(trim($titipan->status ?? 'menunggu'));
    $waktuBerangkat = \Carbon\Carbon::parse((\Carbon\Carbon::parse($titipan->perjalanan->tanggal_berangkat ?? now())->format('Y-m-d')) . ' ' . ($titipan->perjalanan->jam_berangkat ?? '00:00:00'));
    $waktuTiba = !empty($titipan->perjalanan->tanggal_tiba)
        ? \Carbon\Carbon::parse(\Carbon\Carbon::parse($titipan->perjalanan->tanggal_tiba)->format('Y-m-d') . ' ' . ($titipan->perjalanan->jam_tiba ?? '23:59:00'))
        : $waktuBerangkat->copy()->addDays(2);

    if ($dbStatus === 'selesai') {
        $stepAktif = 5;
        $persenPeta = 100;
        $labelStatus = 'Selesai';
    } elseif ($dbStatus === 'dalam_perjalanan') {
        $stepAktif = 4;
        $totalDetik = max(1, $waktuBerangkat->diffInSeconds($waktuTiba, false));
        $berjalanDetik = max(0, $waktuBerangkat->diffInSeconds(now(), false));
        $rasio = min(0.85, max(0.25, $berjalanDetik / $totalDetik));
        $persenPeta = (int) round($rasio * 100);
        $labelStatus = 'Dalam Perjalanan';
    } elseif ($dbStatus === 'dijemput') {
        $stepAktif = 3;
        $persenPeta = 15;
        $labelStatus = 'Dijemput';
    } elseif (in_array($dbStatus, ['diterima', 'diproses'])) {
        $stepAktif = 2;
        $persenPeta = 5;
        $labelStatus = 'Diterima Traveler';
    } else {
        $stepAktif = 1;
        $persenPeta = 0;
        $labelStatus = 'Dikemas / Menunggu';
    }
@endphp
@php
                $statusRaw = strtolower(str_replace('_', ' ', $titipan->status ?? 'menunggu'));
                $isDitolak = in_array($statusRaw, ['ditolak', 'dibatalkan', 'cancelled', 'rejected']);

                $waktuBuatAuto = $titipan->created_at ? \Carbon\Carbon::parse($titipan->created_at) : now();
                $tglBerangkatAuto = !empty($titipan->perjalanan->tanggal_berangkat)
                    ? \Carbon\Carbon::parse($titipan->perjalanan->tanggal_berangkat)
                    : $waktuBuatAuto->copy();
                $jamBerangkatAuto = !empty($titipan->perjalanan->jam_berangkat)
                    ? \Carbon\Carbon::parse($titipan->perjalanan->jam_berangkat)->format('H:i')
                    : '08:00';
                $jadwalBerangkatAuto = \Carbon\Carbon::parse($tglBerangkatAuto->format('Y-m-d') . ' ' . $jamBerangkatAuto);

                $stepAktif = 1;
                if (!$isDitolak) {
                    if (now()->greaterThanOrEqualTo($jadwalBerangkatAuto->copy()->addHours(3))) {
                        $stepAktif = ($titipan->status === 'selesai' ? 5 : 4);
                    } elseif (now()->greaterThanOrEqualTo($jadwalBerangkatAuto)) {
                        $stepAktif = 4;
                    } elseif (now()->greaterThanOrEqualTo($jadwalBerangkatAuto->copy()->subMinutes(45))) {
                        $stepAktif = 3;
                    } elseif (now()->greaterThanOrEqualTo($jadwalBerangkatAuto->copy()->subHours(2))) {
                        $stepAktif = 2;
                    }
                }

                $dbStep = match($statusRaw) {
                    'menunggu', 'pending' => 1,
                    'diterima', 'disetujui', 'accepted' => 2,
                    'dijemput', 'picked up' => 3,
                    'dalam perjalanan', 'dikirim', 'on the way', 'in transit' => 4,
                    'selesai', 'terkirim', 'completed', 'delivered' => 5,
                    default => 1,
                };

                $stepAktif = $isDitolak ? 1 : max($dbStep, $stepAktif);

                $statusKeyMap = [1 => 'menunggu', 2 => 'diterima', 3 => 'dijemput', 4 => 'dalam_perjalanan', 5 => 'selesai'];
                if (!$isDitolak && $stepAktif > $dbStep && isset($statusKeyMap[$stepAktif])) {
                    $titipan->update(['status' => $statusKeyMap[$stepAktif]]);
                    $statusRaw = str_replace('_', ' ', $statusKeyMap[$stepAktif]);
                }

                // Persentase posisi kurir di peta berdasarkan tahap pengiriman
                $progressRatio = match($stepAktif) {
                    1 => 0.0,
                    2 => 0.18,
                    3 => 0.38,
                    4 => 0.70,
                    5 => 1.0,
                    default => 0.0,
                };

                $kotaAsal =$titipan->perjalanan->kota_asal ?? 'Batusangkar';
                $kotaTujuan =$titipan->perjalanan->kota_tujuan ?? 'Padang';
                $namaTraveler = $titipan->perjalanan->traveler->name ?? $titipan->perjalanan->user->name ?? 'Traveler';
                $kodeResi = '#TK-' . str_pad($titipan->id, 5, '0', STR_PAD_LEFT);

                // Format nomor HP ke standar internasional 628xxx untuk wa.me
                $rawHpTraveler = $titipan->perjalanan->traveler->no_hp ?? $titipan->perjalanan->user->no_hp ?? $titipan->perjalanan->no_hp ?? '';
                $hpTraveler = preg_replace('/[^0-9]/', '', $rawHpTraveler);
                if (str_starts_with($hpTraveler, '0')) {
                    $hpTraveler = '62' . substr($hpTraveler, 1);
                }

                $rawHpPenerima = $titipan->no_hp_penerima ?? '';
                $hpPenerima = preg_replace('/[^0-9]/', '', $rawHpPenerima);
                if (str_starts_with($hpPenerima, '0')) {
                    $hpPenerima = '62' . substr($hpPenerima, 1);
                }

                $pesanWaTraveler = rawurlencode("Halo Kak {$namaTraveler}, saya ingin menanyakan progres pengiriman titipan dengan No. Resi {$kodeResi} (Barang: {$titipan->nama_barang}, Rute: {$kotaAsal} → {$kotaTujuan}) di aplikasi TitipKirim.");
                $pesanWaPenerima = rawurlencode("Halo Kak {$titipan->nama_penerima}, paket titipan ({$titipan->nama_barang}) dengan No. Resi {$kodeResi} rute {$kotaAsal} → {$kotaTujuan} sedang diproses melalui TitipKirim.");
                $linkWaTraveler = !empty($hpTraveler) ? "https://wa.me/{$hpTraveler}?text={$pesanWaTraveler}" : "https://wa.me/?text={$pesanWaTraveler}";
                $linkWaPenerima = !empty($hpPenerima) ? "https://wa.me/{$hpPenerima}?text={$pesanWaPenerima}" : "https://wa.me/?text={$pesanWaPenerima}";

                // Perhitungan tanggal berangkat & rentang estimasi tiba ala Shopee (H sampai H+2)
                $waktuBuat = $titipan->created_at ? \Carbon\Carbon::parse($titipan->created_at) : now();
                $tglBerangkat = !empty($titipan->perjalanan->tanggal_berangkat)
                    ? \Carbon\Carbon::parse($titipan->perjalanan->tanggal_berangkat)
                    : $waktuBuat->copy();

                $jamBerangkatStr = !empty($titipan->perjalanan->jam_berangkat)
                    ? \Carbon\Carbon::parse($titipan->perjalanan->jam_berangkat)->format('H:i')
                    : '08:00';

                $estimasiMulai = $tglBerangkat->copy();$estimasiAkhir = $tglBerangkat->copy()->addDays(2);$rentangEstimasi = $estimasiMulai->format('d M') . ' - ' .$estimasiAkhir->format('d M Y');

                $waktuBerangkatFull = \Carbon\Carbon::parse($tglBerangkat->format('Y-m-d') . ' ' .$jamBerangkatStr);
                $waktuDiterima =$waktuBuat->copy()->addMinutes(15);
                $waktuDijemput =$waktuBerangkatFull->copy()->subMinutes(45);
                $waktuSampai =$titipan->updated_at ? \Carbon\Carbon::parse($titipan->updated_at) :$waktuBerangkatFull->copy()->addHours(4);

                $statusPetaLabel = match($stepAktif) {
                    1 => 'Menunggu konfirmasi traveler di ' . $kotaAsal,
                    2 => 'Traveler bersiap menjemput paket di ' .$kotaAsal,
                    3 => 'Paket sudah dijemput di ' . $kotaAsal . ', siap berangkat',
                    4 => 'Traveler sedang dalam perjalanan menuju ' .$kotaTujuan,
                    5 => '{{ $dbStatus === "selesai" ? "Paket telah tiba di" : "Kurir dalam perjalanan menuju" }} ' . $kotaTujuan . ' & diterima oleh ' .$titipan->nama_penerima,
                    default => 'Dalam proses',
                };

                // Susun riwayat logistik dari terbaru ke terlama
                $logs = [];

                if ($isDitolak) {$logs[] = [
                        'title' => 'Permintaan Penitipan Ditolak / Dibatalkan',
                        'desc'  => 'Traveler tidak dapat memproses titipan ini. Silakan pilih jadwal perjalanan lain.',
                        'time'  => $waktuSampai->format('d M Y H:i'),
                        'active' => true,
                        'danger' => true,
                    ];
                } else {
                    if ($stepAktif >= 5) {$logs[] = [
                            'title' => 'Paket Telah Sampai & Diterima (' . $kotaTujuan . ')',
                            'desc'  => 'Barang diterima oleh ' . $titipan->nama_penerima . ' dengan selamat. Transaksi selesai.',
                            'time'  => $waktuSampai->format('d M Y H:i'),
                            'active' => $stepAktif === 5,
                        ];
                    }
                    if ($stepAktif >= 4) {$logs[] = [
                            'title' => 'Dalam Perjalanan Menuju ' . $kotaTujuan,
                            'desc'  => 'Traveler (' . $namaTraveler . ') sedang menempuh rute ' . $kotaAsal . ' → ' .$kotaTujuan . '.',
                            'time'  => $waktuBerangkatFull->format('d M Y H:i'),
                            'active' => $stepAktif === 4,
                        ];
                    }
                    if ($stepAktif >= 3) {$logs[] = [
                            'title' => 'Barang Telah Dijemput / Diserahkan ke Traveler',
                            'desc'  => 'Paket (' . $titipan->berat_kg . ' kg) sudah berada di tangan traveler di titik jemput ' .$kotaAsal . '.',
                            'time'  => $waktuDijemput->format('d M Y H:i'),
                            'active' => $stepAktif === 3,
                        ];
                    }
                    if ($stepAktif >= 2) {$logs[] = [
                            'title' => 'Permintaan Diterima oleh Traveler',
                            'desc'  => $namaTraveler . ' menyetujui titipan dan menyiapkan kapasitas bagasi.',
                            'time'  => $waktuDiterima->format('d M Y H:i'),
                            'active' => $stepAktif === 2,
                        ];
                    }
                }

                $logs[] = [
                    'title' => 'Permintaan Titipan Dibuat',
                    'desc'  => 'Pengajuan pengiriman ' . $titipan->nama_barang . ' tujuan ' .$kotaTujuan . ' berhasil dikirim.',
                    'time'  => $waktuBuat->format('d M Y H:i'),
                    'active' => $stepAktif === 1 && !$isDitolak,
                ];
            @endphp

            <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm hover:shadow-md transition overflow-hidden">
                <!-- Banner Estimasi Tiba ala Shopee -->
                @if(!$isDitolak)
                    <div class="px-6 py-3.5 {{ $stepAktif === 5 ? 'bg-emerald-600' : 'bg-gradient-to-r from-teal-600 to-emerald-600' }} text-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="text-lg">{{ $stepAktif === 5 ? '🎉' : '🚚' }}</span>
                            <div>
                                <p class="text-xs md:text-sm font-extrabold tracking-tight">
                                    @if($stepAktif === 5)
                                        Pesanan Selesai • Diterima pada {{ $waktuSampai->format('d M Y, H:i') }} WIB
                                    @else
                                        Estimasi barang tiba: {{ $rentangEstimasi }}
                                    @endif
                                </p>
                                <p class="text-[11px] text-emerald-100">
                                    {{ $statusPetaLabel }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold">
                                <span>Resi: {{ $kodeResi }}</span>
                                <button type="button"
                                        onclick="salinResi('{{ $kodeResi }}', this)"
                                        title="Salin Nomor Resi"
                                        class="ml-1 px-2 py-0.5 rounded-full bg-white/20 hover:bg-white text-white hover:text-teal-800 text-[10px] font-extrabold transition cursor-pointer inline-flex items-center gap-1">
                                    <span>&#128203;</span>
                                    <span>Salin</span>
                                </button>
                            </div>
                            @if($stepAktif === 5 && empty($titipan->rating) && auth()->id() ===$titipan->pengirim_id)
                                <a href="{{ route('titipan.index') }}"
                                   class="px-3 py-1 rounded-full bg-amber-400 hover:bg-amber-300 text-slate-900 text-[11px] font-extrabold transition">
                                    ★ Nilai Traveler
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="p-6 md:p-7">
                    <!-- Peta Live Rute Perjalanan Traveler ala Shopee -->
                    @if(!$isDitolak)
                        <div class="mb-6 rounded-2xl overflow-hidden border border-slate-200 shadow-xs relative bg-slate-100">
                            <div id="map-titipan-{{ $titipan->id }}"
                                 class="w-full h-40 md:h-44 z-10"
                                 data-asal="{{ $kotaAsal }}"
                                 data-tujuan="{{ $kotaTujuan }}"
                                 data-progress="{{ $progressRatio }}"
                                 data-traveler="{{ $namaTraveler }}"
                                 data-status="{{ $statusPetaLabel }}">
                            </div>

                            <!-- Kartu Melayang Info Rute di Bawah Peta -->
                            <div class="bg-white/95 backdrop-blur-xs px-4 py-3 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3 text-xs">
                                <div class="flex items-center gap-2.5">
                                    <span class="inline-flex items-center gap-1 font-bold text-[#0F388A]">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#0F388A] inline-block"></span>
                                        {{ $kotaAsal }}
                                    </span>
                                    <span class="text-slate-400 font-bold">➔</span>
                                    <span class="inline-flex items-center gap-1 font-bold text-[#EE4D2D]">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#EE4D2D] inline-block"></span>
                                        {{ $kotaTujuan }}
                                    </span>
                                </div>
                                <div class="text-[11px] font-semibold text-slate-600">
                                    Kurir Traveler: <strong class="text-slate-800">{{ $namaTraveler }}</strong> • Progres Peta: <strong class="text-blue-700">{{ (int)($progressRatio * 100) }}%</strong>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Baris Info Barang, Foto & Badge Status -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-5 border-b border-slate-100">
                        <div class="flex items-start gap-3.5">
                            @if(!empty($titipan->foto_barang))
                                <a href="{{ asset('storage/' . $titipan->foto_barang) }}" target="_blank" title="Klik untuk perbesar foto">
                                    <img src="{{ asset('storage/' . $titipan->foto_barang) }}" alt="{{ $titipan->nama_barang }}"
                                         class="w-14 h-14 rounded-2xl object-cover border border-slate-200 shrink-0 shadow-sm">
                                </a>
                            @else
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                                    📦
                                </div>
                            @endif

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-extrabold text-slate-800">
                                        {{ $titipan->nama_barang }}
                                    </h2>
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                        {{ $titipan->berat_kg }} kg
                                    </span>
                                </div>

                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    <span class="font-bold text-slate-700">
                                        Rute: {{ $kotaAsal }}
                                        <span class="text-blue-600 mx-0.5">→</span>
                                        {{ $kotaTujuan }}
                                    </span>
                                    <span>•</span>
                                    <span>
                                        Traveler: <strong class="text-slate-700">{{ $namaTraveler }}</strong>
                                    </span>
                                    <span>•</span>
                                    <span>
                                        Penerima: <strong class="text-slate-700">{{ $titipan->nama_penerima }}</strong>
                                        @if(!empty($titipan->no_hp_penerima))
                                            ({{ $titipan->no_hp_penerima }})
                                        @endif
                                    </span>
                                </div>

                                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-500">
                                    <span>
                                        📅 Jadwal Berangkat:
                                        <strong class="text-slate-700">
                                            {{ $tglBerangkat->format('d M Y') }} ({{$jamBerangkatStr }})
                                        </strong>
                                    </span>
                                    <span>•</span>
                                    <span>
                                        ⏳ Estimasi Tiba:
                                        <strong class="text-emerald-700">{{ $rentangEstimasi }}</strong>
                                    </span>
                                </div>

                                <!-- Tombol Hubungi WhatsApp & Salin Resi ala Shopee -->
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <a href="{{ $linkWaTraveler }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#25D366] hover:bg-[#1EBE5D] text-white text-[11px] font-extrabold shadow-xs transition">
                                        <span>&#128172;</span>
                                        <span>Chat Traveler (WA)</span>
                                    </a>
                                    <button type="button"
                                            onclick="openShopeeChat({{ $titipan->id }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-[11px] font-extrabold shadow-xs transition cursor-pointer">
                                        <span>&#128172;</span>
                                        <span>Chat Langsung (In-App)</span>
                                    </button>
                                    <a href="{{ url('/portal-penerima?resi=' . urlencode($kodeResi)) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-[11px] font-bold transition">
                                        <span>&#128279;</span>
                                        <span>Buka Chat Penerima</span>
                                    </a>
                                    <button class="hidden">
                                    </button>
                                    <a class="hidden">
                                    </a>

                                    @if(!empty($titipan->no_hp_penerima))
                                        <a href="{{ $linkWaPenerima }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition">
                                            <span>&#128241;</span>
                                            <span>Chat Penerima (WA)</span>
                                        </a>
                                    @endif

                                    <button type="button"
                                            onclick="salinResi('{{ $kodeResi }}', this)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-bold transition cursor-pointer">
                                        <span>&#128203;</span>
                                        <span>Salin Resi ({{ $kodeResi }})</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 self-start md:self-center">
                            @if(!empty($titipan->biaya_titip))
                                <div class="text-left md:text-right mr-1">
                                    <p class="text-[10px] uppercase font-semibold text-slate-400">Biaya Titip</p>
                                    <p class="text-sm font-extrabold text-blue-600">
                                        Rp {{ number_format($titipan->biaya_titip, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endif

                            @if($isDitolak)
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                    {{ ucfirst($statusRaw) }}
                                </span>
                            @elseif($stepAktif == 5)
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                    Selesai
                                </span>
                            @else
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                    {{ ucwords($statusRaw) }}
                                </span>
                            @endif

                            @if($canUpdateStatus && !$isDitolak &&$stepAktif < 5)
                                <form action="{{ route('titipan.status', $titipan->id) }}" method="POST" onsubmit="return confirm('Tolak atau batalkan titipan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-full text-[11px] font-bold bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 transition cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Stepper 5 Tahap Horizontal -->
                    @if(!$isDitolak)
                        <div class="mt-5 pb-5 border-b border-slate-100">
                                                        <div class="flex items-center justify-between mb-2">
                                <p class="text-[11px] text-slate-500 font-medium">Status & Progres Pengiriman (Disinkronkan Langsung dengan Traveler):</p>
                                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold">Sinkronisasi Real-Time Traveler</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
                                @foreach($tahapan as $stepNum => $step)
                                    @php
                                        $isActive = $stepNum === $stepAktif;
                                        $isPassed = $stepNum < $stepAktif;
                                        $btnClass = $isActive
                                            ? 'bg-gradient-to-r from-[#0F388A] to-[#1D56C9] border-blue-700 text-white font-bold shadow-md shadow-blue-900/15'
                                            : ($isPassed
                                                ? 'bg-emerald-50 border-emerald-200 text-emerald-700 font-bold'
                                                : 'bg-slate-50 border-slate-200/80 text-slate-400 font-semibold');
                                    @endphp
                                    <div class="px-3.5 py-3 rounded-2xl border text-center transition flex items-center justify-center gap-2 select-none {{ $btnClass }}">
                                        @if($isPassed)
                                            <span class="w-4 h-4 rounded-full bg-emerald-500 text-white text-[10px] flex items-center justify-center shrink-0">&#10003;</span>
                                        @elseif($isActive)
                                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
                                        @endif
                                        <span class="text-xs">{{ $step['label'] }}</span>
                                    </div>
                                
{{-- Form Penentuan Kos Jalan oleh Traveler --}}
<div style="margin-top:8px;">
    <form action="{{ url('/titipan/' . $titipan->id . '/kos-jalan') }}" method="POST" style="display:inline-flex; flex-wrap:wrap; align-items:center; gap:6px; background:#fffbeb; border:1px solid #f59e0b; padding:6px 10px; border-radius:8px;">
        @csrf
        <span style="font-size:0.75rem; font-weight:700; color:#92400e;">🛣️ Kos Jalan (Rp):</span>
        <input type="number" name="kos_jalan" value="{{ $titipan->kos_jalan ?? 0 }}" min="0" step="1000" placeholder="Contoh: 15000" style="width:110px; padding:4px 8px; font-size:0.78rem; border:1px solid #d97706; border-radius:6px; background:#fff; color:#0f172a; font-weight:600;" required>
        <button type="submit" style="background:#d97706; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:0.75rem; font-weight:700; cursor:pointer;">Simpan Kos Jalan</button>
    </form>
</div>
@endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Timeline Detail Riwayat Pengiriman -->
                    <div class="mt-5 bg-slate-50/80 rounded-2xl p-4 md:p-5 border border-slate-100">
                        <div class="flex items-center justify-between mb-3.5">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-600 flex items-center gap-1.5">
                                <span>🚚</span> Riwayat Waktu Pengiriman
                            </h3>
                            <div class="flex items-center gap-2 text-[11px] text-slate-500 font-semibold">
                                <span>No. Resi: <strong class="text-slate-700">{{ $kodeResi }}</strong></span>
                                <button type="button"
                                        onclick="salinResi('{{ $kodeResi }}', this)"
                                        class="px-2 py-0.5 rounded-md bg-white hover:bg-blue-50 text-blue-600 border border-slate-200 text-[10px] font-bold transition cursor-pointer">
                                    Salin
                                </button>
                            </div>
                        </div>

                        <div class="relative pl-6 space-y-4 before:content-[''] before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-[2px] before:bg-slate-200">
                            @foreach($logs as $log)
                                <div class="relative flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                    <span class="absolute -left-6 top-1 w-4 h-4 rounded-full flex items-center justify-center
                                        {{ !empty($log['danger'])
                                            ? 'bg-rose-500 ring-4 ring-rose-100'
                                            : ($log['active']
                                                ? 'bg-emerald-500 ring-4 ring-emerald-100'
                                                : 'bg-slate-300') }}">
                                        @if($log['active'])
                                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        @endif
                                    </span>

                                    <div>
                                        <p class="text-xs font-bold {{ !empty($log['danger']) ? 'text-rose-600' : ($log['active'] ? 'text-emerald-700' : 'text-slate-700') }}">
                                            {{ $log['title'] }}
                                        </p>
                                        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                            {{ $log['desc'] }}
                                        </p>
                                    </div>

                                    <div class="text-[11px] font-semibold {{ $log['active'] ? 'text-emerald-700' : 'text-slate-400' }} shrink-0 sm:text-right">
                                        {{ $log['time'] }} WIB
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-3xl p-12 border border-slate-200/70 shadow-sm text-center">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            📍
        </div>
        <h3 class="text-base font-bold text-slate-800">Belum ada barang yang dilacak</h3>
        <p class="text-xs text-slate-500 mt-1 mb-5 max-w-md mx-auto">
            Kamu belum memiliki riwayat penitipan barang aktif. Mulai titipkan barang ke rute traveler yang tersedia.
        </p>
        <a href="{{ route('perjalanan.index') }}"
           class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-2">
            <span>🧳</span>
            <span>Cari Rute Traveler</span>
        </a>
    </div>
@endif

<script>
function salinResi(teks, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(teks);
    } else {
        const tmp = document.createElement('textarea');
        tmp.value = teks;
        document.body.appendChild(tmp);
        tmp.select();
        document.execCommand('copy');
        document.body.removeChild(tmp);
    }
    const asli = btn.innerHTML;
    btn.innerHTML = '<span>&#10003;</span> <span>Tersalin!</span>';
    setTimeout(() => { btn.innerHTML = asli; }, 1800);
}
document.addEventListener('DOMContentLoaded', function () {
    const cityCoords = {
        'batusangkar': [-0.4561, 100.5931],
        'tanah datar': [-0.4561, 100.5931],
        'padang': [-0.9471, 100.4172],
        'bukittinggi': [-0.3056, 100.3692],
        'bukit tinggi': [-0.3056, 100.3692],
        'payakumbuh': [-0.2202, 100.6308],
        'solok': [-0.7931, 100.6542],
        'sawahlunto': [-0.6775, 100.7781],
        'padang panjang': [-0.4663, 100.3986],
        'pariaman': [-0.6264, 100.1178],
        'dharmasraya': [-1.0500, 101.5500],
        'pasaman': [0.1500, 100.0500],
        'pekanbaru': [0.5071, 101.4478],
        'dumai': [1.6667, 101.4500],
        'jambi': [-1.6101, 103.6131],
        'palembang': [-2.9761, 104.7754],
        'medan': [3.5952, 98.6722],
        'bengkulu': [-3.7928, 102.2608],
        'lampung': [-5.4292, 105.2611],
        'bandar lampung': [-5.4292, 105.2611],
        'jakarta': [-6.2088, 106.8456],
        'bandung': [-6.9175, 107.6191],
        'yogyakarta': [-7.7956, 110.3695],
        'surabaya': [-7.2575, 112.7521]
    };

    async function getCoords(cityName) {
        const key = (cityName || '').trim().toLowerCase();
        const noSpaceKey = key.replace(/\s+/g, '');
        if (cityCoords[key]) return cityCoords[key];
        for (const k in cityCoords) {
            const kNoSpace = k.replace(/\s+/g, '');
            if (key.includes(k) || k.includes(key) || noSpaceKey.includes(kNoSpace)) {
                return cityCoords[k];
            }
        }
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(cityName + ', Indonesia')}`);
            const data = await res.json();
            if (data && data.length > 0) {
                return [parseFloat(data[0].lat), parseFloat(data[0].lon)];
            }
        } catch (e) {}
        return [-0.4561, 100.5931];
    }

    function pointOnCurve(start, mid, end, t) {
        return [
            (1 - t) * (1 - t) * start[0] + 2 * (1 - t) * t * mid[0] + t * t * end[0],
            (1 - t) * (1 - t) * start[1] + 2 * (1 - t) * t * mid[1] + t * t * end[1]
        ];
    }

    document.querySelectorAll('[id^="map-titipan-"]').forEach(async function (el) {
        const asal = el.dataset.asal;
        const tujuan = el.dataset.tujuan;
        const t = Math.max(0, Math.min(1, parseFloat(el.dataset.progress || '0')));
        const traveler = el.dataset.traveler || 'Traveler';
        const statusText = el.dataset.status || '';

        const start = await getCoords(asal);
        const end = await getCoords(tujuan);
        const mid = [
            (start[0] + end[0]) / 2 + (end[1] - start[1]) * 0.08,
            (start[1] + end[1]) / 2 - (end[0] - start[0]) * 0.08
        ];

        const routePoints = [];
        for (let i = 0; i <= 40; i++) {
            routePoints.push(pointOnCurve(start, mid, end, i / 40));
        }

        const passedPoints = [];
        const activeSteps = Math.round(t * 40);
        for (let j = 0; j <= activeSteps; j++) {
            passedPoints.push(pointOnCurve(start, mid, end, j / 40));
        }

        const currentPos = pointOnCurve(start, mid, end, t);

        const map = L.map(el.id, {
            scrollWheelZoom: false,
            zoomControl: true
        });

        // Tile OpenStreetMap gratis resmi (tanpa API key & tanpa watermark)
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        // Garis sisa rute (abu-abu putus-putus)
        L.polyline(routePoints, {
            color: '#64748B',
            weight: 4,
            dashArray: '7, 7',
            opacity: 0.75
        }).addTo(map);

        // Garis biru rute yang sudah ditempuh sesuai tombol 1-5
        if (passedPoints.length > 1) {
            L.polyline(passedPoints, {
                color: '#1D56C9',
                weight: 5,
                opacity: 0.95
            }).addTo(map);
        }

        // Pin Kota Asal (A)
        const startIcon = L.divIcon({
            className: '',
            html: '<div class="city-pin-start" style="width:26px;height:26px;">A</div>',
            iconSize: [26, 26],
            iconAnchor: [13, 13]
        });
        L.marker(start, { icon: startIcon }).addTo(map).bindPopup(`<strong>Kota Asal: ${asal}</strong>`);

        // Pin Kota Tujuan (B)
        const endIcon = L.divIcon({
            className: '',
            html: '<div class="city-pin-end" style="width:28px;height:28px;">B</div>',
            iconSize: [28, 28],
            iconAnchor: [14, 14]
        });
        L.marker(end, { icon: endIcon }).addTo(map).bindPopup(`<strong>Tujuan Penerima: ${tujuan}</strong>`);

        // Ikon Mobil Kurir diam di titik checkpoint tombol 1-5 yang aktif
        const courierIcon = L.divIcon({
            className: '',
            html: '<div class="courier-pin" style="width:36px;height:36px;">&#128666;</div>',
            iconSize: [36, 36],
            iconAnchor: [18, 18]
        });

        const courierMarker = L.marker(currentPos, { icon: courierIcon, zIndexOffset: 1000 })
            .addTo(map)
            .bindTooltip(`<strong>${statusText}</strong>`, {
                permanent: true,
                direction: 'top',
                offset: [0, -18],
                className: 'text-[11px] font-bold text-slate-800 shadow-sm'
            });

        const bounds = L.latLngBounds([start, end]);
        map.fitBounds(bounds, { padding: [36, 36], maxZoom: 11 });
        setTimeout(() => map.invalidateSize(), 200);
    });
});
</script>

<script>setInterval(() => { if (!document.hidden) window.location.reload(); }, 15000);</script>
@endsection