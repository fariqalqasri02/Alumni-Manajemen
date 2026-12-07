<section
    x-data="{
        showModal: false,
        cameraActive: false,
        capturedImage: null,
        stream: null,
        startCamera() {
            this.cameraActive = true;
            this.capturedImage = null;
            this.$nextTick(() => {
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 640 } } })
                        .then(mediaStream => {
                            this.stream = mediaStream;
                            const video = this.$refs.video;
                            if (video) {
                                video.srcObject = mediaStream;
                                video.play();
                            }
                        })
                        .catch(err => {
                            console.error('Camera access error:', err);
                            alert('Tidak dapat mengakses kamera. Pastikan izin kamera aktif pada browser.');
                            this.cameraActive = false;
                        });
                } else {
                    alert('Browser Anda tidak mendukung akses kamera langsung.');
                    this.cameraActive = false;
                }
            });
        },
        takeSnapshot() {
            const video = this.$refs.video;
            const canvas = this.$refs.canvas;
            if (video && canvas) {
                canvas.width = video.videoWidth || 480;
                canvas.height = video.videoHeight || 480;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                this.capturedImage = canvas.toDataURL('image/jpeg', 0.9);
                this.stopCamera();
            }
        },
        stopCamera() {
            if (this.stream) {
                this.stream.getTracks().forEach(track => track.stop());
                this.stream = null;
            }
            this.cameraActive = false;
        },
        closeModal() {
            this.stopCamera();
            this.capturedImage = null;
            this.showModal = false;
        }
    }"
>
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Informasi Profil Alumni</h2>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Perbarui foto profil, identitas, riwayat pendidikan, dan pekerjaan.</p>
        </div>
        @if (session('status') === 'avatar-updated')
            <div class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                <span>✓</span> Foto profil berhasil diperbarui!
            </div>
        @elseif (session('status') === 'avatar-deleted')
            <div class="inline-flex items-center gap-2 rounded-xl bg-amber-50 px-3.5 py-1.5 text-xs font-bold text-amber-700 border border-amber-200 self-start sm:self-auto">
                <span>✓</span> Foto profil telah dihapus.
            </div>
        @elseif (session('status') === 'profile-updated')
            <div class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                <span>✓</span> Data profil berhasil diperbarui!
            </div>
        @endif
    </header>

    <!-- Foto Profil Section (Interactive Photo with Pop-up Trigger) -->
    <div class="mt-6 p-5 rounded-3xl bg-slate-50/80 border border-slate-200/80 flex flex-col sm:flex-row items-center gap-5">
        <div class="relative group cursor-pointer" @click="showModal = true" title="Klik untuk mengubah foto profil">
            <img
                src="{{ $user->avatar_url }}"
                alt="{{ $user->name }}"
                class="h-24 w-24 sm:h-28 sm:w-28 rounded-full object-cover ring-4 ring-white shadow-md group-hover:scale-105 group-hover:ring-[#006CFF] transition-all duration-200"
            >
            <div class="absolute inset-0 rounded-full bg-slate-950/40 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center text-white transition-opacity duration-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="text-[10px] font-bold mt-1">Ubah Foto</span>
            </div>
            <button
                type="button"
                class="absolute bottom-0 right-0 flex h-8 w-8 items-center justify-center rounded-full bg-[#006CFF] text-white ring-2 ring-white shadow-sm hover:bg-[#0056D2]"
                title="Ubah Foto"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            </button>
        </div>

        <div class="text-center sm:text-left flex-1">
            <h3 class="text-base font-bold text-slate-800">{{ $user->name }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>
            <div class="mt-3 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                <button
                    type="button"
                    @click="showModal = true"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-bold text-[#006CFF] border border-blue-200 shadow-xs hover:bg-blue-50 transition cursor-pointer"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Ubah Foto Profil</span>
                </button>
                @if($user->avatar)
                    <form method="POST" action="{{ route('profile.avatar.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            onclick="return confirm('Hapus foto profil dan kembalikan ke avatar inisial?')"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-2 text-xs font-semibold text-rose-600 border border-rose-200 shadow-xs hover:bg-rose-50 transition cursor-pointer"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Hapus Foto</span>
                        </button>
                    </form>
                @endif
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Dukungan format JPG, PNG, atau WebP (maksimal 5MB).</p>
            <x-input-error class="mt-2" :messages="$errors->get('avatar_file')" />
            <x-input-error class="mt-2" :messages="$errors->get('avatar_camera')" />
        </div>
    </div>

    <!-- POP-UP MODAL UBAH FOTO (Kamera, Galeri, Hapus) -->
    <div
        x-show="showModal"
        x-cloak
        style="display: none;"
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
    >
        <div
            @click.away="closeModal()"
            class="relative w-full max-w-md max-h-[90vh] overflow-y-auto rounded-3xl bg-white p-5 sm:p-6 shadow-2xl border border-slate-100 transition-all"
        >
            <!-- Header Modal -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-[#006CFF]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-base font-extrabold text-slate-900">Ubah Foto Profil</h4>
                        <p class="text-xs text-slate-500">Pilih metode pengambilan foto</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="closeModal()"
                    class="flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="py-5 space-y-4">
                <!-- Live Camera View (When active) -->
                <div x-show="cameraActive" class="space-y-3">
                    <div class="relative overflow-hidden rounded-2xl bg-black aspect-square flex items-center justify-center border border-slate-200">
                        <video x-ref="video" autoplay playsinline class="w-full h-full object-cover"></video>
                        <canvas x-ref="canvas" class="hidden"></canvas>
                    </div>
                    <div class="flex items-center justify-center gap-3">
                        <button
                            type="button"
                            @click="takeSnapshot()"
                            class="inline-flex items-center gap-2 rounded-full bg-[#006CFF] px-6 py-2.5 text-xs font-bold text-white shadow-md shadow-blue-500/25 hover:bg-[#0056D2] cursor-pointer"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                            <span>Jepret Foto</span>
                        </button>
                        <button
                            type="button"
                            @click="stopCamera()"
                            class="rounded-full bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-200 cursor-pointer"
                        >
                            Batal Kamera
                        </button>
                    </div>
                </div>

                <!-- Snapshot Preview (When photo captured from camera) -->
                <div x-show="capturedImage && !cameraActive" class="space-y-3">
                    <p class="text-xs font-bold text-slate-700 text-center">Hasil Foto Kamera:</p>
                    <div class="relative overflow-hidden rounded-2xl aspect-square max-w-[240px] mx-auto border-2 border-[#006CFF] shadow-sm">
                        <img :src="capturedImage" alt="Snapshot" class="w-full h-full object-cover">
                    </div>
                    <form method="POST" action="{{ route('profile.avatar.update') }}" class="flex items-center justify-center gap-3">
                        @csrf
                        <input type="hidden" name="avatar_camera" :value="capturedImage">
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-full bg-[#006CFF] px-6 py-2.5 text-xs font-bold text-white shadow-md shadow-blue-500/25 hover:bg-[#0056D2] cursor-pointer"
                        >
                            <span>Gunakan Foto Ini</span>
                        </button>
                        <button
                            type="button"
                            @click="startCamera()"
                            class="rounded-full bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-200 cursor-pointer"
                        >
                            Ulangi
                        </button>
                    </form>
                </div>

                <!-- 3 Action Options (When not currently capturing) -->
                <div x-show="!cameraActive && !capturedImage" class="space-y-3">
                    <!-- Opsi 1: Ambil Foto Langsung dari Kamera -->
                    <button
                        type="button"
                        @click="startCamera()"
                        class="w-full flex items-center justify-between p-4 rounded-2xl border border-slate-200 hover:border-[#006CFF] bg-white hover:bg-blue-50/50 transition-all duration-200 group text-left cursor-pointer"
                    >
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-[#006CFF] group-hover:bg-[#006CFF] group-hover:text-white transition-colors">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <span class="block text-sm font-bold text-slate-900 group-hover:text-[#006CFF]">1. Ambil Foto dari Kamera</span>
                                <span class="text-xs text-slate-500">Buka kamera langsung untuk mengambil foto selfie</span>
                            </div>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#006CFF]">&rarr;</span>
                    </button>

                    <!-- Opsi 2: Ambil dari Galeri -->
                    <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" id="gallery-form">
                        @csrf
                        <input
                            type="file"
                            name="avatar_file"
                            id="avatar-gallery-input"
                            accept="image/*"
                            class="hidden"
                            @change="$el.closest('form').submit()"
                        >
                        <button
                            type="button"
                            onclick="document.getElementById('avatar-gallery-input').click()"
                            class="w-full flex items-center justify-between p-4 rounded-2xl border border-slate-200 hover:border-emerald-500 bg-white hover:bg-emerald-50/50 transition-all duration-200 group text-left cursor-pointer"
                        >
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-sm font-bold text-slate-900 group-hover:text-emerald-600">2. Ambil dari Galeri</span>
                                    <span class="text-xs text-slate-500">Pilih file foto dari galeri foto atau perangkat Anda</span>
                                </div>
                            </div>
                            <span class="text-slate-400 group-hover:text-emerald-600">&rarr;</span>
                        </button>
                    </form>

                    <!-- Opsi 3: Hapus Foto -->
                    @if($user->avatar)
                        <form method="POST" action="{{ route('profile.avatar.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')"
                                class="w-full flex items-center justify-between p-4 rounded-2xl border border-rose-200 hover:border-rose-500 bg-rose-50/50 hover:bg-rose-100/60 transition-all duration-200 group text-left cursor-pointer"
                            >
                                <div class="flex items-center gap-3.5">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </div>
                                    <div>
                                        <span class="block text-sm font-bold text-rose-700">3. Hapus Foto</span>
                                        <span class="text-xs text-rose-500">Hapus foto profil dan gunakan avatar inisial nama</span>
                                    </div>
                                </div>
                                <span class="text-rose-400">&rarr;</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button
                    type="button"
                    @click="closeModal()"
                    class="rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200 transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Form Data Diri Alumni -->
    <form method="post" action="{{ route('profile.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <x-input-label for="name" :value="'Nama Lengkap'" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>
            <div>
                <x-input-label for="email" :value="'Email'" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>
            <div>
                <x-input-label for="nim" :value="'NIM / Nomor Registrasi'" />
                <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full" :value="old('nim', $user->nim)" />
                <x-input-error class="mt-2" :messages="$errors->get('nim')" />
            </div>
            <div>
                <x-input-label for="phone" :value="'Nomor Telepon'" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
            <div>
                <x-input-label for="graduation_year" :value="'Tahun Lulus'" />
                <x-text-input id="graduation_year" name="graduation_year" type="number" class="mt-1 block w-full" :value="old('graduation_year', optional($user->profile)->graduation_year)" />
                <x-input-error class="mt-2" :messages="$errors->get('graduation_year')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="study_program" :value="'Program Studi'" />
                <x-text-input id="study_program" name="study_program" type="text" class="mt-1 block w-full" :value="old('study_program', optional($user->profile)->study_program)" />
                <x-input-error class="mt-2" :messages="$errors->get('study_program')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="address" :value="'Alamat'" />
                <textarea id="address" name="address" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-[#006CFF] focus:ring-[#006CFF]">{{ old('address', optional($user->profile)->address) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="education_history" :value="'Riwayat Pendidikan'" />
                <textarea id="education_history" name="education_history" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-[#006CFF] focus:ring-[#006CFF]">{{ old('education_history', optional($user->profile)->education_history) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('education_history')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="skills" :value="'Keterampilan'" />
                <textarea id="skills" name="skills" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-[#006CFF] focus:ring-[#006CFF]">{{ old('skills', optional($user->profile)->skills) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('skills')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="work_experience" :value="'Pengalaman Kerja'" />
                <textarea id="work_experience" name="work_experience" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-[#006CFF] focus:ring-[#006CFF]">{{ old('work_experience', optional($user->profile)->work_experience) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('work_experience')" />
            </div>
            <div>
                <x-input-label for="current_company" :value="'Perusahaan Saat Ini'" />
                <x-text-input id="current_company" name="current_company" type="text" class="mt-1 block w-full" :value="old('current_company', optional($user->profile)->current_company)" />
                <x-input-error class="mt-2" :messages="$errors->get('current_company')" />
            </div>
            <div>
                <x-input-label for="current_position" :value="'Posisi Saat Ini'" />
                <x-text-input id="current_position" name="current_position" type="text" class="mt-1 block w-full" :value="old('current_position', optional($user->profile)->current_position)" />
                <x-input-error class="mt-2" :messages="$errors->get('current_position')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="linkedin_url" :value="'URL LinkedIn'" />
                <x-text-input id="linkedin_url" name="linkedin_url" type="url" placeholder="https://www.linkedin.com/in/username" class="mt-1 block w-full" :value="old('linkedin_url', optional($user->profile)->linkedin_url)" />
                <x-input-error class="mt-2" :messages="$errors->get('linkedin_url')" />
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <x-primary-button class="w-full sm:w-auto justify-center">Simpan Profil</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p class="text-sm font-semibold text-emerald-600">✓ Data profil berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
