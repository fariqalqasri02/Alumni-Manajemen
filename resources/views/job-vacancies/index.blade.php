@if ($isAdminContext)
    <x-admin-layout title="Kelola Lowongan Kerja" subtitle="Pantau, saring, dan kelola publikasi lowongan karir yang tersedia bagi alumni FST.">
        <x-slot name="actions">
            <a href="{{ route('admin.jobs.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-[#006CFF] hover:bg-blue-600 transition shadow-sm shadow-blue-500/20">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Lowongan</span>
            </a>
        </x-slot>

        @if (session('status'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200/80 p-4 text-xs sm:text-sm text-emerald-800 flex items-center gap-2.5 shadow-2xs">
                <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-bold">{{ session('status') }}</span>
            </div>
        @endif

        <section class="rounded-3xl border border-slate-200/80 bg-white shadow-xs overflow-hidden">
            <div class="p-5 sm:p-6 space-y-6">
                <!-- Search & Employment Type Filter -->
                <form method="GET" action="{{ route('admin.jobs.index') }}" class="grid gap-3 sm:grid-cols-4 rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                    <div class="relative sm:col-span-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari jabatan, perusahaan, lokasi..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#006CFF] focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>
                    <select name="employment_type" class="rounded-xl border border-slate-200 bg-white py-2 px-3 text-xs sm:text-sm text-slate-700 focus:border-[#006CFF] focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Tipe Kerja</option>
                        @foreach (['full-time', 'part-time', 'internship', 'contract'] as $type)
                            <option value="{{ $type }}" @selected(request('employment_type') === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#006CFF] hover:bg-blue-600 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                            Saring
                        </button>
                        @if (request('search') || request('employment_type'))
                            <a href="{{ route('admin.jobs.index') }}" class="px-3 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Job Vacancies List -->
                <div class="space-y-4">
                    @forelse ($jobVacancies as $job)
                        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:border-blue-300 hover:shadow-xs transition duration-150">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="space-y-2 flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900">{{ $job->title }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $job->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                            {{ $job->is_published ? 'Published' : 'Draft' }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[#006CFF] border border-blue-100">
                                            {{ ucfirst($job->employment_type) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 font-medium flex flex-wrap items-center gap-2">
                                        <span>🏢 <strong>{{ $job->company }}</strong></span>
                                        <span>&middot;</span>
                                        <span>📍 {{ $job->location }}</span>
                                        @if ($job->salary_min !== null && $job->salary_max !== null)
                                            <span>&middot;</span>
                                            <span class="text-emerald-600 font-bold">💰 Rp {{ number_format((float) $job->salary_min, 0, ',', '.') }} - Rp {{ number_format((float) $job->salary_max, 0, ',', '.') }}</span>
                                        @elseif ($job->salary_min !== null)
                                            <span>&middot;</span>
                                            <span class="text-emerald-600 font-bold">💰 Mulai Rp {{ number_format((float) $job->salary_min, 0, ',', '.') }}</span>
                                        @elseif ($job->salary_max !== null)
                                            <span>&middot;</span>
                                            <span class="text-emerald-600 font-bold">💰 Hingga Rp {{ number_format((float) $job->salary_max, 0, ',', '.') }}</span>
                                        @endif
                                        @if ($job->deadline)
                                            <span>&middot;</span>
                                            <span class="text-rose-600">⏰ Deadline: {{ $job->deadline->format('d M Y') }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs leading-relaxed text-slate-600 pt-1 line-clamp-2">{{ $job->description }}</p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0 self-end lg:self-start">
                                    <a
                                        href="{{ route('admin.jobs.edit', $job) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-700 bg-white hover:bg-blue-50 hover:text-[#006CFF] border border-slate-200 transition shadow-2xs"
                                    >
                                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 transition cursor-pointer"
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
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-700">Belum Ada Lowongan</p>
                            <p class="text-xs text-slate-400">Tidak ada data lowongan yang sesuai kriteria pencarian.</p>
                        </div>
                    @endforelse
                </div>

                @if ($jobVacancies->hasPages())
                    <div class="pt-4 border-t border-slate-100">
                        {{ $jobVacancies->links() }}
                    </div>
                @endif
            </div>
        </section>
    </x-admin-layout>
@else
    <x-app-layout>
        <x-slot name="header">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Informasi Lowongan Kerja</h2>
                    <p class="text-sm text-slate-500">Cari, filter, dan pantau lowongan dari perusahaan mitra.</p>
                </div>
            </div>
        </x-slot>

        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-5 sm:space-y-6 px-4 sm:px-6 lg:px-8">
                <form method="GET" action="{{ route('jobs.index') }}" class="grid gap-3 rounded-3xl border border-slate-100 bg-white p-4 sm:p-5 shadow-sm md:grid-cols-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari jabatan, perusahaan, lokasi..." class="rounded-2xl border-slate-200 px-4 py-2.5 sm:py-3 text-sm focus:border-[#006CFF] focus:ring-[#006CFF] md:col-span-2">
                    <select name="employment_type" class="rounded-2xl border-slate-200 px-4 py-2.5 sm:py-3 text-sm focus:border-[#006CFF] focus:ring-[#006CFF]">
                        <option value="">Semua tipe pekerjaan</option>
                        @foreach (['full-time', 'part-time', 'internship', 'contract'] as $type)
                            <option value="{{ $type }}" @selected(request('employment_type') === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="btn-primary flex-1">Cari Lowongan</button>
                        @if (request('search') || request('employment_type'))
                            <a href="{{ route('jobs.index') }}" class="btn-secondary px-4 py-2.5">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="space-y-4">
                    @forelse ($jobVacancies as $job)
                        <div class="gojek-card gojek-card-interactive">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-lg sm:text-xl font-bold text-slate-900">{{ $job->title }}</h3>
                                        <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#006CFF] border border-blue-100">
                                            {{ ucfirst($job->employment_type) }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs sm:text-sm text-slate-500 font-medium">{{ $job->company }} &middot; {{ $job->location }}</p>
                                    <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($job->description, 180) }}</p>
                                </div>
                                <div class="flex shrink-0">
                                    <a href="{{ route('jobs.show', $job) }}" class="btn-primary w-full sm:w-auto justify-center">Lihat Detail &rarr;</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-8 text-center text-sm text-slate-500 shadow-sm">
                            Belum ada lowongan yang tersedia dengan kriteria pencarian ini.
                        </div>
                    @endforelse
                </div>

                {{ $jobVacancies->links() }}
            </div>
        </div>
    </x-app-layout>
@endif
