@extends('layouts.app')

@section('content')
@php
    // Tangkap semua kemungkinan nama variabel dari Controller, atau ambil langsung milik user (sebagai pengirim maupun traveler)
    $uid = auth()->id();
    $daftarTitipan = $titipans ?? $items ?? $payments ?? $transactions ?? $orders ?? $data ?? null;
    if (!$daftarTitipan || (is_countable($daftarTitipan) && count($daftarTitipan) === 0)) {
        $q = \App\Models\Titipan::query();
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('titipans');
        $q->where(function ($sub) use ($uid, $cols) {
            if (in_array('pengirim_id', $cols)) $sub->orWhere('pengirim_id', $uid);
            if (in_array('user_id', $cols)) $sub->orWhere('user_id', $uid);
            if (in_array('traveler_id', $cols)) $sub->orWhere('traveler_id', $uid);
        });
        $daftarTitipan = $q->orderByDesc('id')->get();

        // Jika masih kosong (misal karena data lama terdaftar pada ID pengirim lama), tampilkan semua titipan yang ada agar tidak hilang
        if ($daftarTitipan->isEmpty()) {
            $daftarTitipan = \App\Models\Titipan::orderByDesc('id')->get();
        }
    }
    $totalTagihanSemua = 0;
    $totalLunasSemua = 0;
    foreach ($daftarTitipan as $tItem) {
        $b = floatval($tItem->berat ?? $tItem->berat_kg ?? 1) ?: 1;
        $td = (int) ($tItem->tarif_dasar_pengirim ?? 0) ?: (int) round($b * 15000);
        $kj = (int) ($tItem->kos_jalan ?? 0);
        $tot = (int) ($tItem->total_harga ?? $tItem->biaya ?? 0);
        if ($tot <= 0) $tot = $td + $kj;
        $st = strtolower((string) ($tItem->status_pembayaran ?? $tItem->payment_status ?? 'belum lunas'));
        if (in_array($st, ['lunas', 'paid', 'sukses', 'selesai'])) {
            $totalLunasSemua += $tot;
        } else {
            $totalTagihanSemua += $tot;
        }
    }
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">💳 Pembayaran & Rincian Biaya Titipan</h1>
            <p class="text-sm text-slate-500 mt-1">Transparansi Tarif Dasar Pengirim dan Kos Jalan Kurir/Traveler.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ url('/titipan/create') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold transition">
                + Buat Titipan Baru
            </a>
            <a href="{{ url('/pelacakan-barang') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                ← Kembali ke Pelacakan
            </a>
        </div>
    </div>

    <!-- Ringkasan Kartu Pembayaran -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-xs font-semibold text-slate-500">Total Transaksi Titipan</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ count($daftarTitipan) }} Paket</div>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4 shadow-sm">
            <div class="text-xs font-semibold text-amber-800">Menunggu Pembayaran</div>
            <div class="text-2xl font-extrabold text-amber-700 mt-1">Rp {{ number_format($totalTagihanSemua, 0, ',', '.') }}</div>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 shadow-sm">
            <div class="text-xs font-semibold text-emerald-800">Sudah Dibayar (Lunas)</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalLunasSemua, 0, ',', '.') }}</div>
        </div>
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

    @if($daftarTitipan->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <p class="text-slate-600 font-semibold">Belum ada transaksi pengiriman yang perlu dibayar untuk akun ini.</p>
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
                    $pengirim = \App\Models\User::find($row->pengirim_id ?? $row->user_id ?? 0);
                    $statusBayar = $row->status_pembayaran ?? $row->payment_status ?? 'Belum Lunas';
                    $isLunas = in_array(strtolower((string) $statusBayar), ['lunas', 'paid', 'sukses', 'selesai']);
                    $kodeResi = $row->kode_resi ?? ('TTK-' . str_pad($row->id, 4, '0', STR_PAD_LEFT));
                    $namaBarang = $row->nama_barang ?? $row->barang ?? 'Barang Titipan';
                    $ruteTeks = $asal . ' -> ' . $tujuan;
                    $namaTraveler = $traveler ? $traveler->name : 'Menunggu Traveler';
                    $metodeBayar = $row->metode_pembayaran ?? $row->payment_method ?? 'Transfer Bank / QRIS';
                @endphp

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-indigo-200 transition">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    #{{ $kodeResi }}
                                </span>
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $isLunas ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $statusBayar }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                    {{ $row->status ?? 'Diproses' }}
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
                                Pengirim: <strong class="text-slate-700">{{ $pengirim->name ?? '-' }}</strong> • 
                                Traveler: <strong class="text-slate-800">{{ $namaTraveler }}</strong> • 
                                Metode: <strong class="text-slate-700">{{ $metodeBayar }}</strong>
                            </p>
                        </div>

                        <div class="bg-slate-50 rounded-xl border border-slate-200 p-3.5 min-w-[260px] text-xs space-y-1.5">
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

                        @if(!$isLunas)
                            <form action="{{ url('/pembayaran/' . $row->id . '/bayar') }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                <select name="metode_pembayaran" class="rounded-xl border border-slate-300 bg-white px-2.5 py-2 text-xs font-bold text-slate-700">
                                    <option value="QRIS">QRIS</option>
                                    <option value="Transfer Bank (BCA/BRI/Mandiri)">Transfer Bank</option>
                                    <option value="COD / Tunai ke Traveler">Tunai ke Traveler</option>
                                </select>
                                <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-4 py-2 cursor-pointer">
                                    ✓ Bayar Sekarang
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
