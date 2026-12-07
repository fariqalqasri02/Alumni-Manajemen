@php
    $facultyLogo = asset('assets/logo uinril.png');
    $initialMode = $defaultMode ?? (request()->routeIs('register') ? 'register' : 'login');
    $hasRegisterErrors = $errors->has('name') || $errors->has('nim') || $errors->has('phone') || $errors->has('password_confirmation') || old('name') || old('nim') || old('phone');
    $startAsRegister = $hasRegisterErrors || ($initialMode === 'register' && !$errors->has('email'));
@endphp

<style>
    @media (min-width: 768px) {
        .auth-slider-wrapper {
            min-height: 680px;
        }
    }
</style>

<div
    x-data="{
        isRegister: {{ $startAsRegister ? 'true' : 'false' }},
        googleNotice: false,
        toggleMode(toRegister) {
            this.isRegister = toRegister !== undefined ? toRegister : !this.isRegister;
            this.googleNotice = false;
            if (this.isRegister) {
                window.history.replaceState(null, '', '{{ route('register', [], false) }}');
                document.title = 'Sign up - {{ config('app.name', 'Portal Alumni FST') }}';
            } else {
                window.history.replaceState(null, '', '{{ route('login', [], false) }}');
                document.title = 'Login - {{ config('app.name', 'Portal Alumni FST') }}';
            }
        }
    }"
    class="auth-slider-wrapper relative w-full max-w-4xl lg:max-w-[960px] md:min-h-[680px] bg-white rounded-3xl md:rounded-[32px] shadow-2xl shadow-blue-950/15 border border-slate-100 overflow-hidden"
>
    <!-- =========================================================================
         MOBILE TOP SWITCHER (visible on screens < md)
         ========================================================================= -->
    <div class="block md:hidden p-4 pb-0">
        <div class="flex items-center rounded-2xl bg-slate-100 p-1 border border-slate-200/80">
            <button
                type="button"
                @click="toggleMode(false)"
                :class="!isRegister ? 'bg-white text-slate-900 shadow-sm font-bold' : 'text-slate-500 font-semibold hover:text-slate-700'"
                class="flex-1 py-2.5 text-xs rounded-xl transition duration-200 cursor-pointer"
            >
                Masuk (Login)
            </button>
            <button
                type="button"
                @click="toggleMode(true)"
                :class="isRegister ? 'bg-white text-slate-900 shadow-sm font-bold' : 'text-slate-500 font-semibold hover:text-slate-700'"
                class="flex-1 py-2.5 text-xs rounded-xl transition duration-200 cursor-pointer"
            >
                Daftar Akun
            </button>
        </div>
    </div>

    <!-- =========================================================================
         PANEL 1: LOGIN FORM (Left Half on Desktop)
         ========================================================================= -->
    <div
        class="w-full md:w-1/2 p-6 sm:p-8 lg:p-10 flex flex-col justify-center transition-all duration-700 ease-in-out md:absolute md:inset-y-0 md:left-0 md:overflow-y-auto"
        :class="{
            'block': !isRegister,
            'hidden md:flex': isRegister,
            'md:opacity-100 md:pointer-events-auto md:translate-x-0': !isRegister,
            'md:opacity-0 md:pointer-events-none md:-translate-x-6': isRegister
        }"
    >
        <!-- Back to Home Button (Moved Inside Card) -->
        <div class="mb-5">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-[#006CFF] transition group w-fit">
                <svg class="h-4 w-4 transition duration-200 group-hover:-translate-x-1 text-slate-400 group-hover:text-[#006CFF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Login</h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-500">Masuk untuk mengakses layanan alumni & tracer study.</p>

        <!-- Session Status -->
        <x-auth-session-status class="my-3" :status="session('status')" />

        @if (Auth::check() && Auth::user()->isAdmin())
            <div class="my-3 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between gap-3 shadow-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="text-base shrink-0">⚠️</span>
                    <div class="min-w-0">
                        <p class="font-bold truncate">Sesi Aktif: Administrator ({{ Auth::user()->name }})</p>
                        <p class="text-[11px] text-amber-700 truncate">Masukkan akun alumni di bawah untuk beralih.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-2.5 py-1 rounded-xl bg-amber-200 hover:bg-amber-300 font-bold text-amber-900 text-[11px] transition cursor-pointer">
                        Keluar Admin
                    </button>
                </form>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" x-data="{ isSubmitting: false, showPassword: false }" @submit="isSubmitting = true" class="mt-5 space-y-3.5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="login-email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                    </div>
                    <input
                        id="login-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan alamat email"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2.5 pl-10 pr-3.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <label for="login-password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <input
                        id="login-password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2.5 pl-10 pr-10 text-xs sm:text-sm text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                    >
                        <svg x-show="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
            </div>

            <!-- Remember me & Forgot Password -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                    >
                    <span class="ms-2 text-xs font-medium text-slate-600">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition">
                        Forgot your password?
                    </a>
                @endif
            </div>

            <!-- Submit Button (High-affordance, Brand Accent with Loading Animation) -->
            <div class="pt-2">
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="w-full rounded-xl bg-[#006CFF] hover:bg-[#0056D2] py-3 text-xs sm:text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition-all duration-200 hover:shadow-blue-500/40 active:scale-[0.99] cursor-pointer flex items-center justify-center gap-2"
                >
                    <template x-if="!isSubmitting">
                        <span class="flex items-center gap-2">
                            <span>Masuk ke Akun</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                    </template>
                    <template x-if="isSubmitting">
                        <span class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Menghubungkan ke Dashboard...</span>
                        </span>
                    </template>
                </button>
            </div>
        </form>

        <!-- Google Login Row -->
        <div class="mt-5 pt-3.5 border-t border-slate-100 space-y-2">
            <div class="flex items-center justify-center gap-3">
                <span class="text-[11px] font-semibold text-slate-400">Atau masuk dengan:</span>
                <button type="button" @click="googleNotice = true" title="Masuk dengan Google" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white shadow-sm text-slate-700 transition hover:bg-slate-50 hover:border-slate-300 hover:scale-105 active:scale-95 cursor-pointer">
                    <svg class="h-4 w-4" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.5 1 3.7 3.6 1.9 7.4l3.7 2.9C6.5 7.4 9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.6 14.7c-.2-.7-.4-1.5-.4-2.7s.2-2 .4-2.7L1.9 6.4C.7 8.8 0 10.8 0 12s.7 3.2 1.9 5.6l3.7-2.9z"/><path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3 0-5.5-2-6.4-4.8L1.9 16.4C3.7 20.2 7.5 23 12 23z"/></svg>
                </button>
            </div>
            <p x-show="googleNotice" x-cloak class="text-center text-[11px] font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-1.5">
                Login dengan Google belum aktif. Silakan masuk menggunakan email dan password.
            </p>
        </div>

        <!-- Mobile Switch Prompt -->
        <p class="block md:hidden mt-3 text-center text-xs text-slate-500">
            Belum punya akun alumni?
            <button type="button" @click="toggleMode(true)" class="font-bold text-blue-600 hover:underline">
                Daftar sekarang
            </button>
        </p>
    </div>

    <!-- =========================================================================
         PANEL 2: REGISTER FORM (Right Half on Desktop)
         ========================================================================= -->
    <div
        class="w-full md:w-1/2 p-6 sm:p-8 lg:p-10 flex flex-col justify-center transition-all duration-700 ease-in-out md:absolute md:inset-y-0 md:right-0 md:overflow-y-auto"
        :class="{
            'block': isRegister,
            'hidden md:flex': !isRegister,
            'md:opacity-100 md:pointer-events-auto md:translate-x-0': isRegister,
            'md:opacity-0 md:pointer-events-none md:translate-x-6': !isRegister
        }"
    >
        <!-- Back to Home Button (Moved Inside Card) -->
        <div class="mb-4">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-[#006CFF] transition group w-fit">
                <svg class="h-4 w-4 transition duration-200 group-hover:-translate-x-1 text-slate-400 group-hover:text-[#006CFF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Sign up</h2>
        <p class="mt-0.5 text-xs text-slate-500">Lengkapi data untuk membuat akun alumni resmi.</p>

        <form method="POST" action="{{ route('register') }}" x-data="{ isSubmitting: false, showPassword: false, showConfirm: false }" @submit="isSubmitting = true" class="mt-4 space-y-3">
            @csrf

            <!-- 1. Name -->
            <div>
                <label for="reg-name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <input
                        id="reg-name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Nama Lengkap Alumni"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-10 pr-3.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
            </div>

            <!-- 2. Email Address -->
            <div>
                <label for="reg-email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                    </div>
                    <input
                        id="reg-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="alumni@uinril.ac.id"
                        class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-10 pr-3.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
            </div>

            <!-- 3 & 4. NIM & Phone in Responsive Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-2.5">
                <div>
                    <label for="reg-nim" class="block text-[11px] font-semibold text-slate-700 mb-1">NIM / Registrasi</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <input
                            id="reg-nim"
                            type="text"
                            name="nim"
                            value="{{ old('nim') }}"
                            placeholder="1911xxxx"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-8 pr-2.5 text-xs text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        >
                    </div>
                    <x-input-error :messages="$errors->get('nim')" class="mt-1 text-[11px]" />
                </div>

                <div>
                    <label for="reg-phone" class="block text-[11px] font-semibold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <input
                            id="reg-phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="08xxxxxxxx"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-8 pr-2.5 text-xs text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        >
                    </div>
                    <x-input-error :messages="$errors->get('phone')" class="mt-1 text-[11px]" />
                </div>
            </div>

            <!-- 5 & 6. Password & Confirm Password in Responsive Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-2.5">
                <div>
                    <label for="reg-password" class="block text-[11px] font-semibold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input
                            id="reg-password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-8 pr-9 text-xs text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                        >
                            <svg x-show="!showPassword" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPassword" x-cloak class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-[11px]" />
                </div>

                <div>
                    <label for="reg-password_confirmation" class="block text-[11px] font-semibold text-slate-700 mb-1">Confirm Password</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <input
                            id="reg-password_confirmation"
                            :type="showConfirm ? 'text' : 'password'"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-8 pr-9 text-xs text-slate-900 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        >
                        <button
                            type="button"
                            @click="showConfirm = !showConfirm"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-slate-600 transition cursor-pointer"
                        >
                            <svg x-show="!showConfirm" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showConfirm" x-cloak class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-[11px]" />
                </div>
            </div>

            <!-- Submit Button (High-affordance, Brand Accent) -->
            <div class="pt-2">
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="w-full rounded-xl bg-[#006CFF] hover:bg-[#0056D2] py-3 text-xs sm:text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition-all duration-200 hover:shadow-blue-500/40 active:scale-[0.99] disabled:opacity-60 cursor-pointer flex items-center justify-center gap-2"
                >
                    <template x-if="!isSubmitting">
                        <span class="flex items-center gap-2">
                            <span>Daftar Akun Alumni</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </span>
                    </template>
                    <template x-if="isSubmitting">
                        <span class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Mendaftarkan Akun...</span>
                        </span>
                    </template>
                </button>
            </div>
        </form>

        <!-- Google Register Row -->
        <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
            <div class="flex items-center justify-center gap-3">
                <span class="text-[11px] font-semibold text-slate-400">Atau daftar dengan:</span>
                <button type="button" @click="googleNotice = true" title="Daftar dengan Google" class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 bg-white shadow-sm text-slate-700 transition hover:bg-slate-50 hover:border-slate-300 hover:scale-105 active:scale-95 cursor-pointer">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.5 1 3.7 3.6 1.9 7.4l3.7 2.9C6.5 7.4 9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.6 14.7c-.2-.7-.4-1.5-.4-2.7s.2-2 .4-2.7L1.9 6.4C.7 8.8 0 10.8 0 12s.7 3.2 1.9 5.6l3.7-2.9z"/><path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3 0-5.5-2-6.4-4.8L1.9 16.4C3.7 20.2 7.5 23 12 23z"/></svg>
                </button>
            </div>
            <p x-show="googleNotice" x-cloak class="text-center text-[11px] font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-1.5">
                Pendaftaran dengan Google belum aktif. Silakan isi form pendaftaran di atas.
            </p>
        </div>

        <!-- Mobile Switch Prompt -->
        <p class="block md:hidden mt-3 text-center text-xs text-slate-500">
            Sudah punya akun alumni?
            <button type="button" @click="toggleMode(false)" class="font-bold text-blue-600 hover:underline">
                Masuk di sini
            </button>
        </p>
    </div>

    <!-- =========================================================================
         SLIDING DARK OVERLAY PANEL (Desktop Only)
         Rich dark navy gradient with permanent background & high-contrast CTA
         ========================================================================= -->
    <div
        class="hidden md:block auth-sliding-overlay absolute top-2.5 bottom-2.5 left-2.5 w-[calc(50%-10px)] z-30 transition-transform duration-700 cubic-bezier(0.77, 0, 0.175, 1) overflow-hidden rounded-[26px] bg-[#031525] text-white shadow-2xl"
        :class="isRegister ? 'translate-x-0' : 'translate-x-full'"
    >
        <!-- Atmospheric Ambient Glows -->
        <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-sky-500/25 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-blue-600/30 blur-3xl" aria-hidden="true"></div>

        <!-- =====================================================================
             1. Content for LOGIN Mode (Overlay is on the RIGHT, invites to Register)
             ===================================================================== -->
        <div
            x-show="!isRegister"
            x-transition:enter="transition ease-out duration-500 delay-150"
            x-transition:enter-start="opacity-0 translate-x-6"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-6"
            class="h-full flex flex-col justify-center items-center text-center p-8 lg:p-10 text-white relative z-10"
        >
            <!-- Transparent UIN Logo (No white background, no box) -->
            <img src="{{ $facultyLogo }}" alt="Logo UIN Raden Intan" class="h-16 w-16 object-contain drop-shadow-2xl mb-4">

            <!-- Clear Subtitle Tag for UIN area -->
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-500/20 border border-blue-400/35 text-cyan-300 text-[11px] font-bold tracking-wider uppercase mb-3">
                Fakultas Sains & Teknologi
            </span>

            <h3 class="text-2xl lg:text-3xl font-black text-white tracking-tight leading-tight">
                Belum Punya Akun?
            </h3>
            <p class="mt-2.5 text-xs sm:text-sm text-slate-200/90 max-w-xs leading-relaxed font-normal">
                Daftarkan diri Anda untuk terhubung ke jaringan alumni FST, tracer study, info loker, dan kegiatan kampus.
            </p>

            <!-- Prominent High-Affordance CTA Button (White Pill with High Contrast Dark Text & Icon) -->
            <button
                type="button"
                @click="toggleMode(true)"
                class="mt-7 group inline-flex items-center justify-center gap-2.5 rounded-full bg-white px-8 py-3.5 text-xs sm:text-sm font-extrabold text-slate-950 shadow-xl shadow-black/25 transition-all duration-300 hover:bg-cyan-50 hover:shadow-cyan-400/30 hover:scale-105 active:scale-95 cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-[#031525]"
            >
                <span>Daftar Akun Baru</span>
                <svg class="h-4 w-4 text-slate-950 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>

        <!-- =====================================================================
             2. Content for REGISTER Mode (Overlay is on the LEFT, invites to Login)
             ===================================================================== -->
        <div
            x-show="isRegister"
            x-transition:enter="transition ease-out duration-500 delay-150"
            x-transition:enter-start="opacity-0 -translate-x-6"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-6"
            class="h-full flex flex-col justify-center items-center text-center p-8 lg:p-10 text-white relative z-10"
        >
            <!-- Transparent UIN Logo (No white background, no box) -->
            <img src="{{ $facultyLogo }}" alt="Logo UIN Raden Intan" class="h-16 w-16 object-contain drop-shadow-2xl mb-4">

            <!-- Clear Subtitle Tag for UIN area -->
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-500/20 border border-blue-400/35 text-cyan-300 text-[11px] font-bold tracking-wider uppercase mb-3">
                Portal Alumni FST
            </span>

            <h3 class="text-2xl lg:text-3xl font-black text-white tracking-tight leading-tight">
                Sudah Punya Akun?
            </h3>
            <p class="mt-2.5 text-xs sm:text-sm text-slate-200/90 max-w-xs leading-relaxed font-normal">
                Silakan masuk untuk mengelola profil alumni Anda, mengisi data tracer study, dan melihat kabar terkini.
            </p>

            <!-- Prominent High-Affordance CTA Button (White Pill with High Contrast Dark Text & Icon) -->
            <button
                type="button"
                @click="toggleMode(false)"
                class="mt-7 group inline-flex items-center justify-center gap-2.5 rounded-full bg-white px-8 py-3.5 text-xs sm:text-sm font-extrabold text-slate-950 shadow-xl shadow-black/25 transition-all duration-300 hover:bg-cyan-50 hover:shadow-cyan-400/30 hover:scale-105 active:scale-95 cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-[#031525]"
            >
                <svg class="h-4 w-4 text-slate-950 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Masuk ke Akun</span>
            </button>
        </div>
    </div>
</div>
