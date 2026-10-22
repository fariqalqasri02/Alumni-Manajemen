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

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="field-label">Judul</label>
                        <input type="text" name="title" value="{{ old('title', $jobVacancy->title) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Perusahaan</label>
                        <input type="text" name="company" value="{{ old('company', $jobVacancy->company) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $jobVacancy->location) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Tipe Pekerjaan</label>
                        <select name="employment_type" class="field-input">
                            @foreach (['full-time', 'part-time', 'internship', 'contract'] as $type)
                                <option value="{{ $type }}" @selected(old('employment_type', $jobVacancy->employment_type ?: 'full-time') === $type)>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label">Gaji Minimum</label>
                        <input type="number" step="0.01" name="salary_min" value="{{ old('salary_min', $jobVacancy->salary_min) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Gaji Maksimum</label>
                        <input type="number" step="0.01" name="salary_max" value="{{ old('salary_max', $jobVacancy->salary_max) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Deadline</label>
                        <input type="date" name="deadline" value="{{ old('deadline', optional($jobVacancy->deadline)->format('Y-m-d')) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Link Lamaran</label>
                        <input type="url" name="application_link" value="{{ old('application_link', $jobVacancy->application_link) }}" class="field-input">
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <textarea name="description" rows="5" class="field-input">{{ old('description', $jobVacancy->description) }}</textarea>
                </div>

                <div>
                    <label class="field-label">Persyaratan</label>
                    <textarea name="requirements" rows="5" class="field-input">{{ old('requirements', $jobVacancy->requirements) }}</textarea>
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $jobVacancy->is_published ?? true))>
                    Publikasikan lowongan
                </label>

                <div class="flex gap-3">
                    <button class="btn-primary">Simpan</button>
                    <a href="{{ route('admin.jobs.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
</x-admin-layout>
