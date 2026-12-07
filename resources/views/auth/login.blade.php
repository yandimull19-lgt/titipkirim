<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TitipKirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F3F6FB] text-slate-800 flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-md">
        <!-- Tombol Kembali ke Beranda -->
        <div class="mb-4 text-center">
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#0F388A] transition">
                <span>←</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- Kartu Login -->
        <div class="bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/80 shadow-xl shadow-blue-950/5">
            <!-- Logo & Judul -->
            <div class="text-center mb-7">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-2.5 mb-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-400 text-slate-900 font-extrabold text-base flex items-center justify-center shadow-sm">
                        📦
                    </div>
                    <span class="font-extrabold text-xl tracking-tight text-[#0F2C67]">
                        TITIPKIRIM
                    </span>
                </a>
                <h1 class="text-lg font-extrabold text-slate-800">Selamat Datang Kembali</h1>
                <p class="text-xs text-slate-500 mt-1">Masuk ke akun Anda untuk mengelola penitipan barang</p>
            </div>

            <!-- Status Session (misal setelah reset password) -->
            @if (session('status'))
                <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Pesan Error Validasi -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Email
                    </label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Kata Sandi -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-bold text-slate-700">
                            Kata Sandi
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-[11px] font-semibold text-blue-600 hover:text-[#0F388A] transition">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                </div>

                <!-- Ingat Saya -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/30">
                        <span class="text-xs font-medium text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <!-- Tombol Masuk -->
                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#0F388A] to-[#1D56C9] hover:opacity-95 text-white text-xs sm:text-sm font-bold shadow-md shadow-blue-900/20 transition cursor-pointer">
                        Masuk →
                    </button>
                </div>
            </form>

            <!-- Tautan Register -->
            @if (Route::has('register'))
                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                           class="font-bold text-[#0F388A] hover:text-blue-600 underline underline-offset-2 transition">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>

</body>
</html>