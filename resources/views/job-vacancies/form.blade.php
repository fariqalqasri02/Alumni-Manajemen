<x-admin-layout
    :title="$jobVacancy->exists ? 'Edit lowongan kerja' : 'Tambah lowongan kerja'"
    subtitle="Lengkapi informasi lowongan agar dapat dipublikasikan dan dikelola melalui workspace admin.">
    <section class="admin-panel">
        <div class="admin-panel-body">
            <form method="POST" action="{{ $action }}" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs sm:text-sm text-rose-800 space-y-1">
                        <p class="font-bold">Periksa kembali input lowongan:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="field-label">Judul</label>
                        <input type="text" name="title" value="{{ old('title', $jobVacancy->title) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Perusahaan</label>
                        <input type="text" name="company" value="{{ old('company', $jobVacancy->company) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('company')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $jobVacancy->location) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('location')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Tipe Pekerjaan</label>
                        <select name="employment_type" class="field-input">
                            @foreach (['full-time', 'part-time', 'internship', 'contract'] as $type)
                                <option value="{{ $type }}" @selected(old('employment_type', $jobVacancy->employment_type ?: 'full-time') === $type)>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('employment_type')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Gaji Minimum</label>
                        <input type="number" step="0.01" name="salary_min" value="{{ old('salary_min', $jobVacancy->salary_min) }}" class="field-input">
                        <x-input-error :messages="$errors->get('salary_min')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Gaji Maksimum</label>
                        <input type="number" step="0.01" name="salary_max" value="{{ old('salary_max', $jobVacancy->salary_max) }}" class="field-input">
                        <x-input-error :messages="$errors->get('salary_max')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Deadline</label>
                        <input type="date" name="deadline" value="{{ old('deadline', optional($jobVacancy->deadline)->format('Y-m-d')) }}" class="field-input">
                        <x-input-error :messages="$errors->get('deadline')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Link Lamaran</label>
                        <input type="url" name="application_link" value="{{ old('application_link', $jobVacancy->application_link) }}" class="field-input">
                        <x-input-error :messages="$errors->get('application_link')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <textarea name="description" rows="5" class="field-input" required>{{ old('description', $jobVacancy->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <div>
                    <label class="field-label">Persyaratan</label>
                    <textarea name="requirements" rows="5" class="field-input">{{ old('requirements', $jobVacancy->requirements) }}</textarea>
                    <x-input-error :messages="$errors->get('requirements')" class="mt-1" />
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" class="rounded border-slate-300 text-[#006CFF] focus:ring-[#006CFF]" @checked(old('is_published', $jobVacancy->is_published ?? true))>
                    Publikasikan lowongan
                </label>

                <div class="flex flex-col-reverse sm:flex-row gap-3">
                    <a href="{{ route('admin.jobs.index') }}" class="btn-secondary w-full sm:w-auto justify-center">Batal</a>
                    <button type="submit" class="btn-primary w-full sm:w-auto justify-center">Simpan</button>
                </div>
            </form>
        </div>
    </section>
</x-admin-layout>
