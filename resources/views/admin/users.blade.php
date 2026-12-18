@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="mb-4 flex justify-end"><!-- TK_EXPORT_PDF -->
<a href="{{ route('admin.users.export.pdf') }}" target="_blank" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">Export PDF</a>
</div>
@php
    $daftarPengguna = $users ?? $penggunas ?? $pengguna ?? collect();
    $totalPengguna = method_exists($daftarPengguna, 'total') ? $daftarPengguna->total() : $daftarPengguna->count();
@endphp

<!-- Header Halaman -->
<div class="rounded-3xl bg-gradient-to-r from-[#0F388A] via-[#1D56C9] to-[#4A89F3] p-6 md:p-7 text-white relative overflow-hidden shadow-lg shadow-blue-900/15 mb-6">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-blue-100 mb-2">
                <span>👥</span> Kontrol Hak Akses & Akun
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight">Manajemen Pengguna</h1>
            <p class="text-xs md:text-sm text-blue-100 mt-1">
                Kelola seluruh akun terdaftar dan atur peran akses pengguna sebagai Pengirim, Traveler, atau Admin.
            </p>
        </div>

        <div class="flex items-center gap-2.5 bg-white/15 backdrop-blur-sm px-4 py-2.5 rounded-2xl border border-white/20 self-start md:self-auto">
            <span class="text-xs text-blue-100">Total Akun:</span>
            <span class="text-base font-extrabold text-amber-300">{{ $totalPengguna }} Pengguna</span>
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

<!-- Tabel Pengguna dalam Card Putih -->
<div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-sm font-extrabold text-slate-800">Daftar Akun Terdaftar</h2>
            <p class="text-[11px] text-slate-500">Pilih peran baru pada kolom Ubah Peran lalu klik Simpan untuk memperbarui hak akses.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-4 px-6">Pengguna</th>
                    <th class="py-4 px-5">Email</th>
                    <th class="py-4 px-5">No. HP</th>
                    <th class="py-4 px-5">Peran Saat Ini</th>
                    <th class="py-4 px-6 text-right">Ubah Peran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($daftarPengguna as $user)
                    @php
                        $roleName = strtolower($user->role ?? 'pengirim');
                        $badgeStyle = match($roleName) {
                            'admin'    => 'bg-purple-100 text-purple-700 border-purple-200',
                            'traveler' => 'bg-blue-100 text-blue-700 border-blue-200',
                            default    => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        };
                        $avatarBg = match($roleName) {
                            'admin'    => 'from-purple-600 to-indigo-600',
                            'traveler' => 'from-blue-600 to-cyan-500',
                            default    => 'from-emerald-600 to-teal-500',
                        };
                    @endphp
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="py-4 px-6 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-tr {{ $avatarBg }} text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-extrabold text-slate-800">{{ $user->name }}</p>
                                    @if(auth()->id() === $user->id)
                                        <span class="text-[10px] font-semibold text-blue-600">Akun Anda</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap text-slate-600 font-medium">
                            {{ $user->email }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap text-slate-600 font-semibold">
                            {{ $user->no_hp ?? $user->phone ?? '-' }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border {{ $badgeStyle }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ ucfirst($roleName) }}
                            </span>
                        </td>

                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            <form action="{{ route('admin.users.role', $user->id) }}" method="POST" class="inline-flex items-center justify-end gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role"
                                        class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-white text-xs font-bold text-slate-700 focus:border-blue-500 focus:bg-white focus:outline-none transition cursor-pointer">
                                    <option value="pengirim" {{ $roleName === 'pengirim' ? 'selected' : '' }}>Pengirim</option>
                                    <option value="traveler" {{ $roleName === 'traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="admin" {{ $roleName === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500">
                            Belum ada data pengguna terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($daftarPengguna, 'hasPages') && $daftarPengguna->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $daftarPengguna->links() }}
        </div>
    @endif
</div>
@endsection