<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - TitipKirim</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-navy {
            background: linear-gradient(180deg, #093582 0%, #062763 55%, #041C49 100%);
        }
    </style>
</head>
<body class="bg-[#F2F6FC] text-slate-800 antialiased overflow-x-hidden">

@php
    $user = auth()->user();
    $roleName = strtolower($user->role ?? $user->peran ?? 'admin');
    $roleBadge = match ($roleName) {
        'pengirim', 'sender' => 'ROLE: PENGIRIM',
        'traveler', 'courier' => 'ROLE: TRAVELER',
        default => 'ROLE: ADMIN',
    };
    $roleSubtitle = match ($roleName) {
        'pengirim', 'sender' => 'Pengirim',
        'traveler', 'courier' => 'Traveler',
        default => 'Admin',
    };
    $displayName = $user->name ?? match ($roleName) {
        'pengirim', 'sender' => 'Pengirim TitipKirim',
        'traveler', 'courier' => 'Traveler TitipKirim',
        default => 'Admin TitipKirim',
    };
@endphp

<div class="min-h-screen flex">

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-60 sidebar-navy text-white flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0 shadow-xl">
        <div>
            <div class="px-5 pt-6 pb-5 flex flex-col items-center text-center border-b border-white/10">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-slate-950 flex items-center justify-center shadow-md mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.27 6.96L12 12.01l8.73-5.05M12 22.08V12"/>
                    </svg>
                </div>
                <div class="text-base font-extrabold tracking-wide uppercase text-white">
                    TITIPKIRIM
                </div>
                <div class="text-[11px] text-sky-200/80 leading-snug mt-1 px-2">
                    Sistem Informasi Penitipan &amp; Logistik Perjalanan
                </div>
                <span class="mt-2.5 inline-block px-3 py-0.5 rounded-full bg-white/15 border border-white/15 text-[10px] font-bold tracking-wider uppercase text-sky-100">
                    {{ $roleBadge }}
                </span>
            </div>

            <nav class="px-3 py-4 space-y-1 text-xs sm:text-sm overflow-y-auto max-h-[calc(100vh-240px)]">
                <a href="{{ url('/dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->is('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-sky-100/85 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <div class="pt-3 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-sky-300/75">
                    MANAJEMEN {{ strtoupper($roleSubtitle) }}
                </div>

                @if ($roleName === 'admin' || $roleName === 'administrator')
                    <a href="{{ url('/admin/pengguna') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('admin/pengguna*') || request()->is('users*') ? 'bg-blue-600 text-white font-bold' : 'text-sky-100/85 hover:bg-white/10' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2m14-10a4 4 0 11-8 0 4 4 0 018 0zm6 10v-2a4 4 0 00-3-3.87"/>
                        </svg>
                        <span>Kelola Pengguna</span>
                    </a>
                @endif

                <a href="{{ url('/perjalanan') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('perjalanan*') ? 'bg-blue-600 text-white font-bold' : 'text-sky-100/85 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"/>
                        <circle cx="12" cy="9" r="2.5"/>
                    </svg>
                    <span>Data Perjalanan</span>
                </a>

                <a href="{{ auth()->user()->role === 'admin' ? url('/admin/titipan') : url('/riwayat-titipan') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ (request()->is('titipan*') || request()->is('admin/titipan*') || request()->is('riwayat-titipan*')) ? 'bg-blue-600 text-white font-bold' : 'text-sky-100/85 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Data Titipan</span>
                </a>

                <a href="{{ auth()->user()->role === 'admin' ? url('/admin/transaksi') : url('/pembayaran') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ (request()->is('transaksi*') || request()->is('admin/transaksi*')) || request()->is('pembayaran*') ? 'bg-blue-600 text-white font-bold' : 'text-sky-100/85 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 10h20"/>
                    </svg>
                    <span>Transaksi &amp; Bayar</span>
                </a>
                <a href="{{ url('/pelacakan-barang') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('pelacakan-barang*') || request()->is('update-pengiriman*') ? 'bg-blue-600 text-white font-bold' : 'text-sky-100/85 hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15v-4m4 4V8m4 7v-6"/>
                    </svg>
                    <span>Lacak &amp; Update Status</span>
                </a>
            </nav>
        </div>
    </aside>

    <div class="flex-1 lg:pl-60 min-w-0 flex flex-col min-h-screen">

        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 flex-1 max-w-xl">
                <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                        class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <form method="GET" action="{{ url('/perjalanan') }}" class="flex-1 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute inset-y-0 left-3.5 my-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="text" name="tujuan" value="{{ request('tujuan') }}"
                           placeholder="Cari rute kota atau traveler lalu tekan Enter..."
                           class="w-full pl-9 pr-4 py-2 rounded-full bg-slate-100/90 border border-slate-200/70 focus:bg-white focus:border-blue-500 outline-none text-xs sm:text-sm text-slate-700 transition">
                </form>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <button type="button" onclick="openShopeeChat()" class="relative p-2 rounded-full text-slate-500 hover:bg-slate-100 transition cursor-pointer" title="Pesan Chat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m8-2c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.84L3 20l1.14-3.04A7.53 7.53 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span id="shopeeChatBadge" class="hidden absolute -top-0.5 -right-0.5 px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[9px] font-bold">0</span>
                </button>

                <div class="relative p-2 rounded-full text-slate-500 hover:bg-slate-100 transition" title="Notifikasi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>
                    </svg>
                </div>

                @auth
                <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-[#196AE8] text-white font-extrabold text-xs flex items-center justify-center uppercase">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <div class="text-xs font-extrabold text-slate-800">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-slate-400 capitalize">{{ auth()->user()->role }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ml-1">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700 cursor-pointer">Keluar</button>
                    </form>
                </div>
                @endauth
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-7 pb-24">
            @yield('content')
        </main>

    </div>
</div>
<!-- Floating Button + Modal Chat Langsung Ala Shopee -->
<button type="button" onclick="openShopeeChat()"
        class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-gradient-to-r from-[#0F388A] to-[#1D56C9] hover:brightness-110 text-white text-xs font-extrabold shadow-xl shadow-blue-900/25 transition cursor-pointer">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <span>Chat TitipKirim</span>
    <span id="shopeeChatFloatBadge" class="hidden px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px]">0</span>
</button>

<div id="shopeeChatModal" class="hidden fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-[1px] flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white w-full sm:max-w-3xl h-[85vh] sm:h-[540px] rounded-t-3xl sm:rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <!-- Header Modal Chat -->
        <div class="bg-gradient-to-r from-[#0F388A] to-[#1D56C9] px-5 py-3.5 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-white/15 flex items-center justify-center font-extrabold">&#128172;</div>
                <div>
                    <h3 class="text-sm font-extrabold leading-tight">Chat Langsung TitipKirim</h3>
                    <p class="text-[11px] text-blue-100">Komunikasi langsung Pengirim, Traveler &amp; Penerima per No. Resi</p>
                </div>
            </div>
        <div id="chatChannelBar" style="display:flex; gap:0.4rem; padding:0.5rem 0.85rem; background:#f8fafc; border-radius:0.85rem; flex-wrap:nowrap; align-items:center; white-space:nowrap;">
            @php $uRole = auth()->user()->role ?? 'pengirim'; @endphp
            <span style="font-size:0.72rem; font-weight:700; color:#64748b; margin-right:0.25rem;">Saluran Chat:</span>
            @if($uRole === 'admin')
                <button type="button" onclick="setChatChannel('admin_pengirim', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#1d4ed8; color:#fff; border:none; cursor:pointer;">📦 Admin ↔ Pengirim</button>
                <button type="button" onclick="setChatChannel('admin_penerima', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#e2e8f0; color:#334155; border:none; cursor:pointer;">🏠 Admin ↔ Penerima</button>
            @elseif($uRole === 'traveler')
                <button type="button" onclick="setChatChannel('pengirim_traveler', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#1d4ed8; color:#fff; border:none; cursor:pointer;">📦 Kurir ↔ Pengirim</button>
                <button type="button" onclick="setChatChannel('traveler_penerima', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#e2e8f0; color:#334155; border:none; cursor:pointer;">🏠 Kurir ↔ Penerima</button>
            @else
                <button type="button" onclick="setChatChannel('pengirim_traveler', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#1d4ed8; color:#fff; border:none; cursor:pointer;">🚗 Pengirim ↔ Kurir</button>
                <button type="button" onclick="setChatChannel('admin_pengirim', this)" class="chat-ch-btn" style="padding:0.35rem 0.85rem; border-radius:9999px; font-size:0.75rem; font-weight:700; background:#e2e8f0; color:#334155; border:none; cursor:pointer;">🛡️ Pengirim ↔ Admin</button>
            @endif
            <input type="hidden" id="activeChatChannel" name="channel" value="{{ $uRole === 'admin' ? 'admin_pengirim' : 'pengirim_traveler' }}">
        </div>
        <script>
            window.setChatChannel = function(ch, btn) {
                const inp = document.getElementById('activeChatChannel');
                if (inp) inp.value = ch;
                document.querySelectorAll('.chat-ch-btn').forEach(b => {
                    b.style.background = '#e2e8f0';
                    b.style.color = '#334155';
                });
                if (btn) {
                    btn.style.background = '#1d4ed8';
                    btn.style.color = '#fff';
                }
                const placeholderMap = {
                    'admin_pengirim': 'Tulis pesan Admin untuk Pengirim...',
                    'admin_penerima': 'Tulis pesan Admin untuk Penerima...',
                    'pengirim_traveler': 'Tulis pesan koordinasi Pengirim ↔ Kurir...',
                    'traveler_penerima': 'Tulis pesan koordinasi Kurir ↔ Penerima...'
                };
                const msgInput = document.querySelector('input[placeholder*="Tulis pesan"]');
                if (msgInput && placeholderMap[ch]) msgInput.placeholder = placeholderMap[ch];
                const targetBadge = document.getElementById('activeChannelTargetLabel');
                const targetNames = {
                    'admin_pengirim': '🔒 Ruang Privat: Admin ↔ Pengirim',
                    'admin_penerima': '🔒 Ruang Privat: Admin ↔ Penerima',
                    'pengirim_traveler': '🔒 Ruang Privat: Pengirim ↔ Kurir / Traveler',
                    'traveler_penerima': '🔒 Ruang Privat: Kurir / Traveler ↔ Penerima'
                };
                if (targetBadge && targetNames[ch]) targetBadge.textContent = targetNames[ch];
                if (typeof loadChatMessages === 'function') loadChatMessages();
                else if (typeof fetchMessages === 'function') fetchMessages();
            };
        </script>
            <button type="button" onclick="closeShopeeChat()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center cursor-pointer">&#10005;</button>
        </div>

        <!-- Body Chat: Kiri Daftar Paket, Kanan Ruang Obrolan -->
        <div class="flex-1 flex overflow-hidden">
            <!-- Daftar Room per Resi -->
            <div class="w-1/3 border-r border-slate-200 bg-slate-50/70 overflow-y-auto" id="chatRoomList">
                <div class="p-4 text-xs text-slate-400 text-center">Memuat daftar obrolan...</div>
            </div>

            <!-- Area Pesan -->
            <div class="w-2/3 flex flex-col bg-[#F4F7FB]">
                <div id="chatActiveHeader" class="px-4 py-2.5 bg-white border-b border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p id="chatActiveTitle" class="text-xs font-extrabold text-slate-800">Pilih paket titipan di sebelah kiri</p>
                        <p id="chatActiveSub" class="text-[11px] text-slate-500">Klik salah satu resi untuk mulai berkirim pesan</p>
                    </div>
                </div>

                <div id="chatMessagesBox" class="flex-1 p-4 overflow-y-auto space-y-2.5">
                    <div class="h-full flex items-center justify-center text-xs text-slate-400 text-center px-6">
                        Pilih nomor resi di panel kiri untuk melihat &amp; membalas chat secara langsung di dalam aplikasi.
                    </div>
                </div>

                <!-- Quick Replies ala Shopee -->
                <div id="chatQuickReplies" class="hidden px-3 py-1.5 bg-white border-t border-slate-100 flex gap-1.5 overflow-x-auto">
                    <button type="button" onclick="kirimCepat('Halo, posisi paket saat ini sudah sampai mana ya?')" class="shrink-0 px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold cursor-pointer">Posisi paket dimana?</button>
                    <button type="button" onclick="kirimCepat('Barang sudah siap dijemput di titik awal.')" class="shrink-0 px-2.5 py-1 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold cursor-pointer">Barang siap dijemput</button>
                    <button type="button" onclick="kirimCepat('Terima kasih, paket sudah diterima dengan aman!')" class="shrink-0 px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-bold cursor-pointer">Paket sudah diterima</button>
                </div>

                <!-- Input Kirim Pesan -->
                <form id="chatSendForm" onsubmit="submitShopeeChat(event)" class="hidden p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                    <input type="text" id="chatInputText" placeholder="Tulis pesan untuk Traveler / Penerima..." autocomplete="off"
                           class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-blue-500">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0F388A] hover:bg-[#1D56C9] text-white text-xs font-extrabold transition cursor-pointer">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let activeChatTitipanId = null;
let chatPollTimer = null;

function openShopeeChat(titipanId = null) {
    document.getElementById('shopeeChatModal').classList.remove('hidden');
    loadChatRooms(titipanId);
    if (chatPollTimer) clearInterval(chatPollTimer);
    chatPollTimer = setInterval(() => {
        if (activeChatTitipanId) loadChatMessages(activeChatTitipanId, false);
    }, 4000);
}

function closeShopeeChat() {
    document.getElementById('shopeeChatModal').classList.add('hidden');
    if (chatPollTimer) clearInterval(chatPollTimer);
}

function updateChatBadges(count) {
    ['shopeeChatBadge', 'shopeeChatFloatBadge'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        if (count > 0) {
            el.textContent = count;
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    });
}

async function loadChatRooms(autoSelectId = null) {
    try {
        const res = await fetch('/chat/rooms' + (autoSelectId ? '?titipan_id=' + autoSelectId : ''), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        updateChatBadges(data.unread || 0);

        const listEl = document.getElementById('chatRoomList');
        if (!data.rooms || data.rooms.length === 0) {
            listEl.innerHTML = '<div class="p-4 text-xs text-slate-400 text-center">Belum ada transaksi titipan untuk dichat.</div>';
            return;
        }

        listEl.innerHTML = data.rooms.map(r => `
            <button type="button" onclick="selectChatRoom(${r.titipan_id}, '${r.resi} • ${r.nama_barang.replace(/'/g, "\\'")}', 'Rute: ${r.rute} | Kurir: ${r.traveler.replace(/'/g, "\\'")} | Penerima: ${r.penerima.replace(/'/g, "\\'")}')"
                    class="w-full text-left p-3 border-b border-slate-200/70 hover:bg-white transition cursor-pointer ${activeChatTitipanId == r.titipan_id ? 'bg-white border-l-4 border-l-blue-700' : ''}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[11px] font-extrabold text-blue-800">${r.resi}</span>
                    ${r.unread > 0 ? `<span class="px-1.5 py-0.2 rounded-full bg-rose-500 text-white text-[9px] font-bold">${r.unread}</span>` : `<span class="text-[10px] text-slate-400">${r.last_time}</span>`}
                </div>
                <p class="text-xs font-bold text-slate-800 truncate mt-0.5">${r.nama_barang}</p>
                <p class="text-[10px] text-slate-500 truncate">${r.rute}</p>
                <p class="text-[11px] text-slate-400 truncate mt-1">${r.last_message}</p>
            </button>
        `).join('');

        const targetId = autoSelectId || activeChatTitipanId || data.rooms[0].titipan_id;
        const targetRoom = data.rooms.find(x => x.titipan_id == targetId) || data.rooms[0];
        if (targetRoom) {
            selectChatRoom(targetRoom.titipan_id, `${targetRoom.resi} • ${targetRoom.nama_barang}`, `Rute: ${targetRoom.rute} | Kurir: ${targetRoom.traveler} | Penerima: ${targetRoom.penerima}`);
        }
    } catch (e) {}
}

function selectChatRoom(id, title, sub) {
    activeChatTitipanId = id;
    document.getElementById('chatActiveTitle').textContent = title;
    document.getElementById('chatActiveSub').textContent = sub;
    document.getElementById('chatSendForm').classList.remove('hidden');
    document.getElementById('chatQuickReplies').classList.remove('hidden');
    loadChatMessages(id, true);
}

async function loadChatMessages(id, scrollBottom = true) {
    const res = await fetch(`/chat/${id}/messages`, { credentials: "same-origin", headers: { "Accept": "application/json" } });
    const data = await res.json();
    const box = document.getElementById('chatMessagesBox');

    if (!data.messages || data.messages.length === 0) {
        box.innerHTML = '<div class="h-full flex items-center justify-center text-xs text-slate-400 text-center">Belum ada pesan. Kirim pesan pertama untuk koordinasi pengiriman!</div>';
        return;
    }

    box.innerHTML = data.messages.map(m => `
        <div class="flex flex-col ${m.is_me ? 'items-end' : 'items-start'} group">
            <span class="text-[10px] text-slate-400 mb-0.5 px-1">${m.is_me ? 'Anda' : m.nama} (${m.peran}) • ${m.waktu}</span>
            <div class="max-w-[80%] px-3.5 py-2 rounded-2xl text-xs leading-relaxed shadow-2xs ${m.is_me ? 'bg-[#0F388A] text-white rounded-br-xs' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-xs'}">
                <span id="msgText_${m.id}">${m.isi}</span>
            </div>
            ${m.is_me ? `
                <div class="flex items-center gap-2 mt-1 px-1">
                    <button type="button" onclick="editShopeeChat(${m.id})"
                            class="text-[10px] font-bold text-blue-600 hover:text-blue-800 hover:underline cursor-pointer">
                        Edit
                    </button>
                    <span class="text-slate-300 text-[10px]">•</span>
                    <button type="button" onclick="hapusShopeeChat(${m.id})"
                            class="text-[10px] font-bold text-rose-500 hover:text-rose-700 hover:underline cursor-pointer">
                        Hapus
                    </button>
                </div>
            ` : ''}
        </div>
    `).join('');

    if (scrollBottom) {
        box.scrollTop = box.scrollHeight;
    }
}

async function editShopeeChat(pesanId) {
    const spanEl = document.getElementById('msgText_' + pesanId);
    const teksLama = spanEl ? spanEl.textContent.trim() : '';
    const teksBaru = prompt('Edit pesan chat:', teksLama);
    if (teksBaru === null || teksBaru.trim() === '' || teksBaru.trim() === teksLama) return;

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    await fetch(`/chat/message/${pesanId}`, {
        method: 'PUT',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ isi_pesan: teksBaru.trim() })
    });

    await loadChatMessages(activeChatTitipanId, false);
    loadChatRooms(activeChatTitipanId);
}

async function hapusShopeeChat(pesanId) {
    if (!confirm('Hapus pesan ini dari obrolan?')) return;

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    await fetch(`/chat/message/${pesanId}`, {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        }
    });

    await loadChatMessages(activeChatTitipanId, false);
    loadChatRooms(activeChatTitipanId);
}

function kirimCepat(teks) {
    document.getElementById('chatInputText').value = teks;
    document.getElementById('chatSendForm').dispatchEvent(new Event('submit'));
}

async function submitShopeeChat(e) {
    e.preventDefault();
    const input = document.getElementById('chatInputText');
    const isi = input.value.trim();
    if (!isi || !activeChatTitipanId) return;

    input.value = '';
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    await fetch(`/chat/${activeChatTitipanId}/send`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ isi_pesan: isi })
    });

    await loadChatMessages(activeChatTitipanId, true);
    loadChatRooms(activeChatTitipanId);
}

document.addEventListener('DOMContentLoaded', () => {
    fetch('/chat/rooms' + (autoSelectId ? '?titipan_id=' + autoSelectId : ''), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } }).then(r => r.json()).then(d => updateChatBadges(d.unread || 0)).catch(() => {});
});
</script>

<script>
window.updateChatPartnerSubtitle = function() {
    const ch = document.getElementById('activeChatChannel')?.value || 'pengirim_traveler';
    const subEl = Array.from(document.querySelectorAll('div, p, span')).find(el =>
        el.children.length === 0 &&
        el.textContent.includes('Rute:') &&
        (el.textContent.includes('Kurir:') || el.textContent.includes('Lawan Chat:'))
    );
    if (!subEl) return;
    if (!subEl.dataset.origText) subEl.dataset.origText = subEl.textContent.trim();
    const orig = subEl.dataset.origText;
    const ruteStr = (orig.match(/Rute:\s*[^|]+/) || [''])[0].trim();
    const kurirStr = (orig.match(/Kurir:\s*[^|]+/) || ['Kurir: Mull Yandi'])[0].trim();
    const penerimaStr = (orig.match(/Penerima:\s*[^|]+/) || ['Penerima'])[0].trim();

    if (ch === 'admin_pengirim') {
        subEl.textContent = `${ruteStr} | Lawan Chat: Pengirim Paket`;
    } else if (ch === 'admin_penerima') {
        subEl.textContent = `${ruteStr} | Lawan Chat: ${penerimaStr}`;
    } else if (ch === 'pengirim_traveler') {
        const myRole = '{{ auth()->user()->role ?? "pengirim" }}';
        subEl.textContent = myRole === 'traveler' ? `${ruteStr} | Lawan Chat: Pengirim Paket` : `${ruteStr} | Lawan Chat: ${kurirStr}`;
    } else if (ch === 'traveler_penerima') {
        subEl.textContent = `${ruteStr} | Lawan Chat: ${penerimaStr}`;
    }
};

// Pastikan saat tombol saluran chat diklik, pesan langsung dimuat ulang untuk channel baru
window.setChatChannel = function(ch, btn) {
    const inp = document.getElementById('activeChatChannel');
    if (inp) inp.value = ch;
    document.querySelectorAll('.chat-ch-btn').forEach(b => {
        b.style.background = '#e2e8f0';
        b.style.color = '#334155';
    });
    if (btn) {
        btn.style.background = '#1d4ed8';
        btn.style.color = '#fff';
    }
    const placeholderMap = {
        'admin_pengirim': 'Tulis pesan Admin untuk Pengirim...',
        'admin_penerima': 'Tulis pesan Admin untuk Penerima...',
        'pengirim_traveler': 'Tulis pesan untuk Kurir / Traveler...',
        'traveler_penerima': 'Tulis pesan untuk Penerima...'
    };
    const msgInput = document.querySelector('input[placeholder*="Tulis pesan"]');
    if (msgInput && placeholderMap[ch]) msgInput.placeholder = placeholderMap[ch];

    window.updateChatPartnerSubtitle();
    if (typeof window.activeChatTitipanId !== 'undefined' && window.activeChatTitipanId && typeof loadChatMessages === 'function') {
        loadChatMessages(window.activeChatTitipanId);
    }
};

// Sisipkan channel aktif pada setiap fetch ke /chat/
(function() {
    const origFetch = window.fetch;
    window.fetch = function(url, opts = {}) {
        const ch = document.getElementById('activeChatChannel')?.value || 'pengirim_traveler';
        if (typeof url === 'string' && url.includes('/chat')) {
            if (!opts.method || opts.method.toUpperCase() === 'GET') {
                const sep = url.includes('?') ? '&' : '?';
                if (!url.includes('channel=')) url = url + sep + 'channel=' + encodeURIComponent(ch);
            } else if (opts.method.toUpperCase() === 'POST' && typeof opts.body === 'string') {
                try {
                    const bodyObj = JSON.parse(opts.body);
                    bodyObj.channel = ch;
                    opts.body = JSON.stringify(bodyObj);
                } catch (e) {}
            }
        }
        const p = origFetch.call(this, url, opts);
        p.then(() => setTimeout(window.updateChatPartnerSubtitle, 60)).catch(() => {});
        return p;
    };
})();
</script>
<script>
window.__lastKnownChatCount = window.__lastKnownChatCount ?? null;

window.showIncomingChatToast = function(senderName, text, channelLabel) {
    let toast = document.getElementById('titipkirimChatToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'titipkirimChatToast';
        toast.style.cssText = 'position:fixed; top:1.1rem; right:1.1rem; z-index:99999; background:#1e293b; color:#fff; padding:0.75rem 1rem; border-radius:0.85rem; box-shadow:0 10px 25px rgba(15,23,42,0.25); font-size:0.8rem; max-width:310px; display:none; cursor:pointer; border-left:4px solid #3b82f6;';
        toast.onclick = function() {
            toast.style.display = 'none';
            const chatBtn = Array.from(document.querySelectorAll('button')).find(b => b.textContent.includes('Chat TitipKirim'));
            if (chatBtn) chatBtn.click();
        };
        document.body.appendChild(toast);
    }
    toast.innerHTML = `<div style="font-weight:800; color:#93c5fd; font-size:0.72rem; margin-bottom:0.15rem;">💬 Pesan Masuk (${channelLabel})</div>
        <div style="font-weight:700;">${senderName}</div>
        <div style="color:#e2e8f0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${text}</div>`;
    toast.style.display = 'block';
    clearTimeout(window.__chatToastTimer);
    window.__chatToastTimer = setTimeout(() => { toast.style.display = 'none'; }, 4500);
};

window.updateChannelNotifBadges = function(unreadMap) {
    const channelNames = {
        'admin_pengirim': 'Admin ↔ Pengirim',
        'admin_penerima': 'Admin ↔ Penerima',
        'pengirim_traveler': 'Pengirim ↔ Kurir',
        'traveler_penerima': 'Kurir ↔ Penerima'
    };
    document.querySelectorAll('.chat-ch-btn').forEach(btn => {
        const onclickStr = btn.getAttribute('onclick') || '';
        const match = onclickStr.match(/setChatChannel\('([^']+)'/);
        if (!match) return;
        const ch = match[1];
        const count = (unreadMap && unreadMap[ch]) ? parseInt(unreadMap[ch], 10) : 0;

        let badge = btn.querySelector('.ch-unread-badge');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'ch-unread-badge';
                badge.style.cssText = 'display:inline-flex; align-items:center; justify-content:center; margin-left:0.4rem; min-width:1.15rem; height:1.15rem; padding:0 0.3rem; border-radius:9999px; background:#ef4444; color:#fff; font-size:0.65rem; font-weight:800;';
                btn.appendChild(badge);
            }
            badge.textContent = count;
        } else if (badge) {
            badge.remove();
        }
    });
};

// Pantau respons endpoint chat untuk memperbarui badge saluran & memunculkan toast saat ada pesan baru
(function() {
    const origFetch = window.fetch;
    window.fetch = async function(url, opts = {}) {
        const res = await origFetch.apply(this, arguments);
        if (typeof url === 'string' && url.includes('/chat')) {
            res.clone().json().then(data => {
                if (data && data.unread_by_channel) {
                    window.updateChannelNotifBadges(data.unread_by_channel);
                }
                const msgs = Array.isArray(data) ? data : (data.messages || null);
                if (Array.isArray(msgs)) {
                    const incoming = msgs.filter(m => !m.is_me);
                    if (window.__lastKnownChatCount !== null && incoming.length > window.__lastKnownChatCount) {
                        const newest = incoming[incoming.length - 1];
                        const chMap = {
                            'admin_pengirim': 'Admin ↔ Pengirim',
                            'admin_penerima': 'Admin ↔ Penerima',
                            'pengirim_traveler': 'Pengirim ↔ Kurir',
                            'traveler_penerima': 'Kurir ↔ Penerima'
                        };
                        window.showIncomingChatToast(
                            newest.nama || newest.sender_name || 'Pesan Baru',
                            newest.isi_pesan || newest.pesan || newest.message || '',
                            chMap[newest.channel] || 'TitipKirim'
                        );
                    }
                    window.__lastKnownChatCount = incoming.length;
                }
            }).catch(() => {});
        }
        return res;
    };
})();
</script>


</body>
</html>