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

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs sm:text-sm text-rose-800 space-y-1">
                        <p class="font-bold">Periksa kembali input kegiatan:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="field-label">Nama Kegiatan</label>
                        <input type="text" name="title" value="{{ old('title', $careerEvent->title) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Jenis Kegiatan</label>
                        <input type="text" name="event_type" value="{{ old('event_type', $careerEvent->event_type) }}" class="field-input" placeholder="Seminar, Webinar, Workshop, Pelatihan" required>
                        <x-input-error :messages="$errors->get('event_type')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Lokasi</label>
                        <input type="text" name="location" value="{{ old('location', $careerEvent->location) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('location')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Kuota</label>
                        <input type="number" name="quota" min="1" value="{{ old('quota', $careerEvent->quota) }}" class="field-input">
                        <x-input-error :messages="$errors->get('quota')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Mulai</label>
                        <input type="datetime-local" name="start_at" value="{{ old('start_at', optional($careerEvent->start_at)->format('Y-m-d\TH:i')) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('start_at')" class="mt-1" />
                    </div>
                    <div>
                        <label class="field-label">Selesai</label>
                        <input type="datetime-local" name="end_at" value="{{ old('end_at', optional($careerEvent->end_at)->format('Y-m-d\TH:i')) }}" class="field-input" required>
                        <x-input-error :messages="$errors->get('end_at')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <textarea name="description" rows="6" class="field-input" required>{{ old('description', $careerEvent->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" class="rounded border-slate-300 text-[#006CFF] focus:ring-[#006CFF]" @checked(old('is_published', $careerEvent->is_published ?? true))>
                    Publikasikan kegiatan
                </label>

                <div class="flex flex-col-reverse sm:flex-row gap-3">
                    <a href="{{ route('admin.events.index') }}" class="btn-secondary w-full sm:w-auto justify-center">Batal</a>
                    <button type="submit" class="btn-primary w-full sm:w-auto justify-center">Simpan</button>
                </div>
            </form>
        </div>
    </section>
</x-admin-layout>
