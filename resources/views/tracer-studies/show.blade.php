<x-admin-layout title="Detail Tracer Study Alumni" subtitle="Tinjau respons individu alumni secara lebih rinci untuk kebutuhan evaluasi dan akreditasi prodi.">
    <section class="admin-panel">
        <div class="admin-panel-body space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-slate-100 pb-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-xl font-black text-[#006CFF] border border-blue-100">
                        {{ strtoupper(substr($tracerStudy->user?->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">{{ $tracerStudy->user?->name ?? 'Alumni FST' }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $tracerStudy->user?->email }} &middot; Tahun Survei {{ $tracerStudy->survey_year }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-bold text-emerald-700 border border-emerald-100">
                        ✓ {{ ucfirst(str_replace('_', ' ', $tracerStudy->employment_status)) }}
                    </span>
                    <a href="{{ route('admin.tracer-studies.index') }}" class="btn-secondary">
                        &larr; Kembali
                    </a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Pekerjaan</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ ucfirst(str_replace('_', ' ', $tracerStudy->employment_status)) }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tingkat Relevansi</p>
                    <p class="mt-1 text-base font-bold text-[#006CFF]">{{ $tracerStudy->relevance_level }} / 5 Bintang</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Masa Tunggu Kerja</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ $tracerStudy->waiting_period_months ?? '0' }} Bulan</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Perusahaan / Lembaga</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ $tracerStudy->company_name ?: '-' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jabatan / Posisi</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ $tracerStudy->job_title ?: '-' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Kisaran Gaji</p>
                    <p class="mt-1 text-base font-bold text-emerald-600">{{ $tracerStudy->salary ? 'Rp ' . number_format($tracerStudy->salary, 0, ',', '.') : '-' }}</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#006CFF]">Masukan & Saran Alumni untuk Fakultas</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $tracerStudy->feedback ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
        </div>
    </section>
</x-admin-layout>
