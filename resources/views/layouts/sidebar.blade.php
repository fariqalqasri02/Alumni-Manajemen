@php
    $facultyLogo = asset('assets/logo uinril.png');
    $user = Auth::user();
    $avatarUrl = $user->avatar_url;
    $sidebarNotifications = \App\Models\SystemNotification::query()
        ->where(function ($query) use ($user) {
            $query->whereNull('user_id')->orWhere('user_id', $user->id);
        })
        ->latest('published_at')
        ->latest('created_at')
        ->take(5)
        ->get();
    $notifCount = \App\Models\SystemNotification::query()
        ->where(function ($query) use ($user) {
            $query->whereNull('user_id')->orWhere('user_id', $user->id);
        })
        ->count();
@endphp

<!-- Desktop Collapsible Sidebar -->
<aside
    class="hidden md:flex flex-col shrink-0 sticky top-0 h-screen bg-gradient-to-b from-[#004bb8] via-[#005cd8] to-[#003c9b] text-white shadow-xl shadow-blue-950/20 transition-[width] duration-200 z-30 select-none overflow-y-auto overflow-x-hidden border-r border-blue-600/30"
    :class="collapsed ? 'sidebar-is-collapsed' : ''"
>
    <!-- Sidebar Header (Logo + Chevron Toggle) -->
    <div class="sidebar-header h-16 flex items-center justify-between px-3.5 border-b border-white/15 shrink-0">
        <!-- Brand Link (Expanded State) -->
        <a href="{{ route('dashboard') }}" class="sidebar-expanded-only flex items-center gap-2.5 min-w-0">
            <img src="{{ $facultyLogo }}" alt="Logo UIN RIL" class="h-8 w-8 object-contain shrink-0 drop-shadow">
            <div class="truncate">
                <span class="block text-sm font-extrabold text-white tracking-tight leading-tight">Portal Alumni</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-cyan-200">FST UIN RIL</span>
            </div>
        </a>

        <!-- Chevron Right Button (When Collapsed) -->
        <div class="sidebar-collapsed-only items-center justify-center">
            <button
                type="button"
                @click="toggleCollapse()"
                title="Buka Sidebar (Chevron Right)"
                class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white transition-all duration-150 cursor-pointer shadow-sm hover:scale-105 active:scale-95"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Chevron Left Button (When Expanded) -->
        <button
            type="button"
            @click="toggleCollapse()"
            title="Tutup Sidebar (Chevron Left)"
            class="sidebar-expanded-only flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 text-white transition-all duration-150 cursor-pointer hover:scale-105 active:scale-95"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    <!-- Navigation Menu Items -->
    <nav class="flex-1 p-3 space-y-1.5 overflow-y-auto overflow-x-hidden">
        <!-- 1. Dashboard -->
        <a
            href="{{ route('dashboard') }}"
            title="Dashboard Alumni"
            class="sidebar-nav-link group flex items-center px-3.5 py-2.5 gap-3 rounded-2xl text-xs sm:text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-white text-[#0056D2] font-bold shadow-md shadow-blue-950/20' : 'text-blue-100 hover:text-white hover:bg-white/15' }}"
        >
            <svg class="h-5 w-5 shrink-0 transition-transform duration-150 group-hover:scale-110 {{ request()->routeIs('dashboard') ? 'text-[#0056D2]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="sidebar-label truncate">Dashboard</span>
        </a>

        <!-- 2. Lowongan (Jobs) -->
        <a
            href="{{ route('jobs.index') }}"
            title="Lowongan Kerja"
            class="sidebar-nav-link group flex items-center px-3.5 py-2.5 gap-3 rounded-2xl text-xs sm:text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('jobs.*') ? 'bg-white text-[#0056D2] font-bold shadow-md shadow-blue-950/20' : 'text-blue-100 hover:text-white hover:bg-white/15' }}"
        >
            <svg class="h-5 w-5 shrink-0 transition-transform duration-150 group-hover:scale-110 {{ request()->routeIs('jobs.*') ? 'text-[#0056D2]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="sidebar-label truncate">Lowongan</span>
        </a>

        <!-- 3. Kegiatan (Events) -->
        <a
            href="{{ route('events.index') }}"
            title="Agenda Kegiatan"
            class="sidebar-nav-link group flex items-center px-3.5 py-2.5 gap-3 rounded-2xl text-xs sm:text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('events.*') ? 'bg-white text-[#0056D2] font-bold shadow-md shadow-blue-950/20' : 'text-blue-100 hover:text-white hover:bg-white/15' }}"
        >
            <svg class="h-5 w-5 shrink-0 transition-transform duration-150 group-hover:scale-110 {{ request()->routeIs('events.*') ? 'text-[#0056D2]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="sidebar-label truncate">Kegiatan</span>
        </a>

        <!-- 4. Tracer Study -->
        <a
            href="{{ route('tracer-studies.index') }}"
            title="Tracer Study"
            class="sidebar-nav-link group flex items-center px-3.5 py-2.5 gap-3 rounded-2xl text-xs sm:text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('tracer-studies.*') ? 'bg-white text-[#0056D2] font-bold shadow-md shadow-blue-950/20' : 'text-blue-100 hover:text-white hover:bg-white/15' }}"
        >
            <svg class="h-5 w-5 shrink-0 transition-transform duration-150 group-hover:scale-110 {{ request()->routeIs('tracer-studies.*') ? 'text-[#0056D2]' : 'text-blue-200 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="sidebar-label truncate">Tracer Study</span>
        </a>
    </nav>

    <!-- Bottom Section: Profil + Notifikasi Bersandingan + Logout Button -->
    <div class="border-t border-white/15 p-3 space-y-2 shrink-0">
        <!-- 1. Expanded Mode: Profil & Notifikasi Side-by-Side (Bersandingan) -->
        <div class="sidebar-expanded-only flex items-center justify-between gap-2 p-1.5 rounded-2xl bg-white/5 border border-white/10 hover:border-white/20 transition-all">
            <!-- Profil (Avatar + Nama) -->
            <a
                href="{{ route('profile.edit') }}"
                title="Profil Saya (Klik untuk membuka profil)"
                class="flex items-center gap-2.5 min-w-0 flex-1 p-1 rounded-xl hover:bg-white/10 transition group cursor-pointer"
            >
                <img
                    src="{{ $avatarUrl }}"
                    alt="{{ $user->name }}"
                    class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-white/30 group-hover:ring-white group-hover:scale-105 transition shadow-sm"
                >
                <div class="min-w-0 flex-1 truncate text-left">
                    <p class="truncate text-xs font-bold text-white leading-tight">{{ $user->name }}</p>
                    <p class="truncate text-[10px] text-cyan-200">Alumni &middot; Profil &rarr;</p>
                </div>
            </a>

            <!-- Tombol Notifikasi di Samping Profil -->
            <button
                type="button"
                @click="showNotifModal = !showNotifModal"
                title="Notifikasi Sistem ({{ $notifCount }} notifikasi)"
                class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white transition-all duration-150 shadow-xs hover:scale-105 active:scale-95 cursor-pointer focus:outline-none"
                :class="showNotifModal ? 'bg-white text-[#004bb8]' : ''"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if ($notifCount > 0)
                    <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-extrabold text-white ring-2 ring-[#004bb8] shadow-sm animate-pulse">
                        {{ $notifCount > 9 ? '9+' : $notifCount }}
                    </span>
                @endif
            </button>
        </div>

        <!-- 2. Collapsed Mode: Avatar Profil & Tombol Notifikasi Disusun Rapi Vertikal -->
        <div class="sidebar-collapsed-only flex-col items-center gap-2">
            <!-- Profil Avatar -->
            <a
                href="{{ route('profile.edit') }}"
                title="Profil Saya ({{ $user->name }})"
                class="flex h-10 w-10 items-center justify-center rounded-full hover:scale-105 transition cursor-pointer"
            >
                <img
                    src="{{ $avatarUrl }}"
                    alt="{{ $user->name }}"
                    class="h-10 w-10 rounded-full object-cover ring-2 ring-white/30 hover:ring-white shadow-sm"
                >
            </a>

            <!-- Tombol Notifikasi -->
            <button
                type="button"
                @click="showNotifModal = !showNotifModal"
                title="Notifikasi Sistem ({{ $notifCount }} notifikasi)"
                class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white transition-all hover:scale-105 active:scale-95 cursor-pointer focus:outline-none"
                :class="showNotifModal ? 'bg-white text-[#004bb8]' : ''"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if ($notifCount > 0)
                    <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-extrabold text-white ring-2 ring-[#004bb8] shadow-sm animate-pulse">
                        {{ $notifCount > 9 ? '9+' : $notifCount }}
                    </span>
                @endif
            </button>
        </div>

        <!-- 3. Logout Button -->
        <form method="POST" action="{{ route('logout') }}" class="w-full" @submit.prevent="isLoggingOut = true; setTimeout(() => $el.submit(), 600)">
            @csrf
            <button
                type="submit"
                title="Keluar / Logout"
                class="sidebar-footer-link group flex w-full items-center gap-3 px-3 rounded-2xl p-2.5 text-xs font-semibold text-rose-100 hover:bg-rose-500/25 hover:text-white transition-colors duration-150 cursor-pointer"
            >
                <svg class="h-5 w-5 shrink-0 text-rose-200 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="sidebar-label truncate font-bold">Logout</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Off-Canvas Drawer (Screens < md) -->
<div
    x-show="mobileOpen"
    x-cloak
    style="display: none;"
    class="fixed inset-0 z-50 flex md:hidden"
    aria-modal="true"
>
    <!-- Backdrop -->
    <div
        x-show="mobileOpen"
        x-transition:enter="transition-opacity ease-linear duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileOpen = false"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"
    ></div>

    <!-- Off-canvas Panel -->
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-in-out duration-200 transform"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="relative flex w-full max-w-xs flex-1 flex-col bg-gradient-to-b from-[#004bb8] via-[#005cd8] to-[#003c9b] text-white p-4 shadow-2xl"
    >
        <div class="flex items-center justify-between pb-4 border-b border-white/15">
            <div class="flex items-center gap-3">
                <img src="{{ $facultyLogo }}" alt="Logo UIN RIL" class="h-8 w-8 object-contain">
                <div>
                    <span class="block text-sm font-extrabold text-white">Portal Alumni</span>
                    <span class="text-[10px] font-bold text-cyan-200">FST UIN RIL</span>
                </div>
            </div>
            <button
                type="button"
                @click="mobileOpen = false"
                class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-white"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 py-4 space-y-1.5 overflow-y-auto">
            <a href="{{ route('dashboard') }}" @click="mobileOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-white text-[#0056D2] font-bold' : 'text-blue-100 hover:bg-white/15' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('jobs.index') }}" @click="mobileOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('jobs.*') ? 'bg-white text-[#0056D2] font-bold' : 'text-blue-100 hover:bg-white/15' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Lowongan</span>
            </a>
            <a href="{{ route('events.index') }}" @click="mobileOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('events.*') ? 'bg-white text-[#0056D2] font-bold' : 'text-blue-100 hover:bg-white/15' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Kegiatan</span>
            </a>
            <a href="{{ route('tracer-studies.index') }}" @click="mobileOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold {{ request()->routeIs('tracer-studies.*') ? 'bg-white text-[#0056D2] font-bold' : 'text-blue-100 hover:bg-white/15' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Tracer Study</span>
            </a>
        </nav>

        <div class="border-t border-white/15 pt-3 space-y-2">
            <!-- Profil dan Notifikasi Bersandingan di Mobile Drawer -->
            <div class="flex items-center justify-between gap-2 p-1.5 rounded-2xl bg-white/5 border border-white/10">
                <a
                    href="{{ route('profile.edit') }}"
                    @click="mobileOpen = false"
                    title="Profil Saya"
                    class="flex items-center gap-2.5 min-w-0 flex-1 p-1 rounded-xl hover:bg-white/10 transition group"
                >
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-white/30">
                    <div class="min-w-0 flex-1 truncate text-left">
                        <p class="truncate text-xs font-bold text-white leading-tight">{{ $user->name }}</p>
                        <p class="truncate text-[10px] text-cyan-200">Lihat Profil &rarr;</p>
                    </div>
                </a>

                <button
                    type="button"
                    @click="mobileOpen = false; showNotifModal = true"
                    title="Notifikasi Sistem ({{ $notifCount }} notifikasi)"
                    class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 hover:bg-white/25 text-white transition shadow-xs cursor-pointer focus:outline-none"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if ($notifCount > 0)
                        <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-extrabold text-white ring-2 ring-[#004bb8] shadow-sm animate-pulse">
                            {{ $notifCount > 9 ? '9+' : $notifCount }}
                        </span>
                    @endif
                </button>
            </div>

            <!-- Logout di Mobile Drawer -->
            <form method="POST" action="{{ route('logout') }}" @submit.prevent="mobileOpen = false; isLoggingOut = true; setTimeout(() => $el.submit(), 600)">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 p-2.5 rounded-2xl text-xs font-bold text-rose-100 hover:bg-rose-500/25 hover:text-white transition cursor-pointer">
                    <svg class="h-5 w-5 text-rose-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Backdrop Mobile untuk Modal Notifikasi -->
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
    class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs md:hidden"
></div>

<!-- Flyout Popover Notifikasi Sistem -->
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
    class="fixed z-50 bottom-4 left-4 right-4 sm:left-6 sm:right-6 md:right-auto md:bottom-6 w-auto md:w-96 rounded-3xl bg-white shadow-2xl ring-1 ring-slate-900/10 overflow-hidden border border-slate-100"
    :class="collapsed ? 'md:left-24' : 'md:left-72'"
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
                <p class="text-[11px] text-slate-500">Pembaruan penting untuk akun Anda</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if ($notifCount > 0)
                <span class="rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-extrabold text-[#006CFF]">
                    {{ $notifCount }} Baru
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
        @forelse ($sidebarNotifications as $notif)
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
                <p class="text-[11px] text-slate-400">Pemberitahuan lowongan atau kegiatan akan muncul di sini.</p>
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

