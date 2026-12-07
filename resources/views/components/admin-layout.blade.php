@props([
    'title' => 'Dashboard Admin',
    'subtitle' => null,
])

@php
    $facultyLogo = asset('assets/logo uinril.png');
    $adminUser = Auth::user();
    $adminNotifications = \App\Models\SystemNotification::query()
        ->where(function ($query) use ($adminUser) {
            $query->whereNull('user_id')->orWhere('user_id', $adminUser?->id);
        })
        ->latest('published_at')
        ->latest('created_at')
        ->take(5)
        ->get();
    $adminNotifCount = \App\Models\SystemNotification::query()
        ->where(function ($query) use ($adminUser) {
            $query->whereNull('user_id')->orWhere('user_id', $adminUser?->id);
        })
        ->count();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title }} - Panel Administrator {{ config('app.name', 'Portal Alumni') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        x-data="{
            mobileAdminOpen: false,
            isLoggingOut: false,
            showNotifModal: false
        }"
        class="admin-shell font-sans antialiased text-slate-800 bg-[#f4f7fb] min-h-screen flex flex-col selection:bg-blue-600 selection:text-white"
    >
        <!-- Desktop Grid Wrapper -->
        <div class="flex-1 flex min-h-screen">

            <!-- =========================================================================
                 DESKTOP SIDEBAR (Visible on md/lg screens)
                 ========================================================================= -->
            <aside class="hidden lg:flex w-72 flex-col shrink-0 sticky top-0 h-screen bg-gradient-to-b from-[#012555] via-[#02377c] to-[#011d44] text-white shadow-2xl border-r border-blue-900/30 overflow-y-auto select-none z-30">

                <!-- Admin Brand Header -->
                <div class="p-5 border-b border-white/10 flex items-center justify-between shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                        <img src="{{ $facultyLogo }}" alt="Logo UIN RIL" class="h-10 w-10 object-contain drop-shadow transition transform group-hover:scale-105">
                        <div class="min-w-0">
                            <span class="block text-sm font-extrabold text-white tracking-tight leading-tight">Admin Portal</span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-cyan-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                                FST UIN RIL
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
                    <!-- 1. Dashboard Overview -->
                    <a
                        href="{{ route('admin.dashboard') }}"
                        title="Overview Dashboard Admin"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all duration-150 group {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#0050C7] font-bold shadow-lg shadow-blue-950/30' : 'text-blue-100/90 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110 {{ request()->routeIs('admin.dashboard') ? 'text-[#0050C7]' : 'text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="truncate">Dashboard Overview</span>
                    </a>

                    <!-- Section Divider -->
                    <div class="pt-3 pb-1 px-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-cyan-300/70">Manajemen Data</p>
                    </div>

                    <!-- 2. Kelola Lowongan -->
                    <a
                        href="{{ route('admin.jobs.index') }}"
                        title="Kelola Lowongan Kerja"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all duration-150 group {{ request()->routeIs('admin.jobs.*') ? 'bg-white text-[#0050C7] font-bold shadow-lg shadow-blue-950/30' : 'text-blue-100/90 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110 {{ request()->routeIs('admin.jobs.*') ? 'text-[#0050C7]' : 'text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate">Kelola Lowongan</span>
                    </a>

                    <!-- 3. Kelola Kegiatan -->
                    <a
                        href="{{ route('admin.events.index') }}"
                        title="Kelola Agenda & Seminar"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all duration-150 group {{ request()->routeIs('admin.events.*') ? 'bg-white text-[#0050C7] font-bold shadow-lg shadow-blue-950/30' : 'text-blue-100/90 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110 {{ request()->routeIs('admin.events.*') ? 'text-[#0050C7]' : 'text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate">Kelola Kegiatan</span>
                    </a>

                    <!-- 4. Tracer Study -->
                    <a
                        href="{{ route('admin.tracer-studies.index') }}"
                        title="Data Kuesioner Tracer Study"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all duration-150 group {{ request()->routeIs('admin.tracer-studies.*') ? 'bg-white text-[#0050C7] font-bold shadow-lg shadow-blue-950/30' : 'text-blue-100/90 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110 {{ request()->routeIs('admin.tracer-studies.*') ? 'text-[#0050C7]' : 'text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span class="truncate">Tracer Study</span>
                    </a>

                    <!-- Section Divider -->
                    <div class="pt-3 pb-1 px-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-cyan-300/70">Otoritas & Audit</p>
                    </div>

                    <!-- 5. Manajemen User -->
                    <a
                        href="{{ route('admin.users.index') }}"
                        title="Manajemen Akun Pengguna"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all duration-150 group {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#0050C7] font-bold shadow-lg shadow-blue-950/30' : 'text-blue-100/90 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110 {{ request()->routeIs('admin.users.*') ? 'text-[#0050C7]' : 'text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span class="truncate">Manajemen User</span>
                    </a>

                    <!-- 6. Laporan & Ekspor -->
                    <a
                        href="{{ route('admin.reports.index') }}"
                        title="Laporan & Export Data"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all duration-150 group {{ request()->routeIs('admin.reports.*') ? 'bg-white text-[#0050C7] font-bold shadow-lg shadow-blue-950/30' : 'text-blue-100/90 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110 {{ request()->routeIs('admin.reports.*') ? 'text-[#0050C7]' : 'text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="truncate">Laporan & Ekspor</span>
                    </a>

                    <!-- Section Divider: Shortcut -->
                    <div class="pt-4 pb-1 px-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-cyan-300/70">Akses Portal</p>
                    </div>

                    <a
                        href="{{ route('dashboard') }}"
                        title="Kembali ke Portal Alumni"
                        class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold text-cyan-200 hover:text-white hover:bg-white/10 transition-all duration-150 group"
                    >
                        <svg class="h-5 w-5 shrink-0 text-cyan-300 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span class="truncate">Ke Portal Alumni</span>
                    </a>
                </nav>

                <!-- Bottom User Profile Card & Logout -->
                <div class="border-t border-white/10 p-3.5 space-y-2 shrink-0">

                    <!-- Admin User Info & Tombol Notifikasi Bersandingan -->
                    <div class="flex items-center justify-between gap-2 p-1.5 rounded-2xl bg-white/5 border border-white/10 hover:border-white/20 transition-all">
                        <!-- Profil (Avatar + Nama Admin) -->
                        <div class="flex items-center gap-2.5 min-w-0 flex-1 p-1">
                            <img src="{{ $adminUser->avatar_url }}" alt="{{ $adminUser->name }}" class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-cyan-300/40 shadow-sm">
                            <div class="min-w-0 flex-1 truncate text-left">
                                <p class="truncate text-xs font-bold text-white leading-tight">{{ $adminUser->name }}</p>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-cyan-400/20 text-cyan-300 uppercase tracking-wider">
                                    Administrator
                                </span>
                            </div>
                        </div>

                        <!-- Tombol Notifikasi di Samping Profil Admin -->
                        <button
                            type="button"
                            @click="showNotifModal = !showNotifModal"
                            title="Notifikasi Sistem ({{ $adminNotifCount }} notifikasi)"
                            class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white transition-all duration-150 shadow-xs hover:scale-105 active:scale-95 cursor-pointer focus:outline-none"
                            :class="showNotifModal ? 'bg-white text-[#012555]' : ''"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if ($adminNotifCount > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-extrabold text-white ring-2 ring-[#012555] shadow-sm animate-pulse">
                                    {{ $adminNotifCount > 9 ? '9+' : $adminNotifCount }}
                                </span>
                            @endif
                        </button>
                    </div>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" @submit.prevent="isLoggingOut = true; setTimeout(() => $el.submit(), 600)">
                        @csrf
                        <button
                            type="submit"
                            title="Keluar dari Panel Admin"
                            class="flex w-full items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-200 hover:bg-rose-500/20 hover:text-white transition cursor-pointer"
                        >
                            <svg class="h-4 w-4 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar Panel Admin</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- =========================================================================
                 MOBILE DRAWER (Screens < lg)
                 ========================================================================= -->
            <div x-show="mobileAdminOpen" x-cloak style="display: none;" class="fixed inset-0 z-[60] flex lg:hidden">
                <div
                    x-show="mobileAdminOpen"
                    x-transition:enter="transition-opacity ease-linear duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-linear duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @click="mobileAdminOpen = false"
                    class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs"
                ></div>
                <div
                    x-show="mobileAdminOpen"
                    x-transition:enter="transition ease-in-out duration-200 transform"
                    x-transition:enter-start="-translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in-out duration-200 transform"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full"
                    class="relative flex w-full max-w-[290px] flex-1 flex-col bg-gradient-to-b from-[#012555] via-[#02377c] to-[#011d44] text-white p-5 shadow-2xl overflow-y-auto"
                >
                    <div class="flex items-center justify-between pb-4 border-b border-white/10">
                        <div class="flex items-center gap-3">
                            <img src="{{ $facultyLogo }}" alt="Logo UIN RIL" class="h-9 w-9 object-contain">
                            <div>
                                <span class="block text-sm font-extrabold text-white">Admin Portal</span>
                                <span class="text-[10px] font-bold text-cyan-300">FST UIN Raden Intan</span>
                            </div>
                        </div>
                        <button type="button" @click="mobileAdminOpen = false" class="p-1 rounded-lg bg-white/10 text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <nav class="flex-1 py-4 space-y-1.5 overflow-y-auto">
                        <a href="{{ route('admin.dashboard') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#0050C7] font-bold' : 'text-blue-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard Overview</span>
                        </a>
                        <a href="{{ route('admin.jobs.index') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.jobs.*') ? 'bg-white text-[#0050C7] font-bold' : 'text-blue-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Kelola Lowongan</span>
                        </a>
                        <a href="{{ route('admin.events.index') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.events.*') ? 'bg-white text-[#0050C7] font-bold' : 'text-blue-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Kelola Kegiatan</span>
                        </a>
                        <a href="{{ route('admin.tracer-studies.index') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.tracer-studies.*') ? 'bg-white text-[#0050C7] font-bold' : 'text-blue-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span>Tracer Study</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#0050C7] font-bold' : 'text-blue-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            <span>Manajemen User</span>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold {{ request()->routeIs('admin.reports.*') ? 'bg-white text-[#0050C7] font-bold' : 'text-blue-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Laporan & Ekspor</span>
                        </a>

                        <div class="pt-2 border-t border-white/10">
                            <a href="{{ route('dashboard') }}" @click="mobileAdminOpen = false" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-cyan-200 hover:bg-white/10">
                                <svg class="h-4 w-4 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Ke Portal Alumni</span>
                            </a>
                        </div>
                    </nav>

                    <div class="border-t border-white/10 pt-3 space-y-2">
                        <!-- Profil & Notifikasi Bersandingan Mobile -->
                        <div class="flex items-center justify-between gap-2 p-1.5 rounded-2xl bg-white/5 border border-white/10">
                            <div class="flex items-center gap-2.5 min-w-0 flex-1 p-1">
                                <img src="{{ $adminUser->avatar_url }}" alt="{{ $adminUser->name }}" class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-cyan-300/40">
                                <div class="min-w-0 flex-1 truncate text-left">
                                    <p class="truncate text-xs font-bold text-white">{{ $adminUser->name }}</p>
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-cyan-400/20 text-cyan-300 uppercase tracking-wider">
                                        Administrator
                                    </span>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="mobileAdminOpen = false; showNotifModal = true"
                                title="Notifikasi Sistem ({{ $adminNotifCount }} notifikasi)"
                                class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white transition cursor-pointer"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                @if ($adminNotifCount > 0)
                                    <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-extrabold text-white ring-2 ring-[#012555] shadow-sm animate-pulse">
                                        {{ $adminNotifCount > 9 ? '9+' : $adminNotifCount }}
                                    </span>
                                @endif
                            </button>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" @submit.prevent="mobileAdminOpen = false; isLoggingOut = true; setTimeout(() => $el.submit(), 600)">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 p-2 rounded-xl text-xs font-bold text-rose-200 hover:bg-rose-500/20">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- =========================================================================
                 MAIN CONTENT STAGE
                 ========================================================================= -->
            <div class="flex-1 flex flex-col min-w-0 min-h-screen">

                <!-- Admin Topbar -->
                <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 sm:px-6 lg:px-8 backdrop-blur-md shadow-xs">
                    <!-- Left: Mobile Trigger & Title/Subtitle -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <button
                            type="button"
                            @click="mobileAdminOpen = true"
                            class="lg:hidden flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 focus:outline-none transition"
                            aria-label="Buka Menu Admin"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>

                        <div class="truncate">
                            <div class="flex items-center gap-2">
                                <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-blue-50 text-[#006CFF] border border-blue-200/60 uppercase tracking-wider">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#006CFF] animate-pulse"></span>
                                    Panel Admin
                                </span>
                                <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate tracking-tight">{{ $title }}</h1>
                            </div>
                            @if ($subtitle)
                                <p class="text-xs text-slate-500 truncate hidden md:block mt-0.5">{{ $subtitle }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Right: Actions Slot, Quick Portal Switch, & Topbar Notification -->
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        @isset($actions)
                            <div class="hidden sm:flex items-center gap-2">
                                {{ $actions }}
                            </div>
                        @endisset

                        <!-- Date Badge (Desktop only) -->
                        <div class="hidden xl:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-semibold text-slate-500">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                        </div>

                        <!-- Direct Switch to Alumni Portal -->
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-blue-50 hover:text-[#006CFF] border border-slate-200/80 transition-all shadow-2xs group"
                            title="Buka Halaman Utama Portal Alumni"
                        >
                            <svg class="h-3.5 w-3.5 text-slate-400 group-hover:text-[#006CFF] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span class="hidden sm:inline">Portal Alumni</span>
                        </a>

                        <!-- Topbar Quick Notification Bell -->
                        <button
                            type="button"
                            @click="showNotifModal = !showNotifModal"
                            class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-[#006CFF] border border-slate-200/80 transition shadow-2xs cursor-pointer focus:outline-none"
                            title="Notifikasi Sistem ({{ $adminNotifCount }} notifikasi)"
                            :class="showNotifModal ? 'bg-blue-50 text-[#006CFF] ring-2 ring-blue-200' : ''"
                        >
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if ($adminNotifCount > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-extrabold text-white ring-2 ring-white shadow-xs animate-pulse">
                                    {{ $adminNotifCount > 9 ? '9+' : $adminNotifCount }}
                                </span>
                            @endif
                        </button>
                    </div>
                </header>

                <!-- Main Content Slot with Page Glide Animation -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-5 sm:space-y-6 page-transition-anim">
                    @isset($actions)
                        <div class="sm:hidden flex flex-wrap items-center gap-2">
                            {{ $actions }}
                        </div>
                    @endisset
                    {{ $slot }}
                </main>

                <!-- Admin Footer -->
                <footer class="mt-auto border-t border-slate-200/70 bg-white/60 px-4 py-4 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
                    <span>&copy; {{ date('Y') }} Panel Pengelola Alumni &middot; Fakultas Sains dan Teknologi UIN Raden Intan Lampung</span>
                </footer>
            </div>
        </div>

        <!-- Animated Logout Overlay -->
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
                    <img src="{{ $adminUser->avatar_url }}" alt="{{ $adminUser->name }}" class="h-20 w-20 rounded-full object-cover ring-4 ring-cyan-400/30 shadow-2xl animate-pulse">
                    <div class="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full bg-rose-500 ring-2 ring-white text-xs">
                        👋
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-white">Keluar dari Panel Admin</h3>
                    <p class="text-xs text-cyan-200 mt-1">Mengakhiri sesi administrator dengan aman...</p>
                </div>
                <div class="flex items-center gap-2 text-xs font-semibold text-white/70">
                    <svg class="animate-spin h-4 w-4 text-cyan-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Mengamankan data sesi...</span>
                </div>
            </div>
        </div>

        <!-- Backdrop Mobile untuk Modal Notifikasi Admin -->
        <div
            x-show="showNotifModal"
            x-cloak
            style="display: none;"
            x-transition:enter="transition-opacity ease-linear duration-150"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="showNotifModal = false"
            class="fixed inset-0 z-[55] bg-slate-900/40 backdrop-blur-xs lg:hidden"
        ></div>

        <!-- Flyout Popover Notifikasi Sistem Admin -->
        <div
            x-show="showNotifModal"
            x-cloak
            style="display: none;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-3 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-95"
            @keydown.escape.window="showNotifModal = false"
            @click.outside="showNotifModal = false"
            class="fixed z-[60] bottom-4 left-3 right-3 sm:left-6 sm:right-6 lg:right-auto lg:bottom-6 lg:left-76 w-auto lg:w-96 rounded-3xl bg-white shadow-2xl ring-1 ring-slate-900/10 overflow-hidden border border-slate-100"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-blue-50/80 via-white to-slate-50/50">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#006CFF] text-white shadow-sm shadow-blue-500/20">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900 leading-tight">Notifikasi Sistem</h4>
                        <p class="text-[11px] text-slate-500">Pembaruan penting untuk panel admin</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if ($adminNotifCount > 0)
                        <span class="rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-extrabold text-[#006CFF]">
                            {{ $adminNotifCount }} Baru
                        </span>
                    @endif
                    <button
                        type="button"
                        @click="showNotifModal = false"
                        class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition cursor-pointer"
                        aria-label="Tutup Notifikasi"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Notification List -->
            <div class="max-h-80 overflow-y-auto divide-y divide-slate-100 p-2 space-y-1">
                @forelse ($adminNotifications as $notif)
                    <div class="p-3 rounded-2xl transition hover:bg-slate-50/80 group">
                        <div class="flex items-start gap-3">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#006CFF] mt-0.5 group-hover:bg-[#006CFF] group-hover:text-white transition">
                                @if ($notif->type === 'job' || str_contains(strtolower($notif->title), 'lowongan'))
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                @elseif ($notif->type === 'event' || str_contains(strtolower($notif->title), 'kegiatan') || str_contains(strtolower($notif->title), 'agenda'))
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                @else
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-slate-800 truncate group-hover:text-[#006CFF] transition">{{ $notif->title }}</p>
                                    <span class="text-[10px] font-medium text-slate-400 shrink-0">
                                        {{ ($notif->published_at ?? $notif->created_at)?->diffForHumans() ?? 'Baru saja' }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 px-4 text-center">
                        <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        </div>
                        <p class="mt-2 text-xs font-semibold text-slate-700">Belum ada notifikasi baru</p>
                        <p class="text-[11px] text-slate-400">Pemberitahuan sistem akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Modal Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between text-xs text-slate-500">
                <span class="flex items-center gap-1.5 font-medium text-slate-500">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Notifikasi Sistem Terkini
                </span>
                <button
                    type="button"
                    @click="showNotifModal = false"
                    class="font-bold text-[#006CFF] hover:text-blue-700 transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>

    </body>
</html>
