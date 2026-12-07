@if ($isAdminContext)
    <x-admin-layout title="Kelola kegiatan karier" subtitle="Pantau dan kelola agenda kegiatan, jadwal pelaksanaan, serta pendaftar secara real-time.">
        <x-slot name="actions">
            <div class="flex items-center gap-2">
                @if (($expiredCount ?? 0) > 0)
                    <form method="POST" action="{{ route('admin.events.purge-expired') }}" onsubmit="return confirm('Hapus {{ $expiredCount }} kegiatan yang jadwalnya sudah selesai?')">
                        @csrf
                        <button type="submit" class="btn-danger flex items-center gap-1.5 text-xs">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Bersihkan {{ $expiredCount }} Lewat Jadwal</span>
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.events.create') }}" class="btn-primary flex items-center gap-1.5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Kegiatan</span>
                </a>
            </div>
        </x-slot>

        @if (session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-xs sm:text-sm text-emerald-800 flex items-center gap-2.5">
                <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <section class="admin-panel">
            <div class="admin-panel-body space-y-5">
                <!-- Search & Status Filter Bar -->
                <form method="GET" action="{{ route('admin.events.index') }}" class="grid gap-3 sm:grid-cols-4 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kegiatan, seminar, lokasi..."
                        class="field-input sm:col-span-2 mt-0"
                    >
                    <select name="status" class="field-input mt-0">
                        <option value="">Semua Status Waktu</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif (Belum Selesai)</option>
                        <option value="upcoming" @selected(request('status') === 'upcoming')>Akan Datang (Belum Mulai)</option>
                        <option value="expired" @selected(request('status') === 'expired')>Selesai (Lewat Jadwal)</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="btn-primary flex-1">Saring</button>
                        @if (request('search') || request('status'))
                            <a href="{{ route('admin.events.index') }}" class="btn-secondary px-4 py-2.5">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="space-y-4">
                    @forelse ($careerEvents as $event)
                        <div class="admin-insight-card">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="space-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-xl font-bold text-slate-900">{{ $event->title }}</h3>
                                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                            {{ $event->event_type }}
                                        </span>

                                        <!-- Status Badge Waktu -->
                                        @if ($event->isExpired())
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                Selesai (Lewat Jadwal)
                                            </span>
                                        @elseif ($event->isOngoing())
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                Sedang Berlangsung
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-bold text-blue-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                                Akan Datang
                                            </span>
                                        @endif

                                        @if (! $event->is_published)
                                            <span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-bold text-slate-600">Draft</span>
                                        @endif
                                    </div>

                                    <!-- Informasi Tanggal & Jam Pelaksanaan -->
                                    <div class="rounded-xl bg-slate-100/80 px-3 py-2 text-xs text-slate-700 flex items-center gap-2">
                                        <span>📅</span>
                                        <span><strong>Jadwal:</strong> {{ $event->start_at->translatedFormat('d F Y, H:i') }} - {{ $event->end_at->format('H:i') }} WIB &middot; <strong>Lokasi:</strong> {{ $event->location }}</span>
                                    </div>

                                    @if ($event->isUpcoming())
                                        <p class="text-xs font-semibold text-blue-600">
                                            📌 Kegiatan ini akan dilakukan pada tanggal {{ $event->start_at->translatedFormat('d F Y') }} pukul {{ $event->start_at->format('H:i') }} WIB
                                        </p>
                                    @elseif ($event->isExpired())
                                        <p class="text-xs text-rose-600 font-medium">
                                            ⚠️ Kegiatan ini telah melewati jadwal yang ditentukan dan otomatis tidak ditampilkan kepada alumni.
                                        </p>
                                    @endif

                                    <p class="text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($event->description, 180) }}</p>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Total Pendaftar: {{ $event->registrations_count }} alumni</p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0 self-end lg:self-start">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger" onclick="return confirm('Hapus kegiatan ini?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-sm text-slate-500 text-center">
                            Belum ada kegiatan karier yang sesuai filter.
                        </div>
                    @endforelse
                </div>

                {{ $careerEvents->links() }}
            </div>
        </section>
    </x-admin-layout>
@else
    <x-app-layout>
        <x-slot name="header">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Agenda Kegiatan & Seminar Karier</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Jadwal real-time kegiatan akademik, pelatihan profesional, dan bursa kerja alumni.</p>
                </div>
                <div class="self-start sm:self-auto inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 px-3.5 py-1 text-xs font-bold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Jadwal Real-Time Aktif</span>
                </div>
            </div>
        </x-slot>

        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">

                <!-- Alert Success / Status -->
                @if (session('status'))
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-xs sm:text-sm text-emerald-800 flex items-center gap-2.5 shadow-xs">
                        <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs sm:text-sm text-rose-800 flex items-center gap-2.5 shadow-xs">
                        <svg class="h-5 w-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Searchbar & Filter Kegiatan Karier -->
                <div class="rounded-3xl border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                    <form method="GET" action="{{ route('events.index') }}" class="grid gap-3 sm:grid-cols-[1fr_auto_auto]">
                        <div class="relative flex items-center">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari kegiatan, webinar, pelatihan, seminar, atau lokasi..."
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 pl-10 pr-4 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#006CFF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition"
                            >
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>

                        <select
                            name="event_type"
                            class="rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-2.5 text-xs sm:text-sm text-slate-700 focus:border-[#006CFF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="">Semua Tipe Kegiatan</option>
                            @foreach (['Seminar', 'Pelatihan', 'Workshop', 'Webinar', 'Bursa Kerja', 'Temu Alumni'] as $t)
                                <option value="{{ $t }}" @selected(request('event_type') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>

                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 rounded-2xl bg-[#006CFF] px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-xs hover:bg-[#0056D2] transition cursor-pointer"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span>Cari Kegiatan</span>
                            </button>
                            @if(request('search') || request('event_type'))
                                <a
                                    href="{{ route('events.index') }}"
                                    class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-200 transition"
                                    title="Reset Pencarian"
                                >
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Live Container for Events -->
                <div class="space-y-4" x-data="{ expiredIds: [], markExpired(id) { if (!this.expiredIds.includes(id)) this.expiredIds.push(id); } }">
                    @forelse ($careerEvents as $event)
                        <!-- Single Event Card with Real-Time Expiry and Countdown via Alpine.js -->
                        <div
                            x-data="{
                                startMs: new Date('{{ $event->start_at->toIso8601String() }}').getTime(),
                                endMs: new Date('{{ $event->end_at->toIso8601String() }}').getTime(),
                                nowMs: Date.now(),
                                isExpired: false,
                                isOngoing: false,
                                isUpcoming: false,
                                countdownText: '',
                                timer: null,
                                updateStatus() {
                                    this.nowMs = Date.now();
                                    if (this.nowMs >= this.endMs) {
                                        if (!this.isExpired) {
                                            this.isExpired = true;
                                            this.markExpired({{ $event->id }});
                                        }
                                        this.isOngoing = false;
                                        this.isUpcoming = false;
                                    } else if (this.nowMs >= this.startMs && this.nowMs < this.endMs) {
                                        this.isExpired = false;
                                        this.isOngoing = true;
                                        this.isUpcoming = false;
                                        this.countdownText = this.formatDiff(this.endMs - this.nowMs);
                                    } else {
                                        this.isExpired = false;
                                        this.isOngoing = false;
                                        this.isUpcoming = true;
                                        this.countdownText = this.formatDiff(this.startMs - this.nowMs);
                                    }
                                },
                                formatDiff(ms) {
                                    if (ms <= 0) return '0 detik';
                                    const totalSec = Math.floor(ms / 1000);
                                    const days = Math.floor(totalSec / 86400);
                                    const hours = Math.floor((totalSec % 86400) / 3600);
                                    const mins = Math.floor((totalSec % 3600) / 60);
                                    const secs = totalSec % 60;
                                    if (days > 0) return `${days} hari ${hours} jam`;
                                    if (hours > 0) return `${hours} jam ${mins} menit`;
                                    return `${mins} menit ${secs} detik`;
                                },
                                init() {
                                    this.updateStatus();
                                    this.timer = setInterval(() => {
                                        this.updateStatus();
                                    }, 1000);
                                }
                            }"
                            x-show="!isExpired"
                            x-transition:leave="transition ease-out duration-700 transform"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95 -translate-y-4"
                            class="gojek-card gojek-card-interactive"
                        >
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div class="flex-1 space-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-xl font-bold text-slate-900">{{ $event->title }}</h3>
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700 border border-amber-100">
                                            {{ $event->event_type }}
                                        </span>

                                        <!-- Dynamic Real-Time Badges -->
                                        <template x-if="isUpcoming">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-bold text-[#006CFF]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                                <span>Akan Datang</span>
                                            </span>
                                        </template>

                                        <template x-if="isOngoing">
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                                <span>Sedang Berlangsung</span>
                                            </span>
                                        </template>
                                    </div>

                                    <!-- Waktu & Lokasi -->
                                    <p class="text-xs sm:text-sm text-slate-500 font-medium">
                                        📍 {{ $event->location }} &middot; 🕒 {{ $event->start_at->translatedFormat('d M Y, H:i') }} - {{ $event->end_at->format('H:i') }} WIB
                                    </p>

                                    <!-- INFORMASI REALTIME: Kegiatan Akan Dilakukan Pada Tanggal (Sesuai Permintaan User) -->
                                    <template x-if="isUpcoming">
                                        <div class="rounded-2xl bg-gradient-to-r from-blue-50 via-cyan-50 to-blue-50/50 border border-blue-200/80 p-3 sm:p-3.5 text-xs text-blue-900 flex items-start gap-2.5 shadow-2xs">
                                            <span class="text-base leading-none mt-0.5">🗓️</span>
                                            <div class="flex-1 leading-relaxed">
                                                <p class="font-bold text-blue-950">
                                                    Kegiatan ini akan dilakukan pada tanggal {{ $event->start_at->translatedFormat('d F Y') }} pukul {{ $event->start_at->format('H:i') }} WIB
                                                </p>
                                                <p class="mt-0.5 text-blue-700 font-medium">
                                                    Hitung mundur dimulai dalam: <strong class="font-mono text-[#0050C7]" x-text="countdownText"></strong>
                                                </p>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="isOngoing">
                                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200/80 p-3 text-xs text-emerald-900 flex items-center gap-2.5 shadow-2xs">
                                            <span class="text-base leading-none">⚡</span>
                                            <div class="flex-1">
                                                <span class="font-bold text-emerald-950">Kegiatan sedang berlangsung sekarang!</span>
                                                <span class="text-emerald-700 ml-1">Selesai dalam: <strong class="font-mono" x-text="countdownText"></strong> (pukul {{ $event->end_at->format('H:i') }} WIB)</span>
                                            </div>
                                        </div>
                                    </template>

                                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($event->description, 170) }}</p>
                                </div>

                                <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-2 shrink-0 pt-2 sm:pt-0">
                                    <a href="{{ route('events.show', $event) }}" class="btn-primary w-full sm:w-auto flex items-center justify-center gap-1.5 whitespace-nowrap">
                                        <span>Lihat Detail</span>
                                        <span>&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center text-sm text-slate-500 shadow-sm">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-500 mb-3">
                                📅
                            </div>
                            <h3 class="text-base font-bold text-slate-800">Tidak ada kegiatan aktif saat ini</h3>
                            <p class="mt-1 text-xs text-slate-400">Kegiatan yang telah melewati batas jadwal otomatis ditutup atau dihapus.</p>
                        </div>
                    @endforelse

                    @if ($careerEvents->isNotEmpty())
                        <div x-show="expiredIds.length >= {{ $careerEvents->count() }}" x-cloak class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center text-sm text-slate-500 shadow-sm">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-500 mb-3">
                                📅
                            </div>
                            <h3 class="text-base font-bold text-slate-800">Semua kegiatan pada halaman ini telah selesai</h3>
                            <p class="mt-1 text-xs text-slate-400">Silakan muat ulang halaman untuk memeriksa agenda aktif terbaru.</p>
                        </div>
                    @endif
                </div>

                {{ $careerEvents->links() }}
            </div>
        </div>
    </x-app-layout>
@endif
