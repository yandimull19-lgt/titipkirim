@extends('layouts.app')

@section('title', 'Pembayaran Titipan')

@section('content')
@php
    $daftarTitipan = $titipans ?? collect();
    $belumBayarList = $daftarTitipan->whereNotIn('status_pembayaran', ['dibayar', 'lunas', 'paid']);
    $lunasList = $daftarTitipan->whereIn('status_pembayaran', ['dibayar', 'lunas', 'paid']);
    $totalBelumBayar = $totalBelumBayar ?? $belumBayarList->sum('biaya_pengiriman');
    $totalLunas = $totalLunas ?? $lunasList->sum('biaya_pengiriman');
@endphp

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>💳</span> Tagihan & Konfirmasi Pembayaran
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Pembayaran Ongkos Titip</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Selesaikan pembayaran ongkos kirim barang titipan Anda agar traveler dapat segera memproses pengiriman.
            </p>
        </div>

        <div class="flex items-center gap-2.5 bg-white/15 backdrop-blur-sm px-4 py-2.5 rounded-2xl border border-white/20 self-start md:self-auto">
            <span class="text-xs text-blue-100">Tagihan Aktif:</span>
            <span class="text-base font-extrabold text-amber-300">{{ $belumBayarList->count() }} Item</span>
        </div>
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

<!-- 2 Kartu Ringkasan Pembayaran -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex items-center justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-[11px] font-bold mb-2">
                <span>⏳</span> Perlu Dibayar
            </span>
            <p class="text-xs font-semibold text-slate-500">Total Tagihan Belum Lunas</p>
            <h2 class="text-2xl md:text-3xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }}
    @if(($item->kos_jalan ?? 0) > 0)
        <div style="font-size:0.7rem; font-weight:600; color:#d97706; margin-top:2px;">
            (Termasuk Kos Jalan: Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }})
        </div>
    @else
        <div style="font-size:0.68rem; color:#64748b; margin-top:2px;">
            Kos Jalan: Menunggu Traveler
        </div>
    @endif
    @if(($item->kos_jalan ?? 0) > 0)
        <div style="font-size:0.7rem; font-weight:600; color:#d97706; margin-top:2px;">
            (Termasuk Kos Jalan: Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }}
    @if(($item->kos_jalan ?? 0) > 0)
        <div style="font-size:0.7rem; font-weight:600; color:#d97706; margin-top:2px;">
            (Termasuk Kos Jalan: Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }})
        </div>
    @else
        <div style="font-size:0.68rem; color:#64748b; margin-top:2px;">
            Kos Jalan: Menunggu Traveler
        </div>
    @endif)
        </div>
    @else
        <div style="font-size:0.68rem; color:#64748b; margin-top:2px;">
            Kos Jalan: Menunggu Traveler
        </div>
    @endif
            </h2>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-sm flex items-center justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold mb-2">
                <span>✅</span> Sudah Lunas
            </span>
            <p class="text-xs font-semibold text-slate-500">Total Pembayaran Selesai</p>
            <h2 class="text-2xl md:text-3xl font-extrabold text-emerald-600 mt-1">
                Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }}
    @if(($item->kos_jalan ?? 0) > 0)
        <div style="font-size:0.7rem; font-weight:600; color:#d97706; margin-top:2px;">
            (Termasuk Kos Jalan: Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }})
        </div>
    @else
        <div style="font-size:0.68rem; color:#64748b; margin-top:2px;">
            Kos Jalan: Menunggu Traveler
        </div>
    @endif
            </h2>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>
</div>

<!-- Daftar Tagihan & Riwayat Pembayaran -->
<div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-extrabold text-slate-800">Daftar Tagihan Titipan Anda</h2>
            <p class="text-[11px] text-slate-500">Pilih metode pembayaran (DANA, OVO, GoPay, QRIS, Transfer Bank, atau COD) lalu klik Bayar.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-4 px-6">Barang & Rute</th>
                    <th class="py-4 px-5">Traveler</th>
                    <th class="py-4 px-5">Nominal Tagihan</th>
                    <th class="py-4 px-5">Status</th>
                    <th class="py-4 px-6 text-right">Aksi Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($daftarTitipan as $item)
                    @php
                        $statusBayar = strtolower($item->status_pembayaran ?? 'belum_bayar');
                        $isLunas = in_array($statusBayar, ['dibayar', 'lunas', 'paid']);
                        $asal = $item->perjalanan->kota_asal ?? '-';
                        $tujuan = $item->perjalanan->kota_tujuan ?? '-';
                        $travelerName = $item->perjalanan->user->name ?? 'Traveler';
                        $nominal = $item->biaya_pengiriman ?? 0;
                    @endphp
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6">
                            <p class="font-extrabold text-slate-800 capitalize">{{ $item->nama_barang }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $asal }} → {{ $tujuan }} • Berat {{ $item->berat_kg }} kg
                            </p>
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-semibold text-slate-700">
                            {{ $travelerName }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap font-extrabold text-blue-700">
                            Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }}
    @if(($item->kos_jalan ?? 0) > 0)
        <div style="font-size:0.7rem; font-weight:600; color:#d97706; margin-top:2px;">
            (Termasuk Kos Jalan: Rp {{ number_format(((int) round(((floatval($item->berat_kg ?? 1) ?: 1)) * 15000) + (int) ($item->kos_jalan ?? 0)), 0, ",", ".") }})
        </div>
    @else
        <div style="font-size:0.68rem; color:#64748b; margin-top:2px;">
            Kos Jalan: Menunggu Traveler
        </div>
    @endif
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            @if($isLunas)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    Lunas ({{ strtoupper($item->metode_pembayaran ?? 'DANA') }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    Belum Bayar
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            @if(!$isLunas)
                                <form action="{{ route('titipan.pay', $item->id) }}" method="POST" class="inline-flex items-center justify-end gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="metode_pembayaran"
                                            class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-white text-xs font-bold text-slate-700 focus:border-blue-500 focus:outline-none cursor-pointer">
                                        <option value="DANA">DANA</option>
                                        <option value="OVO">OVO</option>
                                        <option value="GoPay">GoPay</option>
                                        <option value="QRIS">QRIS</option>
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                                    </select>
                                    <button type="submit"
                                            class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition cursor-pointer" data-id="{{ $item->id }}" data-barang="{{ $item->nama_barang ?? $item->barang ?? "Paket Titipan" }}" data-penerima="{{ $item->nama_penerima ?? $item->penerima ?? "Penerima Paket" }}" data-traveler="{{ $item->perjalanan->traveler->name ?? $item->traveler->name ?? "Traveler TitipKirim" }}" data-rute="{{ ($item->perjalanan->kota_asal ?? $item->asal ?? "") . " → " . ($item->perjalanan->kota_tujuan ?? $item->tujuan ?? "") }}" data-berat="{{ floatval($item->berat ?? $item->berat_kg ?? 1) ?: 1 }}" data-kosjalan="{{ (int) ($item->kos_jalan ?? 0) }}">
                                        Bayar
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] font-bold text-emerald-600">✔ Terkonfirmasi
                                    <button type="button" class="btn-trigger-edit-pay" data-metode="{{ $item->metode_pembayaran ?? $item->payment_method ?? 'DANA' }}" data-status="{{ $item->status_pembayaran ?? $item->payment_status ?? 'Lunas' }}" style="margin-left:0.45rem; padding:0.32rem 0.68rem; border-radius:0.5rem; border:1px solid #cbd5e1; background:#fff; color:#1d4ed8; font-size:0.75rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:0.25rem; position:relative; z-index:30;">✏️ Edit</button>
<button type="button" data-kosjalan="{{ (int) ($item->kos_jalan ?? 0) }}" class="btn-trigger-kuitansi" data-metode="{{ $item->metode_pembayaran ?? $item->payment_method ?? 'DANA' }}" data-tanggal="{{ optional($item->updated_at)->format('d M Y, H:i') ?? date('d M Y, H:i') }}" style="margin-left:0.35rem; padding:0.32rem 0.68rem; border-radius:0.5rem; border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; font-size:0.75rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:0.25rem; position:relative; z-index:30;">🧾 Kuitansi</button></span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">
                            Belum ada tagihan pembayaran titipan. Silakan buat titipan terlebih dahulu di menu Rute Traveler.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



<!-- TK_DIRECT_PAY_START -->
<div id="modalEditPembayaran" style="display:none; position:fixed; inset:0; z-index:999999; background:rgba(15,23,42,0.65); align-items:center; justify-content:center; padding:1rem;">
    <div style="background:#fff; border-radius:1rem; width:100%; max-width:430px; overflow:hidden; box-shadow:0 20px 35px rgba(15,23,42,0.35);">
        <div style="background:linear-gradient(135deg,#1d4ed8,#2563eb); color:#fff; padding:1rem 1.25rem; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div style="font-weight:800; font-size:1rem;">✏️ Edit Pembayaran Titipan</div>
                <div id="editPaySubtitle" style="font-size:0.78rem; color:#dbeafe;">Ubah metode atau nominal</div>
            </div>
            <button type="button" onclick="document.getElementById('modalEditPembayaran').style.display='none'" style="background:rgba(255,255,255,0.2); border:none; color:#fff; width:28px; height:28px; border-radius:9999px; cursor:pointer; font-weight:bold;" data-id="{{ $item->id }}" data-barang="{{ $item->nama_barang ?? $item->barang ?? "Paket Titipan" }}" data-penerima="{{ $item->nama_penerima ?? $item->penerima ?? "Penerima Paket" }}" data-traveler="{{ $item->perjalanan->traveler->name ?? $item->traveler->name ?? "Traveler TitipKirim" }}" data-rute="{{ ($item->perjalanan->kota_asal ?? $item->asal ?? "") . " → " . ($item->perjalanan->kota_tujuan ?? $item->tujuan ?? "") }}" data-berat="{{ floatval($item->berat ?? $item->berat_kg ?? 1) ?: 1 }}" data-kosjalan="{{ (int) ($item->kos_jalan ?? 0) }}">✕</button>
        </div>
        <form id="formEditPembayaran" method="POST" action="" style="padding:1.25rem; display:flex; flex-direction:column; gap:0.85rem;">
            @csrf
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:0.3rem; color:#334155;">Metode Pembayaran</label>
                <select id="editPayMetode" name="metode_pembayaran" style="width:100%; padding:0.6rem; border:1px solid #cbd5e1; border-radius:0.6rem; background:#f8fafc;">
                    <option value="DANA">DANA</option>
                    <option value="OVO">OVO</option>
                    <option value="GoPay">GoPay</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="COD (BAYAR DI TEMPAT)">COD (Bayar di Tempat)</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:0.3rem; color:#334155;">Nominal Tagihan (Rp)</label>
                <input type="number" id="editPayNominal" name="nominal" min="0" step="500" style="width:100%; padding:0.6rem; border:1px solid #cbd5e1; border-radius:0.6rem; background:#f8fafc;" required>
            </div>
            <div>
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:0.3rem; color:#334155;">Status Pembayaran</label>
                <select id="editPayStatus" name="status_pembayaran" style="width:100%; padding:0.6rem; border:1px solid #cbd5e1; border-radius:0.6rem; background:#f8fafc;">
                    <option value="Lunas">Lunas</option>
                    <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:0.5rem; margin-top:0.3rem;">
                <button type="button" onclick="document.getElementById('modalEditPembayaran').style.display='none'" style="padding:0.55rem 1rem; border-radius:0.6rem; border:1px solid #cbd5e1; background:#fff; font-weight:600; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:0.55rem 1.15rem; border-radius:0.6rem; border:none; background:#1d4ed8; color:#fff; font-weight:700; cursor:pointer;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="modalBarcodePembayaran" style="display:none; position:fixed; inset:0; z-index:999999; background:rgba(15,23,42,0.65); align-items:center; justify-content:center; padding:1rem;">
    <div style="background:#fff; border-radius:1.25rem; width:100%; max-width:400px; overflow:hidden; box-shadow:0 25px 40px rgba(15,23,42,0.35); text-align:center;">
        <div id="qrHeaderBg" style="background:linear-gradient(135deg,#118eea,#0066b2); color:#fff; padding:1.1rem; position:relative;">
            <button type="button" onclick="document.getElementById('modalBarcodePembayaran').style.display='none'" style="position:absolute; right:1rem; top:1rem; background:rgba(255,255,255,0.2); border:none; color:#fff; width:28px; height:28px; border-radius:9999px; cursor:pointer; font-weight:bold;">✕</button>
            <div id="qrMethodBadge" style="display:inline-block; background:rgba(255,255,255,0.2); padding:0.2rem 0.75rem; border-radius:9999px; font-size:0.72rem; font-weight:800; margin-bottom:0.3rem;">DANA E-WALLET</div>
            <div style="font-size:1.05rem; font-weight:800;">Scan Barcode Pembayaran</div>
            <div id="qrItemTitle" style="font-size:0.78rem; opacity:0.9;">Paket Titipan</div>
        </div>
        <div style="padding:1.25rem;">
            <div style="font-size:0.75rem; color:#64748b; font-weight:600;">Total Tagihan</div>
            <div id="qrNominalText" style="font-size:1.5rem; font-weight:900; color:#0f172a; margin:0.15rem 0 0.85rem;">Rp 0</div>
            <div style="display:inline-block; padding:0.8rem; background:#fff; border:2px dashed #94a3b8; border-radius:1rem;">
                <img id="qrBarcodeImg" src="" alt="Barcode" style="width:185px; height:185px; display:block;">
            </div>
            <div id="qrAccountInfo" style="margin-top:0.8rem; background:#f8fafc; border:1px solid #e2e8f0; border-radius:0.7rem; padding:0.6rem 0.8rem; font-size:0.78rem; color:#334155;"></div>
            <div style="display:flex; gap:0.6rem; margin-top:1rem;">
                <button type="button" onclick="document.getElementById('modalBarcodePembayaran').style.display='none'" style="flex:1; padding:0.62rem; border-radius:0.7rem; border:1px solid #cbd5e1; background:#fff; font-weight:700; cursor:pointer;">Batal</button>
                <button type="button" id="btnConfirmBarcodePay" style="flex:1.6; padding:0.62rem; border-radius:0.7rem; border:none; background:#16a34a; color:#fff; font-weight:800; cursor:pointer;">✅ Sudah Bayar</button>
            </div>
        </div>
    </div>
</div>

<div id="modalKuitansiPembayaran" style="display:none; position:fixed; inset:0; z-index:999999; background:rgba(15,23,42,0.65); align-items:center; justify-content:center; padding:1rem; overflow-y:auto;">
    <div id="printableKuitansiArea" style="background:#fff; border-radius:1.1rem; width:100%; max-width:480px; overflow:hidden; box-shadow:0 25px 40px rgba(15,23,42,0.35); border:1px solid #e2e8f0; margin:auto;">
        <div style="background:#0f172a; color:#fff; padding:1.05rem 1.35rem; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <div style="font-weight:900; font-size:1rem; letter-spacing:0.03em;">TITIPKIRIM LOGISTIK</div>
                <div style="font-size:0.72rem; color:#94a3b8;">Kuitansi Pembayaran Resmi</div>
            </div>
            <span style="background:#10b981; color:#fff; font-size:0.7rem; font-weight:800; padding:0.25rem 0.7rem; border-radius:9999px;">✓ LUNAS</span>
        </div>
        <div style="padding:1.2rem 1.35rem; font-size:0.8rem; color:#1e293b;">
            <div style="display:flex; justify-content:space-between; padding-bottom:0.65rem; border-bottom:1px dashed #cbd5e1; margin-bottom:0.75rem;">
                <div>
                    <div style="color:#64748b; font-size:0.68rem;">No. Kuitansi / Resi</div>
                    <div id="kuiNoResi" style="font-weight:800; font-size:0.9rem; color:#0f172a;">#INV-TK-00001</div>
                </div>
                <div style="text-align:right;">
                    <div style="color:#64748b; font-size:0.68rem;">Tanggal Pembayaran</div>
                    <div id="kuiTanggal" style="font-weight:700;">{{ date('d M Y, H:i') }}</div>
                </div>
            </div>

            {{-- Rincian Pengiriman --}}
            <div style="font-size:0.7rem; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:0.35rem;">Rincian Pengiriman</div>
            <div style="display:flex; flex-direction:column; gap:0.42rem; background:#f8fafc; padding:0.8rem 0.9rem; border-radius:0.75rem; border:1px solid #e2e8f0; margin-bottom:0.8rem;">
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Pengirim:</span><strong>{{ auth()->user()->name ?? 'Pengirim' }}</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Penerima:</span><strong id="kuiPenerima">-</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Traveler / Kurir:</span><strong id="kuiTraveler">-</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Nama Barang:</span><strong id="kuiBarang">-</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Rute Pengiriman:</span><strong id="kuiRute">-</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Berat Paket:</span><strong id="kuiBerat">-</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Metode Bayar:</span><strong id="kuiMetode" style="color:#1d4ed8;">DANA</strong></div>
            </div>

            {{-- Rincian Biaya Tagihan (Ongkos Dasar + Kos Jalan + Total Pengirim) --}}
            <div style="font-size:0.7rem; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:0.35rem;">Rincian Biaya Tagihan</div>
            <div style="display:flex; flex-direction:column; gap:0.45rem; background:#fffbeb; padding:0.85rem 0.95rem; border-radius:0.75rem; border:1px solid #fde68a;">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#78350f;">Ongkos Dasar (<span id="kuiRumusBerat">1 kg × Rp 15.000</span>):</span>
                    <strong id="kuiOngkosDasar" style="color:#0f172a;">Rp 0</strong>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#78350f;">Ongkos Pengirim (Biaya Kirim Paket):</span>
                    <strong id="kuiOngkosPengirim" style="color:#1d4ed8;">Rp 0</strong>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#78350f;">Kos Jalan (Tambahan Jarak Traveler):</span>
                    <strong id="kuiKosJalan" style="color:#d97706;">Rp 0</strong>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#78350f;">Biaya Layanan Aplikasi:</span>
                    <strong style="color:#059669;">Rp 0 (Gratis)</strong>
                </div>
            </div>

            <div style="margin-top:0.75rem; padding:0.75rem 0.95rem; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:0.75rem; display:flex; justify-content:space-between; align-items:center;">
                <span style="font-weight:800; color:#065f46;">TOTAL DIBAYAR PENGIRIM</span>
                <span id="kuiTotal" style="font-size:1.2rem; font-weight:900; color:#047857;">Rp 0</span>
            </div>

            <div style="display:flex; align-items:center; justify-content:space-between; margin-top:0.85rem; padding-top:0.75rem; border-top:1px dashed #cbd5e1;">
                <div style="font-size:0.68rem; color:#64748b; max-width:265px; line-height:1.35;">Bukti pembayaran sah diterbitkan secara elektronik oleh sistem <strong>TitipKirim</strong>.</div>
                <img id="kuiMiniQr" src="" alt="QR" style="width:56px; height:56px; border:1px solid #cbd5e1; border-radius:0.4rem; padding:2px;">
            </div>
            <div class="no-print-kui" style="display:flex; justify-content:flex-end; gap:0.5rem; margin-top:0.95rem;">
                <button type="button" onclick="document.getElementById('modalKuitansiPembayaran').style.display='none'" style="padding:0.5rem 0.95rem; border-radius:0.6rem; border:1px solid #cbd5e1; background:#fff; font-weight:700; cursor:pointer;">Tutup</button>
                <button type="button" id="btnPrintKuitansi" style="padding:0.5rem 1.05rem; border-radius:0.6rem; border:none; background:#1d4ed8; color:#fff; font-weight:700; cursor:pointer;">🖨️ Cetak / PDF</button>
            </div>
        </div>
    </div>
</div>

<script src="/js/titipkirim-pay.js?v=1796834085"></script>
<!-- TK_DIRECT_PAY_END -->
@endsection
