<x-admin-layout
    title="Laporan & Evaluasi Sistem"
    subtitle="Monitoring dan analisis data alumni, lowongan, agenda kegiatan, serta evaluasi capaian tracer study FST UIN Raden Intan Lampung."
>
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

    <!-- Top Summary Metrics Grid -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- 1. Alumni -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Alumni</p>
                <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ number_format($reportData['summary']['users']) }}</p>
                <p class="mt-1 text-xs text-blue-600 font-semibold">Pengguna terdaftar</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <!-- 2. Lowongan -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Bursa Lowongan</p>
                <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ number_format($reportData['summary']['jobs']) }}</p>
                <p class="mt-1 text-xs text-amber-600 font-semibold">Tersedia untuk alumni</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- 3. Kegiatan -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Agenda Kegiatan</p>
                <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ number_format($reportData['summary']['events']) }}</p>
                <p class="mt-1 text-xs text-emerald-600 font-semibold">{{ $reportData['summary']['registrations'] }} total peserta</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- 4. Tracer Study -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tracer Study</p>
                <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ number_format($reportData['summary']['tracerStudies']) }}</p>
                <p class="mt-1 text-xs text-indigo-600 font-semibold">Respon survei masuk</p>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
    </section>

    <!-- Visual Charts Section -->
    <section class="grid gap-6 lg:grid-cols-2">
        <!-- 1. Statistik Serapan Tracer Study -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 leading-tight">Distribusi Tracer Study</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Status pekerjaan alumni dari hasil survei</p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 relative h-64">
                    <canvas id="tracerChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 2. Kinerja Partisipasi Kegiatan -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-500/20">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 leading-tight">Partisipasi Kegiatan</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Jumlah pendaftar per agenda kegiatan</p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 relative h-64">
                    <canvas id="eventChart"></canvas>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Items Grid: Lowongan & Tracer Study -->
    <section class="grid gap-6 lg:grid-cols-2">
        <!-- Lowongan Terbaru -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Lowongan Pekerjaan Terbaru</h3>
                    <a href="{{ route('admin.jobs.index') }}" class="text-xs font-bold text-[#006CFF] hover:underline">Kelola &rarr;</a>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse ($reportData['jobs']->take(5) as $job)
                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-blue-300 transition duration-150">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $job->title }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $job->company }} &middot; {{ $job->location }}</p>
                            </div>
                            <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $job->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' : 'bg-amber-50 text-amber-700 border border-amber-200/60' }}">
                                {{ $job->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-6 text-center">Belum ada lowongan terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Tracer Study Terbaru -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Respons Tracer Study Terbaru</h3>
                    <a href="{{ route('admin.tracer-studies.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse ($reportData['tracerStudies']->take(5) as $study)
                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-indigo-300 transition duration-150">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $study->user?->name ?? 'Alumni' }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                    {{ ucfirst(str_replace('_', ' ', $study->employment_status)) }} &middot; {{ $study->company_name ?: 'Mandiri' }}
                                </p>
                            </div>
                            <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                                Bintang {{ $study->relevance_level }}/5
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-6 text-center">Belum ada respons tracer study.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Data Alumni Table -->
    <section class="rounded-3xl border border-slate-200/80 bg-white shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Sampel Data Alumni Terdaftar</h3>
                <p class="text-xs text-slate-400 mt-0.5">10 alumni terakhir yang terdaftar dalam sistem portal alumni FST</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-[#006CFF] hover:underline self-start sm:self-auto">
                Kelola Semua User &rarr;
            </a>
        </div>

        <div class="overflow-x-auto hidden md:block">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-6 py-3.5">Nama Alumni</th>
                        <th class="px-6 py-3.5">Email Akun</th>
                        <th class="px-6 py-3.5 text-center">Peran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($reportData['users']->take(10) as $user)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full object-cover ring-2 ring-slate-100">
                                    <span class="font-bold text-slate-900">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $user->email }}</td>
                            <td class="px-6 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-200/60' : 'bg-blue-50 text-[#006CFF] border border-blue-200/60' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-xs text-slate-400">Belum ada alumni terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 space-y-2.5 md:hidden">
            @forelse ($reportData['users']->take(10) as $user)
                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50/70 border border-slate-200/80">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full object-cover ring-2 ring-slate-100 shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-200/60' : 'bg-blue-50 text-[#006CFF] border border-blue-200/60' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
            @empty
                <p class="py-8 text-center text-xs text-slate-400">Belum ada alumni terdaftar.</p>
            @endforelse
        </div>
    </section>

    <!-- Chart.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tracerData = @json($reportData['tracerDistribution']);
            const eventData = @json($reportData['eventPerformance']);

            const tracerCanvas = document.getElementById('tracerChart');
            if (tracerCanvas) {
                new Chart(tracerCanvas, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(tracerData).map(k => k.replace('_', ' ').toUpperCase()),
                        datasets: [{
                            label: 'Jumlah Alumni',
                            data: Object.values(tracerData),
                            backgroundColor: '#006CFF',
                            borderRadius: 12,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }

            const eventCanvas = document.getElementById('eventChart');
            if (eventCanvas) {
                new Chart(eventCanvas, {
                    type: 'line',
                    data: {
                        labels: eventData.map(item => item.title),
                        datasets: [{
                            label: 'Pendaftar',
                            data: eventData.map(item => item.registrations),
                            backgroundColor: 'rgba(0,108,255,0.12)',
                            borderColor: '#006CFF',
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true,
                            pointBackgroundColor: '#006CFF',
                            pointRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-admin-layout>
