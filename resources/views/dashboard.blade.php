<x-app-layout>
    <div class="py-6 md:py-8">
        <div class="shell-container space-y-6">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-800 shadow-sm flex items-center gap-3">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-white text-xs">✓</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Sapaan Alumni (Gambar 2 disederhanakan hanya Teks Halo, Nama Alumni) -->
            <div class="pt-2 pb-1 dashboard-welcome-anim">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Halo, {{ $user->name }}! 👋</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500 font-medium">Selamat datang di Portal Alumni Fakultas Sains dan Teknologi.</p>
            </div>

            <!-- Informasi Jumlah Alumni yang Sudah Bekerja -->
            <section class="gojek-card bg-gradient-to-r from-blue-50/70 via-white to-sky-50/40 border border-blue-100/80 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div class="flex items-start sm:items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#006CFF] to-blue-600 text-white shadow-lg shadow-blue-500/25">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Jumlah Alumni yang Sudah Bekerja</h2>
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Terverifikasi
                                </span>
                            </div>
                            <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-xl leading-relaxed">
                                Alumni Fakultas Sains dan Teknologi UIN Raden Intan Lampung yang telah terserap di dunia kerja, industri profesional, dan instansi mitra.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-start gap-3 w-full sm:w-auto shrink-0 bg-white px-4 sm:px-5 py-3.5 rounded-2xl border border-blue-100 shadow-xs">
                        <div class="text-left sm:text-right w-full sm:w-auto">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Bekerja</p>
                            <p class="text-2xl sm:text-3xl font-black text-[#006CFF] tracking-tight leading-tight">
                                {{ number_format($workingAlumniCount) }}
                                <span class="text-xs sm:text-sm font-bold text-slate-600">Alumni</span>
                            </p>
                            @if ($totalAlumni > 0)
                                <p class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $workingPercentage }}% dari total alumni</p>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <!-- Akses Cepat Layanan Alumni (Khususnya nyaman di Mobile) -->
            <section class="grid grid-cols-4 gap-2 sm:gap-4">
                <a href="{{ route('jobs.index') }}" class="gojek-service-item bg-white border border-slate-100 shadow-xs py-3 px-1.5 sm:p-4">
                    <span class="gojek-service-icon h-11 w-11 sm:h-14 sm:w-14 bg-blue-50 text-[#006CFF] rounded-2xl">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <span class="gojek-service-label text-[11px] sm:text-xs">Lowongan</span>
                </a>
                <a href="{{ route('events.index') }}" class="gojek-service-item bg-white border border-slate-100 shadow-xs py-3 px-1.5 sm:p-4">
                    <span class="gojek-service-icon h-11 w-11 sm:h-14 sm:w-14 bg-amber-50 text-amber-600 rounded-2xl">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <span class="gojek-service-label text-[11px] sm:text-xs">Kegiatan</span>
                </a>
                <a href="{{ route('tracer-studies.index') }}" class="gojek-service-item bg-white border border-slate-100 shadow-xs py-3 px-1.5 sm:p-4">
                    <span class="gojek-service-icon h-11 w-11 sm:h-14 sm:w-14 bg-emerald-50 text-emerald-600 rounded-2xl">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </span>
                    <span class="gojek-service-label text-[11px] sm:text-xs">Isi Tracer</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="gojek-service-item bg-white border border-slate-100 shadow-xs py-3 px-1.5 sm:p-4">
                    <span class="gojek-service-icon h-11 w-11 sm:h-14 sm:w-14 bg-indigo-50 text-indigo-600 rounded-2xl">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </span>
                    <span class="gojek-service-label text-[11px] sm:text-xs">Profil Saya</span>
                </a>
            </section>


            <!-- Recent Jobs & Events Section -->
            <section class="grid gap-6 lg:grid-cols-2">
                <!-- Lowongan Terbaru -->
                <div class="gojek-card">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="section-title">Lowongan Terbaru</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Peluang karier yang dapat langsung Anda lamar.</p>
                        </div>
                        <a href="{{ route('jobs.index') }}" class="text-xs sm:text-sm font-bold text-[#006CFF] hover:underline flex items-center gap-1">
                            <span>Lihat semua</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                    <div class="mt-4 space-y-3">
                        @forelse ($recentJobs as $job)
                            <a href="{{ route('jobs.show', $job) }}" class="dashboard-link-card">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900 hover:text-[#006CFF] transition-colors leading-snug">{{ $job->title }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $job->company }} &middot; {{ $job->location }}</p>
                                    </div>
                                    <span class="shrink-0 whitespace-nowrap rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-[#006CFF] border border-blue-100">
                                        {{ ucfirst($job->employment_type) }}
                                    </span>
                                </div>
                                <p class="mt-2 text-xs sm:text-sm text-slate-600 line-clamp-2">{{ \Illuminate\Support\Str::limit($job->description, 110) }}</p>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500 py-4 text-center">Belum ada lowongan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Kegiatan Karier -->
                <div class="gojek-card">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="section-title">Kegiatan & Agenda</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Agenda terdekat yang bisa Anda ikuti.</p>
                        </div>
                        <a href="{{ route('events.index') }}" class="text-xs sm:text-sm font-bold text-[#006CFF] hover:underline flex items-center gap-1">
                            <span>Lihat semua</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                    <div class="mt-4 space-y-3">
                        @forelse ($recentEvents as $event)
                            <a href="{{ route('events.show', $event) }}" class="dashboard-link-card block space-y-2">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-slate-900 hover:text-[#006CFF] transition-colors leading-snug">{{ $event->title }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5 truncate">📍 {{ $event->location }} &middot; {{ $event->event_type }}</p>
                                    </div>
                                    @if ($event->isOngoing())
                                        <span class="shrink-0 whitespace-nowrap inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Berlangsung
                                        </span>
                                    @else
                                        <span class="shrink-0 whitespace-nowrap rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold text-[#006CFF] border border-blue-200">
                                            Akan Datang
                                        </span>
                                    @endif
                                </div>
                                <div class="rounded-xl bg-blue-50/70 px-2.5 py-1.5 text-[11px] text-blue-900 flex items-start gap-1.5">
                                    <span class="shrink-0">🗓️</span>
                                    <span class="font-semibold leading-snug">Kegiatan ini akan dilakukan pada tanggal {{ $event->start_at->translatedFormat('d F Y') }} pukul {{ $event->start_at->format('H:i') }} WIB</span>
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-1">{{ \Illuminate\Support\Str::limit($event->description, 100) }}</p>
                            </a>
                        @empty
                            <p class="text-sm text-slate-500 py-4 text-center">Belum ada kegiatan aktif.</p>
                        @endforelse
                    </div>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
