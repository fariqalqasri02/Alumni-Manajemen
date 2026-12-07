<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="badge-soft">Agenda & Kegiatan FST</span>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">Detail Kegiatan</h2>
                <p class="text-sm text-slate-500">Informasi agenda, jadwal pelaksanaan, dan pendaftaran peserta.</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn-secondary self-start sm:self-auto flex items-center gap-1.5">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Kegiatan</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">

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

            <div class="gojek-card space-y-6">
                <!-- Header Info -->
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between border-b border-slate-100 pb-6">
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <div class="flex h-12 w-12 sm:h-16 sm:w-16 items-center justify-center rounded-2xl bg-amber-50 text-2xl sm:text-3xl font-black text-amber-600 border border-amber-100 shadow-sm shrink-0">
                            📅
                        </div>
                        <div class="min-w-0 flex-1">
                            <h1 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">{{ $careerEvent->title }}</h1>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700 border border-amber-100">
                                    {{ $careerEvent->event_type }}
                                </span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    📍 {{ $careerEvent->location }}
                                </span>
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-[#006CFF] border border-blue-100">
                                    🕒 {{ $careerEvent->start_at->translatedFormat('d M Y, H:i') }} - {{ $careerEvent->end_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REAL-TIME STATUS & NOTIFICATION BANNER (Sesuai Permintaan User) -->
                @if ($careerEvent->isUpcoming())
                    <div
                        x-data="{
                            startMs: new Date('{{ $careerEvent->start_at->toIso8601String() }}').getTime(),
                            days: 0,
                            hours: 0,
                            minutes: 0,
                            seconds: 0,
                            updateTimer() {
                                const diff = this.startMs - Date.now();
                                if (diff <= 0) {
                                    window.location.reload();
                                    return;
                                }
                                this.days = Math.floor(diff / (1000 * 60 * 60 * 24));
                                this.hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                this.minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                                this.seconds = Math.floor((diff % (1000 * 60)) / 1000);
                            },
                            init() {
                                this.updateTimer();
                                setInterval(() => this.updateTimer(), 1000);
                            }
                        }"
                        class="rounded-3xl bg-gradient-to-br from-blue-50 via-cyan-50/60 to-white border border-blue-200/90 p-5 sm:p-6 shadow-sm"
                    >
                        <div class="flex items-start gap-3">
                            <span class="text-2xl mt-0.5">🗓️</span>
                            <div class="flex-1">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-600 text-white mb-2">
                                    Jadwal Akan Datang
                                </span>
                                <!-- Teks Utama Permintaan User -->
                                <h3 class="text-base sm:text-lg font-extrabold text-blue-950 leading-snug">
                                    Kegiatan ini akan dilakukan pada tanggal {{ $careerEvent->start_at->translatedFormat('l, d F Y') }} pukul {{ $careerEvent->start_at->format('H:i') }} WIB
                                </h3>
                                <p class="text-xs text-blue-700 mt-1">
                                    Jadwal resmi telah ditetapkan oleh administrator FST UIN Raden Intan Lampung.
                                </p>
                            </div>
                        </div>

                        <!-- Real-time Countdown Counter Blocks -->
                        <div class="mt-5 pt-4 border-t border-blue-200/60 space-y-2 sm:space-y-0 sm:flex sm:items-center sm:gap-3">
                            <span class="block text-xs font-bold text-blue-900 sm:mr-1">Hitung Mundur:</span>
                            <div class="grid grid-cols-4 sm:flex sm:items-center gap-2 sm:gap-3">
                                <div class="flex items-center justify-center flex-col px-2.5 sm:px-3 py-1.5 rounded-xl bg-white border border-blue-200 shadow-2xs sm:min-w-[54px]">
                                    <span class="font-mono text-base font-black text-[#006CFF]" x-text="days">0</span>
                                    <span class="text-[9px] font-bold text-slate-500 uppercase">Hari</span>
                                </div>
                                <div class="flex items-center justify-center flex-col px-2.5 sm:px-3 py-1.5 rounded-xl bg-white border border-blue-200 shadow-2xs sm:min-w-[54px]">
                                    <span class="font-mono text-base font-black text-[#006CFF]" x-text="hours">0</span>
                                    <span class="text-[9px] font-bold text-slate-500 uppercase">Jam</span>
                                </div>
                                <div class="flex items-center justify-center flex-col px-2.5 sm:px-3 py-1.5 rounded-xl bg-white border border-blue-200 shadow-2xs sm:min-w-[54px]">
                                    <span class="font-mono text-base font-black text-[#006CFF]" x-text="minutes">0</span>
                                    <span class="text-[9px] font-bold text-slate-500 uppercase">Menit</span>
                                </div>
                                <div class="flex items-center justify-center flex-col px-2.5 sm:px-3 py-1.5 rounded-xl bg-white border border-blue-200 shadow-2xs sm:min-w-[54px]">
                                    <span class="font-mono text-base font-black text-[#006CFF]" x-text="seconds">0</span>
                                    <span class="text-[9px] font-bold text-slate-500 uppercase">Detik</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($careerEvent->isOngoing())
                    <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-5 flex items-start gap-3 shadow-xs">
                        <span class="relative flex h-3 w-3 mt-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-600 text-white mb-1.5">
                                Sedang Berlangsung Sekarang
                            </span>
                            <h3 class="text-base font-bold text-emerald-950">
                                Kegiatan sedang berjalan hari ini hingga pukul {{ $careerEvent->end_at->format('H:i') }} WIB
                            </h3>
                            <p class="text-xs text-emerald-700 mt-1">Silakan ikuti kegiatan di lokasi: <strong>{{ $careerEvent->location }}</strong>.</p>
                        </div>
                    </div>
                @else
                    <div class="rounded-3xl bg-rose-50 border border-rose-200 p-5 flex items-start gap-3 shadow-xs">
                        <span class="text-xl">⚠️</span>
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-600 text-white mb-1.5">
                                Kegiatan Telah Selesai
                            </span>
                            <h3 class="text-base font-bold text-rose-950">
                                Agenda ini telah melewati batas jadwal yang ditentukan (selesai pada {{ $careerEvent->end_at->translatedFormat('d F Y, H:i') }} WIB).
                            </h3>
                            <p class="text-xs text-rose-700 mt-1">
                                Sesuai sistem real-time, kegiatan ini tidak lagi menerima pendaftaran baru dan otomatis diarsipkan.
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Detail Jadwal & Deskripsi -->
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#006CFF]">Deskripsi & Rincian Agenda</p>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $careerEvent->description }}</div>
                </div>

                <!-- Registration / Action Area -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 pt-6 border-t border-slate-100">
                    <a href="{{ route('events.index') }}" class="btn-secondary w-full sm:w-auto justify-center">
                        &larr; Lihat Kegiatan Lainnya
                    </a>
                    <div class="w-full sm:w-auto">
                        @php
                            $isQuotaFull = $careerEvent->quota !== null && $careerEvent->registrations()->count() >= $careerEvent->quota;
                        @endphp
                        @if ($careerEvent->isExpired())
                            <div class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-slate-100 px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-500 cursor-not-allowed">
                                <span>🔒</span>
                                <span>Pendaftaran Ditutup (Kegiatan Telah Berakhir)</span>
                            </div>
                        @elseif ($registration)
                            <div class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-5 py-2.5 text-xs sm:text-sm font-bold text-emerald-700 shadow-sm">
                                <span>✓</span>
                                <span>Anda Sudah Terdaftar ({{ ucfirst($registration->status) }})</span>
                            </div>
                        @elseif ($isQuotaFull)
                            <div class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-5 py-2.5 text-xs sm:text-sm font-semibold text-amber-700 cursor-not-allowed">
                                <span>🔒</span>
                                <span>Kuota Peserta Sudah Penuh</span>
                            </div>
                        @else
                            <form method="POST" action="{{ route('events.register', $careerEvent) }}">
                                @csrf
                                <button type="submit" class="btn-pill-primary w-full sm:w-auto flex items-center justify-center gap-2 cursor-pointer">
                                    <span>Daftar Kegiatan Sekarang</span>
                                    <span>&rarr;</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
