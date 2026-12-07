<x-admin-layout
    title="Manajemen Hak Akses & Pengguna"
    subtitle="Kelola peran pengguna dan atur hak akses akun administrator serta alumni FST UIN Raden Intan Lampung."
>
    <!-- Status Notification Alert -->
    @if (session('status'))
        <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200/80 p-4 text-xs sm:text-sm text-emerald-800 flex items-center justify-between gap-3 shadow-2xs">
            <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-500 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="font-bold">{{ session('status') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-xs font-bold cursor-pointer">
                &times; Tutup
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200/80 p-4 text-xs sm:text-sm text-rose-800 shadow-2xs">
            @foreach ($errors->all() as $error)
                <p class="font-bold">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Top Metric Summary Cards -->
    <section class="grid gap-4 sm:grid-cols-3">
        <!-- 1. Total Pengguna -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#006CFF] ring-1 ring-blue-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pengguna</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $users->total() }} <span class="text-xs font-normal text-slate-400">akun</span></p>
            </div>
        </div>

        <!-- 2. Halaman Aktif -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 ring-1 ring-cyan-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Halaman Saat Ini</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $users->currentPage() }} <span class="text-xs font-normal text-slate-400">dari {{ $users->lastPage() }}</span></p>
            </div>
        </div>

        <!-- 3. Status Otoritas -->
        <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-purple-600 ring-1 ring-purple-500/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Otoritas Sistem</p>
                <p class="text-sm font-extrabold text-slate-900 mt-0.5">Role Admin & User Aktif</p>
            </div>
        </div>
    </section>

    <!-- Main Container: Search & Data Table -->
    <section class="rounded-3xl border border-slate-200/80 bg-white shadow-xs overflow-hidden">
        <!-- Search & Filter Bar -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Daftar Akun Pengguna</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ubah hak akses pengguna secara langsung antara Administrator dan Akun Alumni</p>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap sm:flex-nowrap items-center gap-2 max-w-md w-full sm:w-auto">
                <div class="relative flex-1 min-w-[180px]">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, email, atau NIM..."
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/80 py-2.5 pl-9 pr-3 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#006CFF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all"
                    >
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
                <button
                    type="submit"
                    class="shrink-0 px-4 py-2.5 rounded-2xl bg-[#006CFF] hover:bg-blue-600 text-white text-xs font-bold transition shadow-sm cursor-pointer"
                >
                    Cari
                </button>
                @if (request('search'))
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="shrink-0 px-3 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition cursor-pointer"
                        title="Reset Pencarian"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Table View for Desktop & Tablets -->
        <div class="overflow-x-auto hidden md:block">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">NIM / Identitas</th>
                        <th class="px-6 py-4 text-center">Peran Saat Ini</th>
                        <th class="px-6 py-4">Terdaftar</th>
                        <th class="px-6 py-4 text-center">Ubah Akses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- User Name & Email -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img
                                        src="{{ $user->avatar_url }}"
                                        alt="{{ $user->name }}"
                                        class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-100 shrink-0"
                                    >
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- NIM -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($user->nim)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                        <svg class="h-3 w-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                                        {{ $user->nim }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tanpa NIM</span>
                                @endif
                            </td>

                            <!-- Role Badge -->
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-purple-50 text-purple-700 border border-purple-200/80 uppercase tracking-wider">
                                        <svg class="h-3.5 w-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        Administrator
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-blue-50 text-[#006CFF] border border-blue-200/80 uppercase tracking-wider">
                                        <svg class="h-3.5 w-3.5 text-[#006CFF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                        Alumni
                                    </span>
                                @endif
                            </td>

                            <!-- Registered At -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500">
                                <p class="font-bold text-slate-700">{{ optional($user->created_at)->format('d M Y') ?? '-' }}</p>
                                <span class="text-[10px] text-slate-400">{{ optional($user->created_at)->diffForHumans() }}</span>
                            </td>

                            <!-- Role Action Form -->
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select
                                        name="role"
                                        class="rounded-xl border border-slate-200 bg-slate-50 py-1.5 px-3 text-xs font-bold text-slate-700 focus:border-[#006CFF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition"
                                    >
                                        <option value="user" @selected($user->role === 'user')>Alumni</option>
                                        <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                    </select>
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#006CFF] hover:bg-blue-600 text-white text-xs font-bold transition shadow-2xs hover:shadow-sm cursor-pointer"
                                        title="Simpan Perubahan Role"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Simpan</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <p class="mt-2 text-sm font-bold text-slate-700">Pengguna Tidak Ditemukan</p>
                                <p class="text-xs text-slate-400">Tidak ada data akun yang cocok dengan kata kunci "{{ request('search') }}".</p>
                                <a href="{{ route('admin.users.index') }}" class="mt-3 inline-block text-xs font-bold text-[#006CFF] hover:underline">
                                    Tampilkan Semua Pengguna &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View for Small Screens -->
        <div class="p-4 space-y-3.5 md:hidden">
            @forelse ($users as $user)
                <div class="p-4 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-200 shrink-0">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 text-sm truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-[#006CFF] border border-blue-200' }}">
                            {{ $user->role === 'admin' ? 'Admin' : 'Alumni' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-slate-200/60">
                        <span>NIM: <strong class="text-slate-700">{{ $user->nim ?: '-' }}</strong></span>
                        <span>{{ optional($user->created_at)->format('d M Y') }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-2 pt-1">
                        @csrf
                        @method('PUT')
                        <select name="role" class="flex-1 rounded-xl border border-slate-200 bg-white py-2 px-3 text-xs font-bold text-slate-700">
                            <option value="user" @selected($user->role === 'user')>Alumni</option>
                            <option value="admin" @selected($user->role === 'admin')>Admin</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#006CFF] text-white text-xs font-bold">
                            Simpan
                        </button>
                    </form>
                </div>
            @empty
                <div class="py-10 text-center">
                    <p class="text-sm font-bold text-slate-700">Pengguna Tidak Ditemukan</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Controls -->
        @if ($users->hasPages())
            <div class="p-4 sm:p-6 border-t border-slate-100 bg-slate-50/50">
                {{ $users->links() }}
            </div>
        @endif
    </section>
</x-admin-layout>
