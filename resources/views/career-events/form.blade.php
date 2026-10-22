<x-admin-layout
    :title="$careerEvent->exists ? 'Edit kegiatan karier' : 'Tambah kegiatan karier'"
    subtitle="Lengkapi informasi agenda agar dapat dipublikasikan dan dipantau melalui workspace admin.">
    <section class="admin-panel">
        <div class="admin-panel-body">
            <form method="POST" action="{{ $action }}" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="field-label">Nama Kegiatan</label>
                        <input type="text" name="title" value="{{ old('title', $careerEvent->title) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Jenis Kegiatan</label>
                        <input type="text" name="event_type" value="{{ old('event_type', $careerEvent->event_type) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $careerEvent->location) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Kuota</label>
                        <input type="number" name="quota" value="{{ old('quota', $careerEvent->quota) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Mulai</label>
                        <input type="datetime-local" name="start_at" value="{{ old('start_at', optional($careerEvent->start_at)->format('Y-m-d\TH:i')) }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label">Selesai</label>
                        <input type="datetime-local" name="end_at" value="{{ old('end_at', optional($careerEvent->end_at)->format('Y-m-d\TH:i')) }}" class="field-input">
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <textarea name="description" rows="6" class="field-input">{{ old('description', $careerEvent->description) }}</textarea>
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $careerEvent->is_published ?? true))>
                    Publikasikan kegiatan
                </label>

                <div class="flex gap-3">
                    <button class="btn-primary">Simpan</button>
                    <a href="{{ route('admin.events.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
</x-admin-layout>
