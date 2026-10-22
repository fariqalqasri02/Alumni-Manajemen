<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | Portal Alumni FST UIN RIL</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4 antialiased selection:bg-[#006CFF] selection:text-white">
    <div class="w-full max-w-lg text-center space-y-6 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-2xl shadow-blue-950/50">
        <!-- Shield Icon with Warning Badge -->
        <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-rose-500/10 border border-rose-500/20 text-rose-400">
            <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m2-13a9 9 0 00-9 9c0 5 9 13 9 13s9-8 9-13a9 9 0 00-9-9z"/>
            </svg>
            <span class="absolute -top-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-rose-500 text-[10px] font-black text-white ring-4 ring-slate-800">
                403
            </span>
        </div>

        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Akses Ditolak (Forbidden)</h1>
            <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                Halaman ini khusus untuk <span class="font-bold text-cyan-300">Administrator Sistem</span>.
            </p>
        </div>

        @auth
            <!-- Info Akun Saat Ini -->
            <div class="rounded-2xl bg-slate-900/70 border border-slate-700 p-4 text-left">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Login Saat Ini:</p>
                <div class="mt-2 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ auth()->user()->role === 'admin' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/30' : 'bg-blue-500/20 text-blue-300 border border-blue-500/30' }}">
                        {{ auth()->user()->role === 'admin' ? 'Admin' : 'Alumni' }}
                    </span>
                </div>
                <p class="mt-2.5 text-[11px] text-amber-300/90 leading-tight">
                    ⚠️ Akun Anda adalah akun <strong>Alumni</strong>, sehingga tidak memiliki izin untuk mengelola panel admin.
                </p>
            </div>
        @endauth

        <!-- Tombol Aksi Navigasi -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            @auth
                <!-- Kembali ke Dashboard Alumni -->
                <a
                    href="{{ route('dashboard') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#006CFF] hover:bg-blue-600 text-white font-bold text-sm transition shadow-lg shadow-blue-600/30 active:scale-95 cursor-pointer"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Kembali ke Dashboard Alumni</span>
                </a>

                <!-- Logout dan Masuk Panel Admin -->
                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                    @csrf
                    <input type="hidden" name="redirect_to" value="{{ route('admin.login') }}">
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white font-bold text-sm transition border border-white/10 active:scale-95 cursor-pointer"
                    >
                        <span>Ganti Akun ke Admin</span>
                        <span>&rarr;</span>
                    </button>
                </form>
            @else
                <a
                    href="{{ route('admin.login') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#006CFF] hover:bg-blue-600 text-white font-bold text-sm transition"
                >
                    <span>Buka Halaman Login Admin</span>
                    <span>&rarr;</span>
                </a>
            @endauth
        </div>
    </div>
</body>
</html>
