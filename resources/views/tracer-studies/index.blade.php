<x-admin-layout
    title="Kelola Data Tracer Study"
    subtitle="Pantau respons survei alumni, analisis serapan karir lulusan, dan gunakan data sebagai bahan evaluasi akreditasi prodi FST."
>
    <!-- Top Summary Banner & Metrics -->
    <section class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Respons</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $tracerStudies->total() }} <span class="text-xs font-normal text-slate-400">responden</span></p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Halaman Data</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $tracerStudies->currentPage() }} <span class="text-xs font-normal text-slate-400">dari {{ $tracerStudies->lastPage() }}</span></p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tujuan Evaluasi</p>
                <p class="text-sm font-extrabold text-slate-900 mt-0.5">Akreditasi & Relevansi Kurikulum</p>
            </div>
        </div>
    </section>

    <!-- Main Container -->
    <section class="rounded-3xl border border-slate-200/80 bg-white shadow-xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Daftar Hasil Kuesioner Tracer Study</h2>
                <p class="text-xs text-slate-500 mt-0.5">Informasi pekerjaan, bidang industri, dan tingkat relevansi pendidikan lulusan</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#006CFF] hover:underline">
                <span>Lihat Analisis Grafik Laporan</span>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
            @forelse ($tracerStudies as $study)
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-blue-300 hover:shadow-xs transition duration-150">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <img
                                src="{{ $study->user?->avatar_url }}"
                                alt="{{ $study->user?->name ?? 'Alumni' }}"
                                class="h-11 w-11 rounded-full object-cover ring-2 ring-slate-200 shrink-0"
                            >
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-bold text-slate-900 text-sm sm:text-base truncate">{{ $study->user?->name ?? 'Alumni FST' }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#006CFF] border border-blue-100">
                                        Tahun {{ $study->survey_year }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        ✓ {{ ucfirst(str_replace('_', ' ', $study->employment_status)) }}
                                    </span>
                                </div>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500 font-medium">
                                    <span>Relevansi: <strong class="text-[#006CFF] font-extrabold">{{ $study->relevance_level }}/5 Bintang</strong></span>
                                    <span>&middot;</span>
                                    <span>{{ $study->company_name ?: 'Mandiri / Belum diisi' }} ({{ $study->job_title ?: 'Posisi -' }})</span>
                                    @if ($study->waiting_period_months !== null)
                                        <span>&middot;</span>
                                        <span>Masa Tunggu: <strong class="text-slate-700">{{ $study->waiting_period_months }} bulan</strong></span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 self-end sm:self-auto shrink-0">
                            <a
                                href="{{ route('admin.tracer-studies.show', $study) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-blue-50 hover:text-[#006CFF] border border-slate-200 transition shadow-2xs"
                            >
                                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Detail</span>
                            </a>
                            <form method="POST" action="{{ route('admin.tracer-studies.destroy', $study) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus respon tracer study ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 transition cursor-pointer"
                                    title="Hapus Data"
                                >
                                    <svg class="h-3.5 w-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-14 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <p class="mt-2 text-sm font-bold text-slate-700">Belum Ada Data Tracer Study</p>
                    <p class="text-xs text-slate-400">Kuesioner yang diisi alumni akan muncul secara kronologis di sini.</p>
                </div>
            @endforelse
        </div>

        @if ($tracerStudies->hasPages())
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/50">
                {{ $tracerStudies->links() }}
            </div>
        @endif
    </section>
</x-admin-layout>
