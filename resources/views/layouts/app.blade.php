<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Portal Alumni FST') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f8fafc] text-slate-900">
        <div
            x-data="{
                collapsed: localStorage.getItem('alumni_sidebar_collapsed') === 'true',
                mobileOpen: false,
                isLoggingOut: false,
                showNotifModal: false,
                toggleCollapse() {
                    this.collapsed = !this.collapsed;
                    localStorage.setItem('alumni_sidebar_collapsed', this.collapsed);
                }
            }"
            class="min-h-screen flex bg-[#f8fafc]"
        >
            <!-- Sidebar Alumni (Collapsible & Responsive) -->
            @include('layouts.sidebar')

            <!-- Main Content Stage -->
            <div class="flex-1 flex flex-col min-w-0 min-h-screen transition-all duration-300">
                <!-- Topbar Header (Profil di pojok kanan atas telah dipindahkan ke samping profil di sidebar) -->
                <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/90 px-4 sm:px-6 lg:px-8 backdrop-blur-md shadow-xs">
                    <!-- Left: Mobile Trigger & Searchbar -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <button
                            type="button"
                            @click="mobileOpen = true"
                            class="md:hidden flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 focus:outline-none"
                            aria-label="Buka Menu"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Searchbar -->
                        <form action="{{ route('jobs.index') }}" method="GET" class="relative w-full max-w-sm md:max-w-md">
                            <div class="relative flex items-center">
                                <input
                                    type="text"
                                    name="search"
                                    placeholder="Cari lowongan pekerjaan, posisi, atau mitra..."
                                    value="{{ request('search') }}"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 py-2 pl-9 pr-4 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#006CFF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all duration-150"
                                >
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </form>
                    </div>
                </header>

                @isset($header)
                    <div class="border-b border-slate-200/70 bg-white/70 backdrop-blur px-4 sm:px-6 lg:px-8 py-4">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Main Content Body dengan Animasi Perpindahan Halaman -->
                <main class="flex-1 pb-24 md:pb-8 page-transition-anim">
                    {{ $slot }}
                </main>
            </div>

            <!-- Animated Logout Farewell Overlay -->
            <div
                x-show="isLoggingOut"
                x-cloak
                style="display: none;"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-slate-950/85 backdrop-blur-md text-white p-6"
            >
                <div class="flex flex-col items-center text-center max-w-sm space-y-4">
                    <div class="relative">
                        <img
                            src="{{ Auth::user()->avatar_url }}"
                            alt="{{ Auth::user()->name }}"
                            class="h-20 w-20 rounded-full object-cover ring-4 ring-white/30 shadow-2xl animate-pulse"
                        >
                        <div class="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full bg-rose-500 ring-2 ring-white text-xs">
                            👋
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xl font-extrabold text-white">Sampai Jumpa, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-xs text-blue-200 mt-1">Sedang keluar dari akun dengan aman...</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-semibold text-white/70">
                        <svg class="animate-spin h-4 w-4 text-[#006CFF]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Mengakhiri sesi Portal Alumni...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gojek Mobile Bottom Navigation -->
        @include('layouts.bottom-nav')
    </body>
</html>
