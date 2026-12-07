<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="badge-soft">Peluang Karier Alumni</span>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">Detail Lowongan Kerja</h2>
                <p class="text-sm text-slate-500">Informasi lengkap kualifikasi dan tautan lamaran.</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn-secondary self-start sm:self-auto">
                &larr; Kembali ke Lowongan
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="gojek-card">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between border-b border-slate-100 pb-6">
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <div class="flex h-12 w-12 sm:h-16 sm:w-16 items-center justify-center rounded-2xl bg-blue-50 text-xl sm:text-2xl font-black text-[#006CFF] border border-blue-100 shadow-sm flex-shrink-0">
                            {{ strtoupper(substr($jobVacancy->company, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h1 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">{{ $jobVacancy->title }}</h1>
                            <p class="mt-1 text-sm sm:text-base font-semibold text-slate-600">{{ $jobVacancy->company }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-[#006CFF] border border-blue-100">
                                    {{ ucfirst($jobVacancy->employment_type) }}
                                </span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    📍 {{ $jobVacancy->location }}
                                </span>
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-100">
                                    ✓ Terverifikasi
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-2">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/60 p-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#006CFF]">Deskripsi Pekerjaan</p>
                        <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $jobVacancy->description }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/60 p-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#006CFF]">Kualifikasi & Persyaratan</p>
                        <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $jobVacancy->requirements ?: 'Tidak ada persyaratan khusus yang dicantumkan.' }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 pt-6 border-t border-slate-100">
                    <a href="{{ route('jobs.index') }}" class="btn-secondary w-full sm:w-auto justify-center">
                        &larr; Lihat Lowongan Lainnya
                    </a>
                    @if ($jobVacancy->application_link)
                        <a href="{{ $jobVacancy->application_link }}" target="_blank" rel="noopener noreferrer" class="btn-pill-primary w-full sm:w-auto flex items-center justify-center gap-2">
                            <span>Lamar Sekarang</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
