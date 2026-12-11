@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">💳 Pembayaran & Rincian Biaya Titipan</h1>
            <p class="text-sm text-slate-500 mt-1">Transparansi Tarif Dasar Pengirim dan Kos Jalan Kurir/Traveler.</p>
        </div>
        <a href="{{ url('/pelacakan-barang') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
            ← Kembali ke Pelacakan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    @php
        $daftarTitipan = $titipans ?? $items ?? $payments ?? collect();
    @endphp

    @if($daftarTitipan->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <p class="text-slate-600 font-semibold">Belum ada transaksi pengiriman yang perlu dibayar.</p>
            <a href="{{ url('/titipan/create') }}" class="mt-4 inline-block rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold px-5 py-2.5">
                + Buat Titipan Baru
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4">
            @foreach($daftarTitipan as $row)
                @php
                    $berat = floatval($row->berat ?? $row->berat_kg ?? 1) ?: 1;
                    $tarifDasar = (int) ($row->tarif_dasar_pengirim ?? 0) ?: (int) round($berat * 15000);
                    $kosJalan = (int) ($row->kos_jalan ?? 0);
                    $totalBayar = (int) ($row->total_harga ?? $row->biaya ?? 0);
                    if ($totalBayar <= 0) {
                        $totalBayar = $tarifDasar + $kosJalan;
                    }
                    $asal = $row->asal ?? $row->kota_asal ?? '-';
                    $tujuan = $row->tujuan ?? $row->kota_tujuan ?? '-';
                    $traveler = !empty($row->traveler_id) ? \App\Models\User::find($row->traveler_id) : null;
                    $statusBayar = $row->status_pembayaran ?? $row->payment_status ?? 'Belum Lunas';
                    $kodeResi = $row->kode_resi ?? ('TTK-' . str_pad($row->id, 4, '0', STR_PAD_LEFT));
                    $namaBarang = $row->nama_barang ?? $row->barang ?? 'Barang Titipan';
                    $ruteTeks = $asal . ' -> ' . $tujuan;
                    $namaTraveler = $traveler ? $traveler->name : 'Belum ditentukan';
                @endphp

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-indigo-200 transition">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    #{{ $kodeResi }}
                                </span>
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ strtolower($statusBayar) === 'lunas' || strtolower($statusBayar) === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $statusBayar }}
                                </span>
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900">
                                {{ $namaBarang }} ({{ $berat }} kg)
                            </h3>
                            <p class="text-xs font-semibold text-slate-600">
                                Rute: <span class="text-indigo-700 font-bold">{{ $asal }} → {{ $tujuan }}</span>
                                • Penerima: <strong>{{ $row->nama_penerima ?? '-' }}</strong>
                            </p>
                            <p class="text-xs text-slate-500">
                                Kurir / Traveler:
                                @if($traveler)
                                    <strong class="text-slate-800">{{ $traveler->name }}</strong>
                                @else
                                    <span class="italic text-amber-600">Menunggu Traveler mengambil rute</span>
                                @endif
                            </p>
                        </div>

                        <div class="bg-slate-50 rounded-xl border border-slate-200 p-3.5 min-w-[250px] text-xs space-y-1.5">
                            <div class="flex justify-between text-slate-600">
                                <span>Tarif Dasar Pengirim:</span>
                                <span class="font-bold text-slate-800">Rp {{ number_format($tarifDasar, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Kos Jalan Kurir:</span>
                                <span class="font-bold text-slate-800">Rp {{ number_format($kosJalan, 0, ',', '.') }}</span>
                            </div>
                            <div class="border-t border-slate-200 pt-1.5 flex justify-between text-sm font-extrabold text-indigo-700">
                                <span>Total Tagihan:</span>
                                <span>Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                        <button type="button"
                            data-resi="{{ $kodeResi }}"
                            data-barang="{{ $namaBarang }}"
                            data-rute="{{ $ruteTeks }}"
                            data-traveler="{{ $namaTraveler }}"
                            data-tarif="{{ number_format($tarifDasar, 0, ',', '.') }}"
                            data-kos="{{ number_format($kosJalan, 0, ',', '.') }}"
                            data-total="{{ number_format($totalBayar, 0, ',', '.') }}"
                            data-status="{{ $statusBayar }}"
                            onclick="bukaKuitansiBtn(this)"
                            class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-extrabold px-4 py-2 cursor-pointer">
                            🧾 Lihat Rincian Kuitansi
                        </button>

                        @if(strtolower($statusBayar) !== 'lunas' && strtolower($statusBayar) !== 'paid')
                            <form action="{{ url('/pembayaran/' . $row->id . '/bayar') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-4 py-2 cursor-pointer">
                                    ✓ Konfirmasi Bayar Sekarang
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div id="modalKuitansi" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-base font-extrabold text-slate-900">🧾 Kuitansi Pembayaran TitipKirim</h3>
            <button type="button" onclick="tutupKuitansi()" class="text-slate-400 hover:text-slate-700 font-bold text-lg cursor-pointer">&times;</button>
        </div>
        <div class="space-y-2.5 text-xs text-slate-700">
            <div class="flex justify-between"><span class="text-slate-500">Kode Resi:</span><strong id="kResi">-</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Barang:</span><strong id="kBarang">-</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Rute:</span><strong id="kRute">-</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Traveler / Kurir:</span><strong id="kTraveler">-</strong></div>
            <hr class="border-slate-200 my-2">
            <div class="flex justify-between"><span class="text-slate-500">Tarif Dasar Pengirim:</span><span class="font-bold">Rp <span id="kTarif">0</span></span></div>
            <div class="flex justify-between"><span class="text-slate-500">Kos Jalan Kurir:</span><span class="font-bold">Rp <span id="kKos">0</span></span></div>
            <div class="flex justify-between text-sm font-extrabold text-indigo-700 pt-2 border-t border-slate-200">
                <span>Total Dibayar:</span><span>Rp <span id="kTotal">0</span></span>
            </div>
            <div class="flex justify-between pt-1"><span class="text-slate-500">Status:</span><strong id="kStatus">-</strong></div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button" onclick="window.print()" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold px-4 py-2 cursor-pointer">Cetak</button>
            <button type="button" onclick="tutupKuitansi()" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold px-4 py-2 cursor-pointer">Tutup</button>
        </div>
    </div>
</div>

<script>
function bukaKuitansiBtn(btn) {
    document.getElementById('kResi').textContent = btn.dataset.resi;
    document.getElementById('kBarang').textContent = btn.dataset.barang;
    document.getElementById('kRute').textContent = btn.dataset.rute;
    document.getElementById('kTraveler').textContent = btn.dataset.traveler;
    document.getElementById('kTarif').textContent = btn.dataset.tarif;
    document.getElementById('kKos').textContent = btn.dataset.kos;
    document.getElementById('kTotal').textContent = btn.dataset.total;
    document.getElementById('kStatus').textContent = btn.dataset.status;
    const modal = document.getElementById('modalKuitansi');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function tutupKuitansi() {
    const modal = document.getElementById('modalKuitansi');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endsection
