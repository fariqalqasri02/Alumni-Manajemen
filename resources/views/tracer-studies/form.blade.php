<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="badge-soft">Kuesioner Kelulusan</span>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">Tracer Study Alumni FST</h2>
                <p class="text-sm text-slate-500">Bantu fakultas mengukur mutu akademik dan daya serap lulusan di dunia kerja.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-secondary self-start sm:self-auto">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
            <!-- Gojek-style Info Card -->
            <div class="rounded-3xl border border-blue-100 bg-gradient-to-r from-blue-50 to-sky-50 p-6 shadow-sm">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-[#006CFF] text-white shadow-md shadow-blue-500/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Kenapa data ini penting?</h3>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                            Data tracer study digunakan untuk keperluan akreditasi prodi, pemetaan kompetensi keilmuan terhadap dunia industri, serta penguatan jejaring alumni Fakultas Sains dan Teknologi UIN Raden Intan Lampung.
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ $tracerStudy->exists ? route('tracer-studies.update', $tracerStudy) : route('tracer-studies.store') }}" class="gojek-card space-y-6">
                @csrf
                @if ($tracerStudy->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="field-label">Status Pekerjaan Saat Ini</label>
                        <select name="employment_status" class="field-input">
                            @foreach (['bekerja', 'wirausaha', 'studi_lanjut', 'belum_bekerja'] as $status)
                                <option value="{{ $status }}" @selected(old('employment_status', $tracerStudy->employment_status) === $status)>
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="field-label">Tingkat Relevansi Kompetensi (Skala 1 - 5)</label>
                        <input type="number" min="1" max="5" name="relevance_level" value="{{ old('relevance_level', $tracerStudy->relevance_level) }}" class="field-input" placeholder="1 = Tidak relevan, 5 = Sangat relevan">
                    </div>

                    <div>
                        <label class="field-label">Nama Perusahaan / Lembaga</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $tracerStudy->company_name) }}" class="field-input" placeholder="Contoh: PT GoTo Gojek Tokopedia, Bank BCA, dll">
                    </div>

                    <div>
                        <label class="field-label">Posisi / Jabatan</label>
                        <input type="text" name="job_title" value="{{ old('job_title', $tracerStudy->job_title) }}" class="field-input" placeholder="Contoh: Software Engineer, Data Analyst">
                    </div>

                    <div>
                        <label class="field-label">Masa Tunggu Mendapat Kerja (Bulan)</label>
                        <input type="number" min="0" name="waiting_period_months" value="{{ old('waiting_period_months', $tracerStudy->waiting_period_months) }}" class="field-input" placeholder="Jumlah bulan setelah wisuda">
                    </div>

                    <div>
                        <label class="field-label">Kisaran Gaji / Pendapatan Bulanan (Opsional)</label>
                        <input type="number" step="0.01" min="0" name="salary" value="{{ old('salary', $tracerStudy->salary) }}" class="field-input" placeholder="Contoh: 8000000">
                    </div>
                </div>

                <div>
                    <label class="field-label">Saran & Masukan untuk Kurikulum Fakultas</label>
                    <textarea name="feedback" rows="4" class="field-input" placeholder="Berikan masukan konstruktif untuk pengembangan kualitas pembelajaran FST...">{{ old('feedback', $tracerStudy->feedback) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-pill-primary">Simpan Tracer Study</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
