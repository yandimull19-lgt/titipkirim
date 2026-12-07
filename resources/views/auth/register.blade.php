<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TitipKirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F0F4FA] flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-blue-950/5 border border-slate-200/70 overflow-hidden">
        <!-- Header Navy -->
        <div class="bg-gradient-to-r from-[#0B2358] via-[#133A8A] to-[#1E56C5] px-7 py-6 text-white">
            <div class="flex items-center gap-2.5 mb-2">
                <span class="w-8 h-8 rounded-xl bg-amber-400 text-slate-900 font-extrabold text-sm flex items-center justify-center">
                    TK
                </span>
                <span class="font-extrabold tracking-tight text-base">TitipKirim</span>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight">Buat Akun Baru</h1>
            <p class="text-xs text-blue-100 mt-1">
                Daftar sebagai pengirim barang atau traveler antar kota.
            </p>
        </div>

        <!-- Form Register -->
        <div class="p-7">
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Pilihan Role -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Daftar Sebagai <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="pengirim"
                                   {{ old('role', 'pengirim') == 'pengirim' ? 'checked' : '' }}
                                   class="peer sr-only" required>
                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 text-center peer-checked:border-blue-600 peer-checked:bg-blue-50/70 peer-checked:text-blue-700 transition">
                                <div class="text-base mb-0.5">📦</div>
                                <div class="text-xs font-bold">Pengirim</div>
                                <div class="text-[10px] text-slate-400">Titip kirim barang</div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="traveler"
                                   {{ old('role') == 'traveler' ? 'checked' : '' }}
                                   class="peer sr-only" required>
                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 text-center peer-checked:border-blue-600 peer-checked:bg-blue-50/70 peer-checked:text-blue-700 transition">
                                <div class="text-base mb-0.5">🚗</div>
                                <div class="text-xs font-bold">Traveler</div>
                                <div class="text-[10px] text-slate-400">Buka jasa titip</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Masukkan nama lengkap"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Nomor HP -->
                <div>
                    <label for="no_hp" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           placeholder="Ketik ulang kata sandi"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Tombol Daftar -->
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition mt-2">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-xs text-slate-500 mt-5">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>

</body>
</html>