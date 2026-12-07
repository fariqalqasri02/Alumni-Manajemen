<x-admin-layout title="Overview Dashboard Admin">
    <x-slot name="actions">
        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.reports.excel') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200/80 transition-all shadow-2xs group"
                title="Unduh Data Laporan Format Excel"
            >
                <svg class="h-4 w-4 text-emerald-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export Excel</span>
            </a>
            <a
                href="{{ route('admin.reports.pdf') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition-all shadow-sm shadow-rose-600/20 group"
                title="Unduh Ringkasan Laporan Format PDF"
            >
                <svg class="h-4 w-4 text-white group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export PDF</span>
            </a>
        </div>
    </x-slot>

    @php
        $statusClass = function (?string $status): string {
            return match (strtolower((string) $status)) {
                'approved', 'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                'pending', 'menunggu', 'diproses', 'registered' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                'rejected', 'cancelled', 'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                default => 'bg-slate-50 text-slate-700 border-slate-200',
            };
        };

        $statusDot = function (?string $status): string {
            return match (strtolower((string) $status)) {
                'approved', 'selesai' => 'bg-emerald-500',
                'pending', 'menunggu', 'diproses', 'registered' => 'bg-amber-500 animate-pulse',
                'rejected', 'cancelled', 'dibatalkan' => 'bg-rose-500',
                default => 'bg-slate-400',
            };
        };
    @endphp

    <!-- Executive Greeting & Quick Action Hero Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#012555] via-[#02377c] to-[#0050C7] text-white p-6 sm:p-8 shadow-xl shadow-blue-950/20 border border-white/10">
        <!-- Ambient Background Glows -->
        <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-blue-600/30 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-cyan-200 font-bold border border-white/20">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Sistem Beroperasi Optimal
                    </span>
                    <span class="text-white/60 font-medium hidden sm:inline">&bull;</span>
                    <span class="text-blue-100 font-medium hidden sm:inline">Fakultas Sains & Teknologi UIN Raden Intan Lampung</span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                        Selamat Datang di Command Center, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="mt-1.5 text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                        Kelola data alumni, publikasi lowongan karir, agenda kegiatan terverifikasi, dan analisis respon tracer study secara terpadu.
                    </p>
                </div>
            </div>

            <!-- Quick Action Shortcut Buttons -->
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 shrink-0">
                <a
                    href="{{ route('admin.jobs.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-[#0050C7] hover:bg-blue-50 text-xs sm:text-sm font-bold shadow-lg shadow-black/10 transition-all hover:scale-105 active:scale-95 group"
                >
                    <svg class="h-4 w-4 text-[#0050C7] group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>+ Lowongan Baru</span>
                </a>
                <a
                    href="{{ route('admin.events.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white/15 hover:bg-white/25 text-white text-xs sm:text-sm font-bold border border-white/20 transition-all hover:scale-105 active:scale-95"
                >
                    <svg class="h-4 w-4 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>+ Agenda Baru</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Modern KPI Cards with Dedicated Rich Icons -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- 1. Alumni Terdaftar -->
        <a
            href="{{ route('admin.users.index') }}"
            class="group relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg hover:shadow-blue-500/10 cursor-pointer flex flex-col justify-between"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20 group-hover:scale-110 transition-transform">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-[#006CFF] text-[10px] font-extrabold border border-blue-100 uppercase tracking-wider">
                    Alumni
                </span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Alumni Terdaftar</p>
                <div class="mt-1 flex items-baseline gap-2">
                    <p class="text-3xl font-extrabold text-slate-900">{{ number_format($stats['users']) }}</p>
                    <span class="text-xs font-semibold text-slate-400">lulusan</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-xs text-blue-600 font-medium">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $adminMetrics[0]['meta'] }}</span>
                </div>
            </div>
        </a>

        <!-- 2. Lowongan Aktif -->
        <a
            href="{{ route('admin.jobs.index') }}"
            class="group relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-amber-300 hover:shadow-lg hover:shadow-amber-500/10 cursor-pointer flex flex-col justify-between"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-500/20 group-hover:scale-110 transition-transform">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-extrabold border border-amber-200/80 uppercase tracking-wider">
                    Loker
                </span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Lowongan Aktif</p>
                <div class="mt-1 flex items-baseline gap-2">
                    <p class="text-3xl font-extrabold text-slate-900">{{ $adminMetrics[1]['value'] }}</p>
                    <span class="text-xs font-semibold text-slate-400">posisi</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-xs text-amber-700 font-medium">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $adminMetrics[1]['meta'] }}</span>
                </div>
            </div>
        </a>

        <!-- 3. Pendaftaran Kegiatan -->
        <a
            href="{{ route('admin.events.index') }}"
            class="group relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-lg hover:shadow-emerald-500/10 cursor-pointer flex flex-col justify-between"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-500/20 group-hover:scale-110 transition-transform">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold border border-emerald-200/80 uppercase tracking-wider">
                    Agenda
                </span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pendaftaran Kegiatan</p>
                <div class="mt-1 flex items-baseline gap-2">
                    <p class="text-3xl font-extrabold text-slate-900">{{ $adminMetrics[2]['value'] }}</p>
                    <span class="text-xs font-semibold text-slate-400">peserta</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-xs text-emerald-700 font-medium">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $adminMetrics[2]['meta'] }}</span>
                </div>
            </div>
        </a>

        <!-- 4. Tracer Study & Notifikasi -->
        <a
            href="{{ route('admin.tracer-studies.index') }}"
            class="group relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-500/10 cursor-pointer flex flex-col justify-between"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20 group-hover:scale-110 transition-transform">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-extrabold border border-indigo-200/80 uppercase tracking-wider">
                    Survei
                </span>
            </div>
            <div class="mt-4">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tracer Study Masuk</p>
                <div class="mt-1 flex items-baseline gap-2">
                    <p class="text-3xl font-extrabold text-slate-900">{{ number_format($stats['tracer']) }}</p>
                    <span class="text-xs font-semibold text-slate-400">responden</span>
                </div>
                <div class="mt-2.5 flex items-center gap-1.5 text-xs text-indigo-600 font-medium">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $tracerChartData['total'] }} data terverifikasi</span>
                </div>
            </div>
        </a>
    </section>

    <!-- Main Content Section: Aktivitas Pendaftaran & Tracer Study -->
    <section class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr] items-start">
        <!-- Left: Tabel Pendaftaran Kegiatan Terbaru -->
        <div class="rounded-3xl border border-slate-200/80 bg-white shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Aktivitas Pendaftaran Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Partisipasi alumni pada seminar, workshop, dan agenda karir</p>
                    </div>
                </div>
                <a
                    href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold text-[#006CFF] bg-blue-50 hover:bg-[#006CFF] hover:text-white transition group self-start sm:self-auto cursor-pointer"
                >
                    <span>Laporan Lengkap</span>
                    <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto hidden md:block">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="px-5 py-3.5">Alumni</th>
                            <th class="px-5 py-3.5">Kegiatan</th>
                            <th class="px-5 py-3.5">Waktu Daftar</th>
                            <th class="px-5 py-3.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($latestRegistrations as $registration)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img
                                            src="{{ $registration->user?->avatar_url }}"
                                            alt="{{ $registration->user?->name ?? 'User' }}"
                                            class="h-8 w-8 rounded-full object-cover ring-2 ring-slate-100 shrink-0"
                                        >
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $registration->user?->name ?? 'Alumni tidak tersedia' }}</p>
                                            <p class="text-[11px] text-slate-400 truncate">{{ $registration->user?->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 text-xs sm:text-sm truncate max-w-xs">{{ $registration->event?->title ?? 'Kegiatan tidak tersedia' }}</p>
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                            {{ $registration->event?->event_type ?? 'Agenda' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                    <div class="font-medium text-slate-700">
                                        {{ optional($registration->registered_at)->format('d M Y, H:i') ?? '-' }}
                                    </div>
                                    <span class="text-[10px] text-slate-400">
                                        {{ optional($registration->registered_at)->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $statusClass($registration->status) }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $statusDot($registration->status) }}"></span>
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <p class="mt-2 text-sm font-bold text-slate-700">Belum Ada Pendaftaran</p>
                                    <p class="text-xs text-slate-400">Pendaftaran kegiatan dari alumni akan tampil otomatis di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card List: Pendaftaran Terbaru -->
            <div class="p-4 space-y-3 md:hidden">
                @forelse ($latestRegistrations as $registration)
                    <div class="p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img
                                    src="{{ $registration->user?->avatar_url }}"
                                    alt="{{ $registration->user?->name ?? 'User' }}"
                                    class="h-8 w-8 rounded-full object-cover ring-2 ring-slate-100 shrink-0"
                                >
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 text-xs truncate">{{ $registration->user?->name ?? 'Alumni tidak tersedia' }}</p>
                                    <p class="text-[11px] text-slate-400 truncate">{{ $registration->user?->email }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusClass($registration->status) }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $statusDot($registration->status) }}"></span>
                                {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/60 flex items-center justify-between gap-2 text-xs">
                            <p class="font-semibold text-slate-800 truncate">{{ $registration->event?->title ?? 'Kegiatan tidak tersedia' }}</p>
                            <span class="text-[10px] text-slate-400 shrink-0">{{ optional($registration->registered_at)->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <p class="text-sm font-bold text-slate-700">Belum Ada Pendaftaran</p>
                        <p class="text-xs text-slate-400">Pendaftaran kegiatan dari alumni akan tampil otomatis di sini.</p>
                    </div>
                @endforelse
            </div>

            <div class="p-3.5 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 font-medium">
                <span>Menampilkan {{ $latestRegistrations->count() }} pendaftaran terakhir</span>
                <a href="{{ route('admin.events.index') }}" class="font-bold text-[#006CFF] hover:underline">Kelola Agenda Kegiatan &rarr;</a>
            </div>
        </div>

        <!-- Right: Tracer Study Overview Chart & Breakdown -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Tracer Study Status</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Distribusi karir dan serapan lulusan</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-extrabold text-[#006CFF] border border-blue-100 shrink-0">
                        {{ $tracerChartData['total'] }} Respons
                    </span>
                </div>

                @if ($tracerStats->isNotEmpty())
                    <div class="mt-5 relative h-56 flex items-center justify-center">
                        <canvas id="adminTracerChart"></canvas>
                    </div>

                    <!-- Breakdown Badges -->
                    <div class="mt-5 space-y-2 pt-4 border-t border-slate-100">
                        @php
                            $colors = ['#006CFF', '#0284C7', '#38BDF8', '#818CF8', '#10B981'];
                            $i = 0;
                        @endphp
                        @foreach ($tracerStats as $status => $count)
                            @php
                                $percent = $tracerChartData['total'] > 0 ? round(($count / $tracerChartData['total']) * 100) : 0;
                                $color = $colors[$i % count($colors)];
                                $i++;
                            @endphp
                            <div class="flex items-center justify-between text-xs p-2 rounded-xl bg-slate-50 hover:bg-slate-100/70 transition">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="h-2.5 w-2.5 rounded-full shrink-0" style="background-color: {{ $color }};"></span>
                                    <span class="font-bold text-slate-700 truncate">{{ str($status)->replace('_', ' ')->title() }}</span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="font-extrabold text-slate-900">{{ $count }}</span>
                                    <span class="text-[10px] font-bold text-slate-400">({{ $percent }}%)</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-14 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <p class="mt-2 text-sm font-bold text-slate-700">Belum Ada Data Tracer</p>
                        <p class="text-xs text-slate-400">Data kuesioner tracer study dari alumni akan terpetakan di sini.</p>
                    </div>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                <span>Akreditasi & Evaluasi Prodi</span>
                <a href="{{ route('admin.tracer-studies.index') }}" class="font-bold text-[#006CFF] hover:underline">Kelola Tracer Study &rarr;</a>
            </div>
        </div>
    </section>

    <!-- 3 Kolom Seimbang: Konten Lowongan, Alumni Terbaru, Kinerja Kegiatan -->
    <section class="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-stretch">
        <!-- 1. Kolom Konten Terbaru (Lowongan) -->
        <div class="rounded-3xl border border-slate-200/80 bg-white shadow-xs flex flex-col justify-between">
            <div class="p-5 flex flex-col flex-1">
                <div class="flex items-center justify-between gap-3 pb-3.5 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm font-bold text-slate-900 leading-tight truncate">Konten Lowongan</h2>
                            <p class="text-[11px] text-slate-400 truncate">Pembaruan bursa karir terkini</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('admin.jobs.index') }}"
                        class="shrink-0 whitespace-nowrap inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-xs font-bold text-[#006CFF] bg-blue-50 hover:bg-[#006CFF] hover:text-white transition group cursor-pointer"
                        title="Buka Manajemen Lowongan"
                    >
                        <span>Kelola</span>
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="flex-1 space-y-3">
                    @forelse ($recentJobs->take(4) as $job)
                        <div class="p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-blue-300 hover:shadow-xs transition duration-150 group">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-900 truncate group-hover:text-[#006CFF] transition">{{ $job->title }}</p>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5 truncate">{{ $job->company }} &middot; {{ $job->location }}</p>
                                </div>
                                <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $job->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60' }}">
                                    {{ $job->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                            <p class="mt-2 text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit($job->description, 95) }}
                            </p>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-slate-700">Belum ada lowongan</p>
                            <p class="text-[11px] text-slate-400">Lowongan yang dibuat akan tampil di sini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                    <span>Total {{ $stats['jobs'] }} lowongan aktif</span>
                    <a href="{{ route('admin.jobs.create') }}" class="font-bold text-[#006CFF] hover:underline">+ Buat Loker</a>
                </div>
            </div>
        </div>

        <!-- 2. Kolom Alumni Terbaru -->
        <div class="rounded-3xl border border-slate-200/80 bg-white shadow-xs flex flex-col justify-between">
            <div class="p-5 flex flex-col flex-1">
                <div class="flex items-center justify-between gap-3 pb-3.5 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700 ring-1 ring-cyan-500/20">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm font-bold text-slate-900 leading-tight truncate">Alumni Terbaru</h2>
                            <p class="text-[11px] text-slate-400 truncate">Akun pengguna baru bergabung</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="shrink-0 whitespace-nowrap inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-xs font-bold text-cyan-700 bg-cyan-50 hover:bg-cyan-700 hover:text-white transition group cursor-pointer"
                        title="Buka Manajemen Akun User"
                    >
                        <span>Kelola</span>
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="flex-1 space-y-3">
                    @forelse ($latestUsers->take(4) as $latestUser)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-cyan-300 hover:shadow-xs transition duration-150 group">
                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                <img
                                    src="{{ $latestUser->avatar_url }}"
                                    alt="{{ $latestUser->name }}"
                                    class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-slate-200 group-hover:ring-cyan-400 transition"
                                >
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-900 truncate group-hover:text-cyan-700 transition">{{ $latestUser->name }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">{{ $latestUser->email }}</p>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-400 mt-0.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        {{ $latestUser->created_at?->diffForHumans() ?? 'Baru saja' }}
                                    </span>
                                </div>
                            </div>
                            <span class="shrink-0 px-2 py-0.5 rounded-md text-[9px] font-extrabold uppercase tracking-wider {{ $latestUser->role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-200/60' : 'bg-cyan-50 text-cyan-700 border border-cyan-200/60' }}">
                                {{ $latestUser->role === 'admin' ? 'Admin' : 'Alumni' }}
                            </span>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-slate-700">Belum ada alumni</p>
                            <p class="text-[11px] text-slate-400">Alumni baru akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                    <span>Total {{ $stats['users'] }} akun alumni</span>
                    <a href="{{ route('admin.users.index') }}" class="font-bold text-cyan-700 hover:underline">Kelola Hak Akses &rarr;</a>
                </div>
            </div>
        </div>

        <!-- 3. Kolom Kinerja Kegiatan -->
        <div class="rounded-3xl border border-slate-200/80 bg-white shadow-xs flex flex-col justify-between">
            <div class="p-5 flex flex-col flex-1">
                <div class="flex items-center justify-between gap-3 pb-3.5 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700 ring-1 ring-amber-500/20">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm font-bold text-slate-900 leading-tight truncate">Kinerja Agenda</h2>
                            <p class="text-[11px] text-slate-400 truncate">Partisipasi alumni tertinggi</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('admin.events.index') }}"
                        class="shrink-0 whitespace-nowrap inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-xs font-bold text-amber-700 bg-amber-50 hover:bg-amber-700 hover:text-white transition group cursor-pointer"
                        title="Buka Manajemen Kegiatan & Agenda"
                    >
                        <span>Kelola</span>
                        <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="flex-1 space-y-3">
                    @forelse ($eventPerformance->take(4) as $event)
                        <div class="p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-amber-300 hover:shadow-xs transition duration-150 group">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-amber-700 transition">{{ $event->title }}</p>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-slate-500 mt-1 uppercase tracking-wider">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        {{ $event->event_type ?? 'Agenda' }}
                                    </span>
                                </div>
                                <div class="shrink-0 flex items-center gap-1 px-2.5 py-1 rounded-xl bg-blue-50 text-[#006CFF] border border-blue-100 font-extrabold text-xs shadow-2xs">
                                    <svg class="h-3.5 w-3.5 text-[#006CFF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    <span>{{ $event->registrations_count }}</span>
                                    <span class="text-[10px] font-medium text-slate-500">pendaftar</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-slate-700">Belum ada agenda</p>
                            <p class="text-[11px] text-slate-400">Kegiatan baru akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                    <span>Total {{ $stats['events'] }} agenda terlaksana</span>
                    <a href="{{ route('admin.events.create') }}" class="font-bold text-amber-700 hover:underline">+ Buat Agenda</a>
                </div>
            </div>
        </div>
    </section>

    @if ($tracerStats->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const adminTracerChartData = @json($tracerChartData);
                const adminTracerCanvas = document.getElementById('adminTracerChart');

                if (adminTracerCanvas) {
                    new Chart(adminTracerCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: adminTracerChartData.labels,
                            datasets: [{
                                data: adminTracerChartData.values,
                                backgroundColor: ['#006CFF', '#0284C7', '#38BDF8', '#818CF8', '#10B981'],
                                borderWidth: 3,
                                borderColor: '#ffffff',
                                hoverOffset: 4,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false,
                                },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleFont: { size: 12, weight: 'bold' },
                                    bodyFont: { size: 12 },
                                    padding: 10,
                                    cornerRadius: 10,
                                }
                            },
                            cutout: '72%',
                        },
                    });
                }
            });
        </script>
    @endif
</x-admin-layout>
