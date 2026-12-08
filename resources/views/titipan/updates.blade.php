@extends('layouts.app')

@section('title', 'Update Pengiriman & Rute Antar Multi-Drop')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>&#128666;</span> Kendali Kurir / Traveler (Multi-Drop)
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Update Pengiriman &amp; Titik Antar</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Setiap paket memiliki titik alamat penerima masing-masing di kota tujuan. Perbarui status per resi saat paket diantarkan satu per satu.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-white/15 backdrop-blur-xs px-4 py-3 rounded-2xl border border-white/20">
                <p class="text-[11px] text-blue-100 font-semibold">Total Muatan</p>
                <p class="text-xl font-extrabold">{{ $titipans->total() ?? $titipans->count() }} Paket</p>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs md:text-sm font-bold flex items-center gap-2">
        <span>&#10003;</span> {{ session('success') }}
    </div>
@endif

<!-- Peta Monitoring Multi-Titik Traveler -->
@if($titipans->count() > 0)
<div class="bg-white rounded-3xl shadow-xs border border-slate-200/80 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">&#128506;</span>
            <div>
                <h2 class="text-sm md:text-base font-extrabold text-slate-800">Peta Sebaran Titik Antar Penerima (Multi-Drop)</h2>
                <p class="text-[11px] text-slate-400">Pin merah menandai alamat spesifik tiap penerima di kota tujuan; pin biru menandai posisi paket</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Multi-Drop Tracking Active
        </span>
    </div>
    <div id="travelerTrackingMap" class="w-full h-80 z-0"></div>
</div>
@endif

<!-- Tabel Update Pengiriman -->
<div class="bg-white rounded-3xl shadow-xs border border-slate-200/80 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-sm">&#128205;</span>
            <h2 class="text-sm md:text-base font-extrabold text-slate-800">Daftar Paket &amp; Alamat Spesifik Penerima</h2>
        </div>
        <span class="text-xs font-bold text-slate-500">Menampilkan {{ $titipans->count() }} paket</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-5">Resi &amp; Barang</th>
                    <th class="py-3.5 px-4">Penerima &amp; Alamat Spesifik</th>
                    <th class="py-3.5 px-4">Status &amp; Posisi</th>
                    <th class="py-3.5 px-5 text-right">Update Per Paket &amp; Chat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs md:text-sm">
                @php $mapItems = []; @endphp
                @forelse($titipans as $idx => $titipan)
                    @php
                        $kodeResi = '#TK-' . str_pad($titipan->id, 5, '0', STR_PAD_LEFT);
                        $statusRaw = strtolower($titipan->status ?? 'menunggu');
                        $beratTampil = $titipan->berat_kg ?? $titipan->berat ?? 0;
                        $kotaAsal = $titipan->perjalanan->kota_asal ?? 'Batusangkar';
                        $kotaTujuan = $titipan->perjalanan->kota_tujuan ?? 'Jakarta Pusat';
                        $alamatDetail = $titipan->alamat_penerima ?? $titipan->catatan ?? $kotaTujuan;
                        $progres = match($statusRaw) {
                            'selesai' => 1.0,
                            'dalam_perjalanan' => 0.65,
                            'dijemput' => 0.3,
                            'diterima', 'diproses' => 0.15,
                            default => 0.0,
                        };
                        $badgeClass = match($statusRaw) {
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'dalam_perjalanan' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'dijemput', 'diterima', 'diproses' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'ditolak', 'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                        $posisiPeta = match($statusRaw) {
                            'selesai' => 'Tiba di alamat penerima (' . $kotaTujuan . ' - 100%)',
                            'dalam_perjalanan' => 'Menuju titik antar di ' . $kotaTujuan . ' (65%)',
                            'dijemput' => 'Dijemput di ' . $kotaAsal . ' (30%)',
                            'diterima', 'diproses' => 'Dikonfirmasi di ' . $kotaAsal . ' (15%)',
                            default => 'Menunggu di ' . $kotaAsal . ' (0%)',
                        };
                        $mapItems[] = [
                            'index' => $idx,
                            'resi' => $kodeResi,
                            'barang' => $titipan->nama_barang,
                            'penerima' => $titipan->nama_penerima ?? 'Penerima',
                            'asal' => strtolower(trim($kotaAsal)),
                            'tujuan' => strtolower(trim($kotaTujuan)),
                            'asalLabel' => $kotaAsal,
                            'tujuanLabel' => $kotaTujuan,
                            'alamat' => $alamatDetail,
                            'progres' => $progres,
                            'statusLabel' => $posisiPeta,
                        ];
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-5">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-extrabold mb-1">{{ $kodeResi }}</span>
                            <div class="font-extrabold text-slate-900">{{ $titipan->nama_barang }} ({{ $beratTampil }} kg)</div>
                            <div class="text-[11px] text-slate-500">Pengirim: {{ $titipan->user->name ?? 'Pengirim' }}</div>
                        </td>
                        <td class="py-4 px-4 max-w-xs">
                            <div class="font-bold text-slate-800">{{ $titipan->nama_penerima ?? '-' }} <span class="text-[11px] font-normal text-slate-500">({{ $kotaAsal }} &rarr; {{ $kotaTujuan }})</span></div>
                            <div class="text-[11px] text-blue-700 font-semibold mt-0.5">&#128204; {{ $alamatDetail }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-extrabold capitalize {{ $badgeClass }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ str_replace('_', ' ', $statusRaw) }}
                            </span>
                            <div class="text-[11px] text-slate-500 mt-1">{{ $posisiPeta }}</div>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                <form action="{{ route('titipan.status', $titipan->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf @method('PATCH')
                                    <select name="status" class="px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700">
                                        <option value="diterima" {{ in_array($statusRaw, ['diterima', 'diproses']) ? 'selected' : '' }}>Diterima Traveler</option>
                                        <option value="dijemput" {{ $statusRaw === 'dijemput' ? 'selected' : '' }}>Dijemput dari Pengirim</option>
                                        <option value="dalam_perjalanan" {{ $statusRaw === 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                                        <option value="selesai" {{ $statusRaw === 'selesai' ? 'selected' : '' }}>Selesai / Tiba di Penerima</option>
                                    </select>
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">Simpan</button>
                                </form>
                                <button type="button" onclick="openShopeeChat({{ $titipan->id }})" class="px-3 py-1.5 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-bold cursor-pointer">&#128172; Chat</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 px-6 text-center text-xs text-slate-400">Belum ada paket pengiriman yang perlu diperbarui.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($titipans, 'links') && $titipans->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">{{ $titipans->links() }}</div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('travelerTrackingMap');
    if (!mapEl || typeof L === 'undefined') return;

    const coords = {
        'padang': [-0.9471, 100.4172],
        'batusangkar': [-0.4556, 100.5919],
        'bukittinggi': [-0.3056, 100.3692],
        'bukit tinggi': [-0.3056, 100.3692],
        'payakumbuh': [-0.2202, 100.6308],
        'solok': [-0.7973, 100.6542],
        'sawahlunto': [-0.6808, 100.7775],
        'pariaman': [-0.6264, 100.1197],
        'padang panjang': [-0.4667, 100.4000],
        'sinjunjung': [-0.6928, 100.9553],
        'sijunjung': [-0.6928, 100.9553],
        'pekanbaru': [0.5071, 101.4478],
        'jakarta': [-6.2088, 106.8456],
        'jakarta pusat': [-6.1862, 106.8341]
    };

    const subCoords = {
        'menteng': [-6.1950, 106.8322],
        'tanah abang': [-6.2014, 106.8147],
        'kemayoran': [-6.1618, 106.8549],
        'senen': [-6.1781, 106.8427],
        'gambir': [-6.1754, 106.8272],
        'cempaka putih': [-6.1764, 106.8689],
        'johar baru': [-6.1839, 106.8569],
        'sawah besar': [-6.1536, 106.8336],
        'cikini': [-6.1903, 106.8404],
        'sudirman': [-6.2088, 106.8218]
    };

    const items = @json($mapItems);
    const map = L.map('travelerTrackingMap').setView([-3.2, 103.5], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = [];
    items.forEach(item => {
        const start = coords[item.asal] || [-0.4556, 100.5919];
        let end = coords[item.tujuan] || [-6.1862, 106.8341];
        const detailLower = (item.alamat || '').toLowerCase();

        let matchedSub = false;
        for (const [k, v] of Object.entries(subCoords)) {
            if (detailLower.includes(k)) { end = v; matchedSub = true; break; }
        }
        // Jika kecamatan belum spesifik, beri offset kecil agar tiap titik multi-drop tetap terlihat terpisah
        if (!matchedSub && item.index > 0) {
            const angle = (item.index * 0.9);
            end = [end[0] + Math.sin(angle) * 0.012, end[1] + Math.cos(angle) * 0.012];
        }

        const curLat = start[0] + (end[0] - start[0]) * item.progres;
        const curLng = start[1] + (end[1] - start[1]) * item.progres;

        L.polyline([start, end], { color: '#2563EB', weight: 2.5, dashArray: '6, 6' }).addTo(map);
        L.circleMarker(end, { radius: 6, color: '#DC2626', fillColor: '#EF4444', fillOpacity: 0.95 })
            .addTo(map)
            .bindPopup(`<strong>Titik Antar ${item.resi}</strong><br>Penerima: ${item.penerima}<br>Alamat: ${item.alamat}`);

        const marker = L.marker([curLat, curLng]).addTo(map);
        marker.bindPopup(`
            <div style="font-size:12px;">
                <strong>${item.resi} - ${item.barang}</strong><br>
                Penerima: <strong>${item.penerima}</strong><br>
                Alamat: ${item.alamat}<br>
                <span style="color:#0F388A;font-weight:bold;">${item.statusLabel}</span>
            </div>
        `);
        bounds.push(start, end);
    });

    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [35, 35] });
    }
});
</script>
@endsection