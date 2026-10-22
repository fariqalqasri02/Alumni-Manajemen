<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Administrator - {{ config('app.name', 'Portal Alumni FST UIN RIL') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen bg-[#030d1a] text-slate-100 flex flex-col justify-between selection:bg-blue-600 selection:text-white relative overflow-x-hidden">

    <!-- Ambient Glowing Orbs Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-600/20 rounded-full blur-[120px]"></div>
        <div class="absolute top-1/3 -right-32 w-80 h-80 bg-cyan-500/15 rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-indigo-600/20 rounded-full blur-[140px]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:24px_24px] opacity-25"></div>
    </div>

    <!-- Header Topbar Navigation -->
    <header class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-between">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
            <img src="{{ asset('assets/logo uinril.png') }}" alt="Logo UIN RIL" class="h-9 w-9 object-contain drop-shadow transition-transform duration-200 group-hover:scale-105">
            <div>
                <span class="block text-sm font-extrabold text-white tracking-tight leading-tight">Portal Alumni</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-300">FST UIN Raden Intan</span>
            </div>
        </a>

        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/15 text-xs font-semibold text-blue-200 hover:text-white border border-white/10 transition-all duration-150">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Login Alumni</span>
        </a>
    </header>

    <!-- Main Container -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-8 sm:px-6">
        <div class="w-full max-w-md">

            <!-- Card Box -->
            <div class="rounded-3xl bg-slate-900/80 border border-slate-700/60 p-6 sm:p-8 backdrop-blur-xl shadow-2xl shadow-black/60 relative overflow-hidden">
                <!-- Top Decorative Light Line -->
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-500 via-cyan-400 to-indigo-500"></div>

                <!-- Card Header -->
                <div class="text-center mb-7">
                    <!-- Security Shield Icon -->
                    <div class="mx-auto inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-500/25 mb-4">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>

                    <!-- Security Pill -->
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-400/20 text-[11px] font-bold text-cyan-300 uppercase tracking-widest mb-3">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>Administrator Workspace</span>
                    </div>

                    <h1 class="text-2xl font-extrabold text-white tracking-tight">Login Administrator</h1>
                    <p class="mt-1.5 text-xs text-slate-400">Masuk untuk mengelola data alumni, lowongan, kegiatan, dan tracer study.</p>
                </div>

                @if (Auth::check() && !Auth::user()->isAdmin())
                    <div class="mb-5 rounded-2xl bg-amber-500/10 border border-amber-500/30 p-3.5 text-xs text-amber-200 text-left flex items-start gap-2.5">
                        <span class="text-base leading-none">ℹ️</span>
                        <div>
                            <p class="font-bold text-white">Sesi Aktif: {{ Auth::user()->name }} (Alumni)</p>
                            <p class="text-amber-300/80 mt-0.5">Silakan masukkan akun Administrator di bawah untuk beralih dan masuk ke Panel Admin.</p>
                        </div>
                    </div>
                @endif

                <!-- Session Status / Errors -->
                @if (session('status'))
                    <div class="mb-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 p-3.5 text-xs text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-500/15 border border-rose-500/30 p-3.5 text-xs text-rose-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-start gap-2">
                                <svg class="h-4 w-4 shrink-0 text-rose-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Login Form -->
                <form
                    method="POST"
                    action="{{ route('admin.login') }}"
                    x-data="{ showPassword: false, isSubmitting: false }"
                    @submit="isSubmitting = true"
                    class="space-y-4"
                >
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="admin-email" class="block text-xs font-semibold text-slate-300 mb-1.5">Email Administrator</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input
                                id="admin-email"
                                type="email"
                                name="email"
                                value="{{ old('email', 'admin@alumni.test') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="admin@alumni.test"
                                class="block w-full rounded-xl border border-slate-700 bg-slate-800/80 py-2.5 pl-10 pr-3.5 text-sm text-white placeholder-slate-500 transition focus:border-cyan-400 focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-cyan-400/20"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="admin-password" class="block text-xs font-semibold text-slate-300">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] font-medium text-cyan-400 hover:text-cyan-300 transition">Lupa kata sandi?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input
                                id="admin-password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="block w-full rounded-xl border border-slate-700 bg-slate-800/80 py-2.5 pl-10 pr-10 text-sm text-white placeholder-slate-500 transition focus:border-cyan-400 focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-cyan-400/20"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-200 transition"
                                title="Lihat/Sembunyikan password"
                            >
                                <svg x-show="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-800 text-blue-600 focus:ring-blue-500/30">
                            <span class="text-xs text-slate-300">Ingat sesi saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-[#005cd8] via-[#006CFF] to-cyan-500 hover:from-[#004bb8] hover:to-cyan-400 shadow-lg shadow-blue-600/30 transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 cursor-pointer"
                        >
                            <span x-show="!isSubmitting">Masuk ke Panel Admin</span>
                            <span x-show="isSubmitting" x-cloak class="inline-flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span>Memverifikasi Akses...</span>
                            </span>
                            <svg x-show="!isSubmitting" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

                <!-- Helper Credential Hint -->
                <div class="mt-6 pt-5 border-t border-slate-800/80">
                    <div class="rounded-xl bg-slate-800/60 border border-slate-700/50 p-3 text-[11px] text-slate-300 flex items-start gap-2.5">
                        <span class="text-amber-400 text-sm leading-none mt-0.5">&#9432;</span>
                        <div>
                            <span class="font-bold text-slate-200">Akun Pengelola Default:</span>
                            <p class="mt-0.5 text-slate-400">Email: <code class="text-cyan-300 font-mono">admin@alumni.test</code> &middot; Sandi: <code class="text-cyan-300 font-mono">password</code></p>
                        </div>
                    </div>
                </div>

                <!-- Footer Links inside Card -->
                <div class="mt-5 text-center">
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">
                        Bukan Administrator? <span class="text-cyan-400 hover:underline">Masuk ke Portal Alumni &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <p class="mt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} Fakultas Sains dan Teknologi UIN Raden Intan Lampung. Hak Cipta Dilindungi.
            </p>
        </div>
    </main>

    <!-- Footer Empty Space for balance -->
    <div class="h-6"></div>

</body>
</html>
