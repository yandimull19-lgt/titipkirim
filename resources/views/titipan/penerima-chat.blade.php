<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Penerima &amp; Live Chat - TitipKirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen font-sans text-slate-800">
    <div class="bg-gradient-to-r from-[#0F388A] to-[#1D56C9] text-white py-4 px-5 shadow-md">
        <div class="max-w-4xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-base font-extrabold tracking-tight">TITIPKIRIM • Portal Penerima Barang</h1>
                <p class="text-xs text-blue-100">Lacak paket &amp; chat langsung dengan Admin, Kurir (Traveler), dan Pengirim</p>
            </div>
            <a href="{{ url('/login') }}" class="px-3.5 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold transition">
                Login Akun
            </a>
        </div>
    </div>

    <div class="max-w-4xl mx-auto p-4 sm:p-6 space-y-4">
        <!-- Form Cari No Resi -->
        <form method="GET" action="{{ url('/portal-penerima') }}" class="bg-white p-4 rounded-2xl shadow-xs border border-slate-200 flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="resi" value="{{ $kodeInput ?: ($titipan ? '#TK-' . str_pad($titipan->id, 5, '0', STR_PAD_LEFT) : '') }}"
                   placeholder="Masukkan Nomor Resi (contoh: #TK-00006)"
                   class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:outline-none focus:border-blue-600">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-sm font-extrabold cursor-pointer">
                Cek Resi &amp; Buka Chat
            </button>
        </form>

        @if($titipan)
            @php
                $kodeResi = '#TK-' . str_pad($titipan->id, 5, '0', STR_PAD_LEFT);
                $kotaAsal = $perjalanan->kota_asal ?? 'Kota Asal';
                $kotaTujuan = $perjalanan->kota_tujuan ?? 'Kota Tujuan';
                $namaKurir = $traveler->name ?? 'Traveler';
            @endphp

            <!-- Kartu Info Paket -->
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-800 text-xs font-extrabold">{{ $kodeResi }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase">{{ str_replace('_', ' ', $titipan->status ?? 'menunggu') }}</span>
                    </div>
                    <h2 class="text-lg font-extrabold text-slate-900 mt-1.5">{{ $titipan->nama_barang }} ({{ $titipan->berat ?? 1 }} kg)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Rute: <strong>{{ $kotaAsal }} &rarr; {{ $kotaTujuan }}</strong> &bull;
                        Kurir: <strong>{{ $namaKurir }}</strong> &bull;
                        Penerima: <strong>{{ $titipan->nama_penerima ?? 'Penerima' }}</strong>
                    </p>
                </div>
            </div>

            <!-- Kotak Chat Langsung Penerima ke Admin, Kurir & Pengirim -->
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden flex flex-col h-[480px]">
                <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-extrabold text-slate-800">Chat Langsung Penerima ({{ $titipan->nama_penerima ?? 'Penerima' }})</p>
                        <p class="text-[11px] text-slate-500">Terhubung langsung ke Admin, Kurir ({{ $namaKurir }}), dan Pengirim</p>
                    </div>
                    <div class="flex items-center gap-1.5 text-[11px]">
                        <span class="text-slate-500 font-semibold">Tujuan Pesan:</span>
                        <select id="penerimaTargetSelect" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white font-bold text-blue-800">
                            <option value="">Semua (Admin, Kurir &amp; Pengirim)</option>
                            <option value="Admin">Admin TitipKirim</option>
                            <option value="Kurir {{ $namaKurir }}">Kurir / Traveler ({{ $namaKurir }})</option>
                            <option value="Pengirim">Pengirim Paket</option>
                        </select>
                    </div>
                </div>

                <div id="penerimaChatBox" class="flex-1 p-4 overflow-y-auto space-y-2.5 bg-[#F4F7FB]">
                    <div class="text-xs text-slate-400 text-center py-8">Memuat riwayat percakapan...</div>
                </div>

                <form onsubmit="kirimChatPenerima(event)" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                    <input type="text" id="penerimaMsgInput" placeholder="Tulis pesan untuk Admin, Kurir, atau Pengirim..." required
                           class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-blue-600">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-extrabold cursor-pointer">
                        Kirim
                    </button>
                </form>
            </div>

            <script>
                const titipanId = {{ $titipan->id }};
                const namaPenerima = @json($titipan->nama_penerima ?? 'Penerima');

                async function loadPenerimaMsgs(scroll = true) {
                    const res = await fetch(`/chat/${titipanId}/messages`, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    const box = document.getElementById('penerimaChatBox');

                    if (!data.messages || data.messages.length === 0) {
                        box.innerHTML = '<div class="text-xs text-slate-400 text-center py-10">Belum ada pesan. Kirim pesan pertama ke Admin, Kurir, atau Pengirim!</div>';
                        return;
                    }

                    box.innerHTML = data.messages.map(m => `
                        <div class="flex flex-col ${m.is_me ? 'items-end' : 'items-start'}">
                            <span class="text-[10px] text-slate-400 mb-0.5 px-1">${m.is_me ? namaPenerima + ' (Penerima)' : m.nama + ' (' + m.peran + ')'} &bull; ${m.waktu}</span>
                            <div class="max-w-[80%] px-3.5 py-2 rounded-2xl text-xs leading-relaxed shadow-2xs ${m.is_me ? 'bg-[#0F388A] text-white rounded-br-xs' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-xs'}">
                                <span>${m.isi}</span>
                            </div>
                            ${m.is_me ? `
                                <div class="flex items-center gap-2 mt-1 px-1">
                                    <button type="button" onclick="editPenerimaMsg(${m.id}, '${m.isi.replace(/'/g, "\\'")}')" class="text-[10px] font-bold text-blue-600 hover:underline cursor-pointer">Edit</button>
                                    <span class="text-slate-300 text-[10px]">&bull;</span>
                                    <button type="button" onclick="hapusPenerimaMsg(${m.id})" class="text-[10px] font-bold text-rose-500 hover:underline cursor-pointer">Hapus</button>
                                </div>
                            ` : ''}
                        </div>
                    `).join('');

                    if (scroll) box.scrollTop = box.scrollHeight;
                }

                async function kirimChatPenerima(e) {
                    e.preventDefault();
                    const input = document.getElementById('penerimaMsgInput');
                    const target = document.getElementById('penerimaTargetSelect').value;
                    const isi = input.value.trim();
                    if (!isi) return;

                    input.value = '';
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    await fetch(`/chat/${titipanId}/send`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            isi_pesan: isi,
                            nama_penerima: namaPenerima,
                            target: target
                        })
                    });

                    loadPenerimaMsgs(true);
                }

                async function editPenerimaMsg(id, lama) {
                    const baru = prompt('Edit pesan:', lama);
                    if (!baru || baru.trim() === '' || baru.trim() === lama) return;
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    await fetch(`/chat/message/${id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                        body: JSON.stringify({ isi_pesan: baru.trim() })
                    });
                    loadPenerimaMsgs(false);
                }

                async function hapusPenerimaMsg(id) {
                    if (!confirm('Hapus pesan ini?')) return;
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    await fetch(`/chat/message/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
                    });
                    loadPenerimaMsgs(false);
                }

                loadPenerimaMsgs(true);
                setInterval(() => loadPenerimaMsgs(false), 4000);
            </script>
        @else
            <div class="bg-white p-8 rounded-2xl text-center text-sm text-slate-500 border border-slate-200">
                Nomor resi tidak ditemukan. Silakan periksa kembali kode resi Anda.
            </div>
        @endif
    </div>
</body>
</html>