<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TitipKirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0e69e6;
            background-image: url('{{ asset('images/login-bg.png') }}?v=20261214063351');
            background-position: center center;
            background-repeat: no-repeat;
            background-size: 100% 100%;
        }
        @media (max-width: 767px) {
            body {
                background-size: cover;
            }
        }
    </style>
</head>
<body class="min-h-screen relative text-slate-800 flex items-center justify-center md:justify-end md:items-center px-3 py-3 md:pr-16 lg:pr-24 overflow-x-hidden">

    <div class="fixed inset-0 bg-slate-950/10 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[300px]">
        <div class="mb-1.5 text-center md:text-left">
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-900/75 hover:bg-slate-900/90 text-white text-[10.5px] font-semibold backdrop-blur-sm transition">
                <span>&larr; Kembali ke Beranda</span>
            </a>
        </div>

        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-xl border border-white/85 px-4 py-3.5">
            <div class="text-center mb-2.5">
                <div class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-slate-950 font-extrabold text-[11px] shadow-sm mb-1">
                    TK
                </div>
                <div class="text-[9.5px] font-extrabold tracking-wider text-[#0F388A] leading-tight">TITIPKIRIM</div>
                <h1 class="text-sm font-extrabold text-slate-900 leading-tight mt-0.5">Selamat Datang Kembali</h1>
                <p class="text-[10.5px] text-slate-500 leading-snug mt-0.5">Masuk ke akun Anda untuk mengelola penitipan barang</p>
            </div>

            @if ($errors->any())
                <div class="mb-2 rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-1 text-[10px] text-rose-700 leading-snug">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-2">
                @csrf

                <div>
                    <label for="email" class="block text-[10.5px] font-bold text-slate-700 mb-0.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'mullyandi123@gmail.com') }}" required autofocus
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-300 focus:border-[#0F388A] focus:ring-2 focus:ring-blue-500/20 outline-none text-[11px] text-slate-800 bg-white transition">
                </div>

                <div>
                    <label for="password" class="block text-[10.5px] font-bold text-slate-700 mb-0.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-300 focus:border-[#0F388A] focus:ring-2 focus:ring-blue-500/20 outline-none text-[11px] text-slate-800 bg-white transition">
                </div>

                <div class="flex items-center justify-between text-[10.5px] pt-0.5 pb-0.5">
                    <label class="inline-flex items-center gap-1.5 text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#0F388A] focus:ring-0 w-3.5 h-3.5">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2 rounded-lg bg-gradient-to-r from-[#0F388A] to-[#1D5FD6] hover:opacity-95 text-white font-bold text-[11px] shadow transition cursor-pointer">
                    Masuk &rarr;
                </button>
            </form>

            @if (\Illuminate\Support\Facades\Route::has('register'))
                <p class="mt-2.5 pt-2 border-t border-slate-100 text-center text-[10px] text-slate-500 leading-snug">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-[#0F388A] hover:underline">Daftar sekarang</a>
                </p>
            @endif
        </div>
    </div>

</body>
</html>
