<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge-soft">Kuesioner Kelulusan</span>
                    @if ($tracerStudy->exists)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-bold text-emerald-700">
                            ✓ Terisi Tahun {{ $tracerStudy->survey_year }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-bold text-amber-700">
                            Belum Diisi ({{ now()->year }})
                        </span>
                    @endif
                </div>
                <h2 class="mt-2 text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Tracer Study Alumni FST</h2>
                <p class="text-xs sm:text-sm text-slate-500">Bantu fakultas mengukur mutu akademik dan daya serap lulusan di dunia kerja.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-secondary self-start sm:self-auto">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-4xl space-y-5 sm:space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs sm:text-sm font-semibold text-emerald-800 flex items-center gap-2.5 shadow-xs">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs sm:text-sm text-rose-800 space-y-1 shadow-xs">
                    <p class="font-bold">Mohon periksa kembali isian kuesioner Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Gojek-style Info Card -->
            <div class="rounded-3xl border border-blue-100 bg-gradient-to-r from-blue-50 to-sky-50 p-4 sm:p-6 shadow-sm">
                <div class="flex items-start gap-3.5 sm:gap-4">
                    <span class="flex h-10 w-10 sm:h-11 sm:w-11 flex-shrink-0 items-center justify-center rounded-2xl bg-[#006CFF] text-white shadow-md shadow-blue-500/20">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Kenapa data ini penting?</h3>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Data tracer study digunakan untuk keperluan akreditasi prodi, pemetaan kompetensi keilmuan terhadap dunia industri, serta penguatan jejaring alumni Fakultas Sains dan Teknologi UIN Raden Intan Lampung.
                        </p>
                    </div>
                </div>
            </div>

            <form
                method="POST"
                action="{{ $tracerStudy->exists ? route('tracer-studies.update', $tracerStudy) : route('tracer-studies.store') }}"
                x-data="{
                    relevance: {{ (int) old('relevance_level', $tracerStudy->relevance_level ?: 5) }},
                    status: '{{ old('employment_status', $tracerStudy->employment_status ?: 'bekerja') }}'
                }"
                class="gojek-card space-y-6"
            >
                @csrf
                @if ($tracerStudy->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="employment_status" class="field-label">Status Pekerjaan Saat Ini</label>
                        <select id="employment_status" name="employment_status" x-model="status" class="field-input" required>
                            @foreach (['bekerja', 'wirausaha', 'studi_lanjut', 'belum_bekerja'] as $status)
                                <option value="{{ $status }}" @selected(old('employment_status', $tracerStudy->employment_status) === $status)>
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('employment_status')" class="mt-1.5" />
                    </div>

                    <div>
                        <label class="field-label">Tingkat Relevansi Kompetensi (Skala 1 - 5)</label>
                        <input type="hidden" name="relevance_level" :value="relevance">
                        <div class="mt-1.5 grid grid-cols-5 gap-2">
                            @foreach ([1 => 'Tidak', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Sesuai', 5 => 'Sangat'] as $val => $hint)
                                <button
                                    type="button"
                                    @click="relevance = {{ $val }}"
                                    :class="relevance === {{ $val }} ? 'bg-[#006CFF] text-white border-[#006CFF] shadow-sm shadow-blue-500/25' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-blue-300'"
                                    class="flex flex-col items-center justify-center rounded-2xl border py-2 px-1 text-center transition cursor-pointer"
                                >
                                    <span class="text-sm font-extrabold leading-none">{{ $val }}</span>
                                    <span class="mt-1 text-[10px] font-semibold opacity-90">{{ $hint }}</span>
                                </button>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('relevance_level')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="company_name" class="field-label">Nama Perusahaan / Lembaga</label>
                        <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $tracerStudy->company_name) }}" class="field-input" placeholder="Contoh: PT GoTo Gojek Tokopedia, Bank BCA, dll">
                        <x-input-error :messages="$errors->get('company_name')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="job_title" class="field-label">Posisi / Jabatan</label>
                        <input id="job_title" type="text" name="job_title" value="{{ old('job_title', $tracerStudy->job_title) }}" class="field-input" placeholder="Contoh: Software Engineer, Data Analyst">
                        <x-input-error :messages="$errors->get('job_title')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="waiting_period_months" class="field-label">Masa Tunggu Mendapat Kerja (Bulan)</label>
                        <input id="waiting_period_months" type="number" min="0" name="waiting_period_months" value="{{ old('waiting_period_months', $tracerStudy->waiting_period_months ?? 0) }}" class="field-input" placeholder="Jumlah bulan setelah wisuda" required>
                        <x-input-error :messages="$errors->get('waiting_period_months')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="salary" class="field-label">Kisaran Gaji / Pendapatan Bulanan (Opsional)</label>
                        <input id="salary" type="number" step="0.01" min="0" name="salary" value="{{ old('salary', $tracerStudy->salary) }}" class="field-input" placeholder="Contoh: 8000000">
                        <x-input-error :messages="$errors->get('salary')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <label for="feedback" class="field-label">Saran & Masukan untuk Kurikulum Fakultas</label>
                    <textarea id="feedback" name="feedback" rows="4" class="field-input" placeholder="Berikan masukan konstruktif untuk pengembangan kualitas pembelajaran FST...">{{ old('feedback', $tracerStudy->feedback) }}</textarea>
                    <x-input-error :messages="$errors->get('feedback')" class="mt-1.5" />
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-3 border-t border-slate-100">
                    <a href="{{ route('dashboard') }}" class="btn-secondary w-full sm:w-auto justify-center">Batal</a>
                    <button type="submit" class="btn-pill-primary w-full sm:w-auto justify-center">Simpan Tracer Study</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
