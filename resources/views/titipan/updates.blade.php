@extends('layouts.app')
@section('title', 'Update Pengiriman')
@section('content')
<div class="space-y-6">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#2563EB] p-6 sm:p-8 text-white shadow-lg">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-bold mb-2">&#128666; Kendali Status Kurir / Traveler</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Update Pengiriman</h1>
                <p class="text-blue-100 text-xs sm:text-sm mt-1">Perbarui progres pengiriman barang secara real-time agar pengirim dan penerima dapat memantau posisi paket.</p>
            </div>
            <div class="bg-white/15 px-4 py-3 rounded-2xl border border-white/20">
                <p class="text-[11px] text-blue-100 font-semibold">Total Paket</p>
                <p class="text-xl font-extrabold">{{ $titipans->total() ?? $titipans->count() }} Paket</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-xs border border-slate-200/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm sm:text-base font-extrabold text-slate-800">&#128205; Daftar Paket Aktif &amp; Riwayat Pengiriman</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">Resi &amp; Barang</th>
                        <th class="py-3.5 px-4">Rute &amp; Penerima</th>
                        <th class="py-3.5 px-4">Status Saat Ini</th>
                        <th class="py-3.5 px-5 text-right">Ubah Status &amp; Komunikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse($titipans as $titipan)
                        @php
                            $kodeResi = '#TK-' . str_pad($titipan->id, 5, '0', STR_PAD_LEFT);
                            $statusRaw = strtolower($titipan->status ?? 'menunggu');
                            $badgeClass = match($statusRaw) {
                                'selesai', 'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'dalam_perjalanan', 'dikirim', 'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'ditolak', 'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-extrabold mb-1">{{ $kodeResi }}</span>
                                <div class="font-extrabold text-slate-900">{{ $titipan->nama_barang }} ({{ $titipan->berat }} kg)</div>
                                <div class="text-[11px] text-slate-500">Pengirim: {{ $titipan->user->name ?? 'Pengirim' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $titipan->perjalanan->kota_asal ?? 'Asal' }} &rarr; {{ $titipan->perjalanan->kota_tujuan ?? 'Tujuan' }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Penerima: <strong>{{ $titipan->nama_penerima ?? '-' }}</strong></div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-extrabold capitalize {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ str_replace('_', ' ', $statusRaw) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <form action="{{ route('titipan.status', $titipan->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf @method('PATCH')
                                        <select name="status" class="px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700">
                                            <option value="diproses" {{ $statusRaw === 'diproses' ? 'selected' : '' }}>Diproses / Dijemput</option>
                                            <option value="dalam_perjalanan" {{ $statusRaw === 'dalam_perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                                            <option value="selesai" {{ $statusRaw === 'selesai' ? 'selected' : '' }}>Selesai / Diterima</option>
                                        </select>
                                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">Simpan</button>
                                    </form>
                                    <button type="button" onclick="if(typeof openTitipChat === 'function'){ openTitipChat({{ $titipan->id }}); }" class="px-3 py-1.5 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-bold cursor-pointer">&#128172; Chat</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-12 px-6 text-center text-xs text-slate-400">Belum ada paket pengiriman yang perlu diperbarui.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($titipans, 'links') && $titipans->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">{{ $titipans->links() }}</div>
        @endif
    </div>
</div>
@endsection
