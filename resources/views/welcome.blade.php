<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Manajemen Alumni</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="text-slate-900">
        @php
            $facultyLogo = asset('assets/logo uinril.png');
            $heroBackground = asset('assets/fakultas-saintek-hd.jpg');
            $localCampusPhoto = public_path('images/faculty/campus-building.jpg');
            $campusPhoto = file_exists($localCampusPhoto) ? asset('images/faculty/campus-building.jpg') : null;

            $services = [
                [
                    'title' => 'Pendataan Alumni',
                    'copy' => 'Portal membantu fakultas menghimpun profil lulusan, riwayat singkat, dan informasi profesi secara lebih tertata.',
                ],
                [
                    'title' => 'Informasi Karier',
                    'copy' => 'Lowongan, agenda pengembangan karier, serta informasi peluang kolaborasi dapat dipublikasikan dalam satu kanal resmi.',
                ],
                [
                    'title' => 'Tracer Study',
                    'copy' => 'Pengumpulan data lulusan dilakukan untuk mendukung evaluasi mutu akademik dan penguatan layanan kelembagaan.',
                ],
            ];

            $reasons = [
                'Integrasi sains, teknologi, dan nilai keislaman mendorong lulusan yang adaptif terhadap perkembangan zaman.',
                'Jejaring alumni memperkuat hubungan antara dunia akademik, dunia kerja, dan kebutuhan pengembangan institusi.',
                'Portal ini menghadirkan ruang komunikasi yang lebih rapi untuk kegiatan, data lulusan, dan informasi karier.',
            ];

            $studyAreas = [
                [
                    'number' => '01',
                    'title' => 'Sistem Informasi',
                    'tagline' => 'Rekayasa Perangkat Lunak & Enterprise Data',
                    'badge' => 'Digital Architecture',
                    'color' => 'blue',
                    'copy' => 'Program dan layanan digital di lingkungan fakultas disinergikan melalui rekayasa perangkat lunak modern, arsitektur enterprise, manajemen basis data, serta transformasi sistem yang terukur.',
                    'tags' => ['Software Engineering', 'Enterprise Architecture', 'Web & Cloud', 'UI/UX Design'],
                ],
                [
                    'number' => '02',
                    'title' => 'Sains Data',
                    'tagline' => 'Kecerdasan Buatan & Analisis Prediktif',
                    'badge' => 'Artificial Intelligence',
                    'color' => 'sky',
                    'copy' => 'Kemampuan analitik mendalam, machine learning, pengolahan big data, dan pemodelan prediktif sebagai fondasi riset terapan serta pemecahan masalah nyata di industri.',
                    'tags' => ['Machine Learning', 'Big Data Analytics', 'Predictive Modeling', 'Business Intelligence'],
                ],
                [
                    'number' => '03',
                    'title' => 'Kimia',
                    'tagline' => 'Riset Material, Laboratorium & QA/QC Industri',
                    'badge' => 'Applied Chemistry',
                    'color' => 'indigo',
                    'copy' => 'Keilmuan kimia analitik dan material maju yang mendukung pengujian laboratorium, kendali mutu (QA/QC), riset formulasi, dan pengembangan solusi ramah lingkungan.',
                    'tags' => ['Analisis Laboratorium', 'Material Maju', 'Quality Assurance (QA)', 'Formulasi Industri'],
                ],
                [
                    'number' => '04',
                    'title' => 'Biologi',
                    'tagline' => 'Bioteknologi, Konservasi & Sains Hayati',
                    'badge' => 'Bioscience & Biotech',
                    'color' => 'emerald',
                    'copy' => 'Mengeksplorasi keanekaragaman hayati nusantara melalui bioteknologi lingkungan, mikrobiologi terapan, ketahanan pangan, dan inovasi sains kehidupan berkelanjutan.',
                    'tags' => ['Bioteknologi Lingkungan', 'Mikrobiologi Terapan', 'Biodiversitas Hayati', 'Bio-Inovasi'],
                ],
            ];

            $stats = $landingStats ?? [
                'alumni' => 0,
                'employed' => 0,
                'tracer' => 0,
            ];

            $showcaseProfiles = [
                [
                    'name' => 'Hana Hanifah',
                    'program' => 'Sistem Informasi',
                    'company' => 'Gojek',
                    'company_logo' => 'gojek',
                    'role' => 'Software Engineer',
                    'location' => 'Jakarta',
                    'category' => 'Bekerja Sesuai Bidang',
                    'cohort' => '2022',
                    'initials' => 'SI',
                    'tone' => 'blue',
                    'photo' => asset('assets/dummy-alumni-1.svg'),
                    'quote' => 'Fondasi logika algoritma dan arsitektur sistem informasi dari perkuliahan di FST sangat relevan saat membangun sistem backend dengan skala jutaan pengguna.',
                    'bio' => 'Berkarier di bidang pengembangan perangkat lunak, membangun layanan digital, integrasi API, dan sistem informasi yang digunakan pada lingkungan bisnis berskala besar.',
                ],
                [
                    'name' => 'Nabila Putri',
                    'program' => 'Sistem Informasi',
                    'company' => 'Bank Central Asia (BCA)',
                    'company_logo' => 'bca',
                    'role' => 'Data Analyst',
                    'location' => 'Jakarta',
                    'category' => 'Bekerja Sesuai Bidang',
                    'cohort' => '2021',
                    'initials' => 'DA',
                    'tone' => 'cyan',
                    'photo' => asset('assets/dummy-alumni-2.svg'),
                    'quote' => 'Mata kuliah analitik data dan basis data di FST membekali saya kemampuan menerjemahkan jutaan data transaksi perbankan menjadi keputusan bisnis yang presisi.',
                    'bio' => 'Mengolah data operasional dan bisnis menjadi insight, dashboard, dan rekomendasi berbasis data untuk mendukung pengambilan keputusan.',
                ],
                [
                    'name' => 'Ikhsan Mardika',
                    'program' => 'Biologi',
                    'company' => 'Bio Farma',
                    'company_logo' => 'biofarma',
                    'role' => 'Research Assistant',
                    'location' => 'Bandung',
                    'category' => 'Bekerja Sesuai Bidang',
                    'cohort' => '2020',
                    'initials' => 'BR',
                    'tone' => 'emerald',
                    'photo' => asset('assets/dummy-alumni-5.svg'),
                    'quote' => 'Pengalaman riset laboratorium biologi di kampus membiasakan saya dengan metode aseptis dan standar riset farmasi bertaraf internasional.',
                    'bio' => 'Mendukung kegiatan riset biologi, pengujian sampel, pengolahan data laboratorium, dan dokumentasi hasil penelitian.',
                ],
                [
                    'name' => 'Siti Aisyah',
                    'program' => 'Kimia',
                    'company' => 'Kalbe Farma',
                    'company_logo' => 'kalbe',
                    'role' => 'Quality Control Analyst',
                    'location' => 'Cikarang',
                    'category' => 'Bekerja Sesuai Bidang',
                    'cohort' => '2022',
                    'initials' => 'QC',
                    'tone' => 'teal',
                    'photo' => asset('assets/dummy-alumni-6.svg'),
                    'quote' => 'Praktikum kimia analitik dan bimbingan dosen FST membuat saya cepat beradaptasi dengan instrumen laboratorium industri obat-obatan terkemuka.',
                    'bio' => 'Berperan dalam pengujian kualitas produk, validasi prosedur laboratorium, dan pemantauan standar mutu pada industri berbasis kimia & farmasi.',
                ],
                [
                    'name' => 'Rizky Pratama',
                    'program' => 'Sains Data',
                    'company' => 'Telkom Indonesia',
                    'company_logo' => 'telkom',
                    'role' => 'AI Engineer',
                    'location' => 'Bandung',
                    'category' => 'Bekerja Sesuai Bidang',
                    'cohort' => '2021',
                    'initials' => 'RP',
                    'tone' => 'amber',
                    'photo' => asset('assets/dummy-alumni-3.svg'),
                    'quote' => 'Kurikulum sains data FST yang adaptif terhadap tren kecerdasan buatan menjadi akselerator karier saya dalam memodelkan AI untuk enterprise skala nasional.',
                    'bio' => 'Mengembangkan pipeline machine learning dan solusi artificial intelligence untuk efisiensi operasional telekomunikasi digital.',
                ],
                [
                    'name' => 'Dinda Lestari',
                    'program' => 'Sistem Informasi',
                    'company' => 'Tokopedia',
                    'company_logo' => 'tokopedia',
                    'role' => 'Product Manager',
                    'location' => 'Jakarta',
                    'category' => 'Bekerja Sesuai Bidang',
                    'cohort' => '2023',
                    'initials' => 'DL',
                    'tone' => 'orange',
                    'photo' => asset('assets/dummy-alumni-4.svg'),
                    'quote' => 'Kombinasi pemahaman teknologi dan pola pikir pemecahan masalah dari kampus sangat membantu saya merancang produk yang dicintai jutaan pengguna.',
                    'bio' => 'Menjembatani tim rekayasa perangkat lunak dan bisnis dalam merilis fitur-fitur platform e-commerce yang inovatif.',
                ],
            ];
        @endphp

        <div class="landing-page landing-saintek-page min-h-screen overflow-x-hidden">
            <header x-data="{ mobileNavOpen: false }" class="landing-navbar landing-saintek-navbar sticky top-0 z-50">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3.5 sm:px-6 sm:py-4 lg:px-8">
                    <a href="#beranda" class="flex items-center gap-3 min-w-0">
                        <img src="{{ $facultyLogo }}" alt="Logo UIN Raden Intan Lampung" class="h-10 w-10 shrink-0 rounded-full bg-white/10 object-contain p-1 sm:h-12 sm:w-12 sm:p-1.5">
                        <div class="min-w-0">
                            <h1 class="text-xs font-bold leading-snug text-white sm:text-base lg:text-lg line-clamp-2 sm:line-clamp-none">
                                Fakultas Sains dan Teknologi <span class="hidden sm:inline">UIN Raden Intan Lampung</span>
                                <span class="block text-[10px] font-semibold text-cyan-200 sm:hidden">UIN Raden Intan Lampung</span>
                            </h1>
                        </div>
                    </a>

                    <nav class="hidden items-center gap-2 lg:flex">
                        <a href="#beranda" class="landing-navbar-link">Beranda</a>
                        <a href="#profil" class="landing-navbar-link">Profil</a>
                        <a href="#statistik" class="landing-navbar-link">Statistik</a>
                        <a href="#jejak-alumni" class="landing-navbar-link">Alumni</a>
                        <a href="#layanan" class="landing-navbar-link">Layanan</a>
                        <a href="#karier" class="landing-navbar-link">Karier</a>
                        <a href="#kontak" class="landing-navbar-link">Kontak</a>
                    </nav>

                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        @auth
                            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="inline-flex items-center justify-center rounded-full bg-white px-4 py-1.5 sm:px-5 sm:py-2 text-xs sm:text-sm font-bold text-[#05395c] shadow-sm transition hover:bg-cyan-50">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 sm:px-5 sm:py-2 text-xs sm:text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center rounded-full bg-white px-5 py-2 text-sm font-bold text-[#05395c] shadow-sm transition hover:bg-cyan-50">
                                Registrasi
                            </a>
                        @endauth

                        <button
                            type="button"
                            @click="mobileNavOpen = !mobileNavOpen"
                            class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white hover:bg-white/20 transition"
                            aria-label="Buka Navigasi"
                            :aria-expanded="mobileNavOpen"
                        >
                            <svg x-show="!mobileNavOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            <svg x-show="mobileNavOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation Dropdown -->
                <div
                    x-show="mobileNavOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    @click.outside="mobileNavOpen = false"
                    class="lg:hidden border-t border-white/10 bg-[#04233b]/98 px-4 py-4 space-y-3"
                >
                    <div class="grid grid-cols-2 gap-1.5">
                        <a href="#beranda" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10">Beranda</a>
                        <a href="#profil" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10">Profil</a>
                        <a href="#statistik" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10">Statistik</a>
                        <a href="#jejak-alumni" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10">Jejak Alumni</a>
                        <a href="#layanan" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10">Layanan</a>
                        <a href="#karier" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10">Karier</a>
                        <a href="#kontak" @click="mobileNavOpen = false" class="rounded-xl px-3 py-2 text-xs font-semibold text-white/90 hover:bg-white/10 col-span-2">Kontak & Lokasi</a>
                    </div>
                    @guest
                        <div class="pt-3 border-t border-white/10 grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}" class="flex items-center justify-center rounded-xl border border-white/25 bg-white/10 py-2.5 text-xs font-bold text-white">Masuk</a>
                            <a href="{{ route('register') }}" class="flex items-center justify-center rounded-xl bg-white py-2.5 text-xs font-bold text-[#05395c]">Registrasi</a>
                        </div>
                    @endguest
                </div>
            </header>

            <main>
                <!-- Sticky Hero Section (Curtain Roll Backdrop) -->
                <section id="beranda" class="landing-saintek-hero landing-hero-sticky sticky top-0 z-10 min-h-[580px] lg:min-h-[calc(100vh-76px)] overflow-hidden">
                    <!-- Parallax Hero Background Layer -->
                    <div
                        class="landing-saintek-hero-bg absolute inset-0 -top-24 -bottom-24 pointer-events-none will-change-transform"
                        data-parallax-hero-bg
                        style="background-image: url('{{ $heroBackground }}'); background-position: center 25%; background-size: cover;"
                    ></div>
                    <div class="landing-saintek-hero-overlay"></div>

                    <!-- Ambient Floating Parallax Glow Orb -->
                    <div class="pointer-events-none absolute -top-12 -left-12 h-80 w-80 rounded-full bg-cyan-400/15 blur-3xl" data-parallax-speed="0.25" aria-hidden="true"></div>

                    <div class="landing-hero-content relative z-10 mx-auto flex min-h-[500px] sm:min-h-[540px] max-w-7xl items-center px-4 py-12 sm:px-6 sm:py-20 lg:px-8">
                        <div class="max-w-2xl lg:max-w-3xl" data-reveal data-parallax-speed="0.06">
                            <h2 class="text-3xl font-extrabold uppercase leading-tight text-white drop-shadow-md sm:text-5xl lg:text-6xl">
                                Koneksi Nyata,
                                <br>Masa Depan Hebat
                            </h2>

                            <div class="landing-saintek-outline mt-4 sm:mt-5 inline-flex items-center gap-3">
                                <span class="text-3xl font-black uppercase text-white sm:text-6xl lg:text-7xl">Satu Sinergi</span>
                            </div>

                            <p class="mt-5 sm:mt-7 max-w-2xl text-sm sm:text-lg leading-relaxed text-blue-50/95 drop-shadow">
                                Selamat datang di wadah kolaborasi alumni <strong>Fakultas Sains dan Teknologi UIN Raden Intan Lampung</strong>. Pererat jejaring profesional lintas angkatan, akses peluang karier terkurasi, dan berpartisipasi dalam pengisian Tracer Study untuk kemajuan almamater tercinta.
                            </p>

                            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                @auth
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="landing-saintek-primary-btn">
                                        Buka Dashboard Portal &rarr;
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="landing-saintek-primary-btn">
                                        Daftar Akun Alumni &rarr;
                                    </a>
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-white/35 bg-white/15 px-7 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/25">
                                        Masuk ke Portal
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Rolling Curtain Wrapper covering the Sticky Hero -->
                <div class="landing-roll-curtain relative z-20 bg-white">
                    <section id="profil" class="landing-saintek-section relative overflow-hidden bg-white">
                        <!-- Ambient Parallax Orbs -->
                        <div class="pointer-events-none absolute -left-20 top-20 h-80 w-80 rounded-full bg-blue-200/25 blur-3xl" data-parallax-speed="0.2" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -right-20 bottom-10 h-96 w-96 rounded-full bg-cyan-200/20 blur-3xl" data-parallax-speed="-0.15" aria-hidden="true"></div>

                        <div class="relative z-10 mx-auto grid max-w-7xl gap-8 px-4 py-16 sm:px-6 lg:grid-cols-[0.92fr_1.08fr] lg:px-8 lg:py-20 items-start">
                            <div class="lg:sticky lg:top-28 lg:self-start" data-reveal data-parallax-speed="0.04">
                                <p class="kicker-wide text-[#006CFF]">Kenapa Sains dan Teknologi?</p>
                                <h3 class="mt-4 text-4xl font-black leading-tight text-slate-800 sm:text-5xl">Membangun jejaring alumni untuk keberlanjutan akademik.</h3>
                                <p class="mt-6 text-base leading-8 text-slate-600 sm:text-lg">
                                    Sains dan teknologi menjadi fondasi penting dalam menjawab tantangan zaman. Melalui portal alumni, fakultas memiliki ruang yang lebih kuat untuk memelihara hubungan dengan para lulusan, memperluas kolaborasi, dan menghadirkan data yang bermanfaat bagi pengembangan program studi serta institusi secara keseluruhan.
                                </p>
                            </div>

                        <div class="grid gap-4" data-reveal data-parallax-speed="-0.03">
                            @foreach ($reasons as $reason)
                                <div class="landing-saintek-reason-card">
                                    <span class="landing-saintek-reason-dot"></span>
                                    <p class="text-sm leading-7 text-slate-700 sm:text-base">{{ $reason }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- SECTION BARU: STATISTIK & CAPAIAN ALUMNI (Dengan Perhitungan Scroll Otomatis) -->
                <section id="statistik" class="landing-saintek-section relative overflow-hidden bg-gradient-to-b from-white via-slate-50/80 to-white">
                    <!-- Ambient Parallax Orbs -->
                    <div class="pointer-events-none absolute -left-20 top-1/4 h-80 w-80 rounded-full bg-blue-200/25 blur-3xl" data-parallax-speed="0.18" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-20 bottom-1/4 h-72 w-72 rounded-full bg-sky-200/20 blur-3xl" data-parallax-speed="-0.15" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
                        <div class="grid gap-12 lg:grid-cols-[0.92fr_1.08fr] lg:items-center">
                            <div data-reveal data-parallax-speed="0.04">
                                <p class="kicker-wide text-[#006CFF]">Statistik & Capaian</p>
                                <h3 class="mt-4 text-4xl font-black leading-tight text-slate-800 sm:text-5xl">
                                    Alumni terhubung dengan ekosistem industri.
                                </h3>
                                <p class="mt-6 text-base leading-8 text-slate-600 sm:text-lg">
                                    Portal ini menampilkan representasi alumni yang bekerja sesuai bidang, perkembangan karier lulusan, dan kontribusi alumni di perusahaan maupun lembaga ternama secara transparan dan akurat.
                                </p>
                                <div class="mt-6 flex items-center gap-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Pembaruan Data Real-Time Berbasis Sistem</span>
                                </div>
                            </div>

                            <!-- 3 Animated Count-Up Stat Cards (Perhitungan Otomatis saat di-scroll) -->
                            <div class="grid gap-5 sm:grid-cols-3" data-reveal>
                                <!-- Card 1: Total Alumni -->
                                <div data-stat-card class="group rounded-3xl border border-slate-200/90 bg-white p-6 shadow-lg shadow-blue-900/5 transition duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/10">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 mb-5 group-hover:scale-110 transition duration-300">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    </div>
                                    <div class="flex items-baseline gap-1">
                                        <p class="text-4xl sm:text-5xl font-black text-[#006CFF]" data-counter-target="{{ $stats['alumni'] }}">0</p>
                                        <span class="text-lg font-bold text-blue-400">+</span>
                                    </div>
                                    <p class="mt-2 text-sm font-bold text-slate-800">Total alumni</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Lulusan terdaftar di sistem</p>
                                    <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div data-stat-progress="100%" class="h-full rounded-full bg-blue-600 transition-all duration-1000 ease-out" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <!-- Card 2: Alumni Bekerja -->
                                <div data-stat-card class="group rounded-3xl border border-slate-200/90 bg-white p-6 shadow-lg shadow-blue-900/5 transition duration-300 hover:-translate-y-1 hover:border-sky-300 hover:shadow-xl hover:shadow-sky-500/10">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 mb-5 group-hover:scale-110 transition duration-300">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div class="flex items-baseline gap-1">
                                        <p class="text-4xl sm:text-5xl font-black text-[#006CFF]" data-counter-target="{{ $stats['employed'] }}">0</p>
                                        <span class="text-lg font-bold text-sky-400">+</span>
                                    </div>
                                    <p class="mt-2 text-sm font-bold text-slate-800">Alumni bekerja</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Terserap dunia industri</p>
                                    <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div data-stat-progress="{{ $stats['alumni'] > 0 ? round(($stats['employed'] / $stats['alumni']) * 100) : 60 }}%" class="h-full rounded-full bg-sky-500 transition-all duration-1000 ease-out" style="width: 0%;"></div>
                                    </div>
                                </div>

                                <!-- Card 3: Tracer Study Terisi -->
                                <div data-stat-card class="group rounded-3xl border border-slate-200/90 bg-white p-6 shadow-lg shadow-blue-900/5 transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-500/10">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 mb-5 group-hover:scale-110 transition duration-300">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </div>
                                    <div class="flex items-baseline gap-1">
                                        <p class="text-4xl sm:text-5xl font-black text-[#006CFF]" data-counter-target="{{ $stats['tracer'] }}">0</p>
                                        <span class="text-lg font-bold text-emerald-400">+</span>
                                    </div>
                                    <p class="mt-2 text-sm font-bold text-slate-800">Tracer study terisi</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Survei evaluasi berkala</p>
                                    <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div data-stat-progress="{{ $stats['alumni'] > 0 ? round(($stats['tracer'] / $stats['alumni']) * 100) : 60 }}%" class="h-full rounded-full bg-emerald-500 transition-all duration-1000 ease-out" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION JEJAK ALUMNI (Showcase Profil & Infinite Marquee) -->
                <section id="jejak-alumni" class="landing-saintek-section landing-saintek-alumni-section relative overflow-hidden bg-white">
                    <!-- Ambient Parallax Orbs -->
                    <div class="pointer-events-none absolute right-10 top-1/4 h-80 w-80 rounded-full bg-blue-300/20 blur-3xl" data-parallax-speed="0.22" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -left-10 bottom-1/4 h-72 w-72 rounded-full bg-indigo-200/20 blur-3xl" data-parallax-speed="-0.18" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                        <div class="text-center max-w-3xl mx-auto" data-reveal data-parallax-speed="0.04">
                            <p class="kicker-wide text-[#006CFF]">Jejak & Kiprah Alumni</p>
                            <h3 class="mt-3 text-4xl font-black leading-tight text-slate-800 sm:text-5xl">
                                Rekam Jejak Karier di Ekosistem Industri
                            </h3>
                            <p class="mt-4 text-base leading-8 text-slate-600 sm:text-lg">
                                Lulusan Fakultas Sains dan Teknologi berkiprah aktif di berbagai sektor industri digital, perusahaan teknologi, riset, instansi pemerintahan, dan wirausaha kreatif.
                            </p>
                        </div>

                        <!-- Continuous Running Marquee Container (Clean Without Bar) -->
                        <div id="alumni-marquee-container" class="alumni-marquee-container relative -mx-4 mt-12 overflow-hidden py-4 sm:-mx-6 lg:-mx-8" data-reveal>
                            <!-- Subtle Edge Gradients for seamless infinite fade -->
                            <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 sm:w-24 bg-gradient-to-r from-white to-transparent"></div>
                            <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 sm:w-24 bg-gradient-to-l from-[#eef7ff] to-transparent"></div>

                            <div class="alumni-marquee-track">
                                @for ($i = 0; $i < 2; $i++)
                                    <div class="alumni-marquee-group" {{ $i === 1 ? 'aria-hidden="true"' : '' }}>
                                        @foreach ($showcaseProfiles as $profile)
                                            <article class="alumni-card flex w-[290px] sm:w-[390px] flex-shrink-0 flex-col justify-between rounded-3xl border border-slate-200/90 bg-white p-5 sm:p-6 shadow-md shadow-blue-500/5 transition duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/10">
                                                <div>
                                                    <!-- Profile Header: Avatar + Name + Role + Prodi -->
                                                    <div class="flex items-center gap-3.5">
                                                        <div class="h-14 w-14 flex-shrink-0 overflow-hidden rounded-full border-2 border-white shadow-md ring-2 ring-slate-100 landing-saintek-person-photo-{{ $profile['tone'] }}">
                                                            <img src="{{ $profile['photo'] }}" alt="Foto {{ $profile['name'] }}" class="h-full w-full object-cover">
                                                        </div>
                                                        <div class="min-w-0 flex-1">
                                                            <h4 class="text-base font-bold text-slate-900 leading-snug truncate">{{ $profile['name'] }}</h4>
                                                            <p class="text-xs font-semibold text-slate-600 truncate">{{ $profile['role'] }}</p>
                                                            <p class="mt-0.5 text-xs font-bold text-[#006CFF] truncate">
                                                                {{ $profile['program'] }} &bull; Angkatan {{ $profile['cohort'] }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <!-- Company Workplace Pill -->
                                                    <div class="mt-4 flex items-center justify-between gap-2 rounded-2xl border border-slate-100 bg-slate-50/90 px-3.5 py-2">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <span class="text-xs font-medium text-slate-500 flex-shrink-0">Karier:</span>
                                                            <div class="flex items-center gap-1.5 min-w-0">
                                                                @if ($profile['company_logo'] === 'gojek')
                                                                    <svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#00AA13"/><circle cx="12" cy="12" r="6" fill="white"/><circle cx="12" cy="12" r="3.5" fill="#00AA13"/></svg>
                                                                @elseif ($profile['company_logo'] === 'bca')
                                                                    <svg class="h-4 w-6 flex-shrink-0" viewBox="0 0 32 20" fill="none"><rect width="32" height="20" rx="4" fill="#003B7A"/><text x="16" y="14" fill="white" font-size="9" font-weight="900" text-anchor="middle" font-family="sans-serif">BCA</text></svg>
                                                                @elseif ($profile['company_logo'] === 'biofarma')
                                                                    <svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="5" fill="#059669"/><path d="M12 4v16M4 12h16" stroke="white" stroke-width="3" stroke-linecap="round"/><circle cx="12" cy="12" r="3" fill="#34D399"/></svg>
                                                                @elseif ($profile['company_logo'] === 'kalbe')
                                                                    <svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="5" fill="#10B981"/><path d="M12 7c-1.8 0-2.8 1.4-2.8 2.8 0 1.9 2.8 4.7 2.8 4.7s2.8-2.8 2.8-4.7c0-1.4-1-2.8-2.8-2.8z" fill="white"/></svg>
                                                                @elseif ($profile['company_logo'] === 'telkom')
                                                                    <svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="#E11D48"/><circle cx="12" cy="12" r="6" stroke="white" stroke-width="2"/><path d="M12 2a10 10 0 0 1 10 10" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
                                                                @elseif ($profile['company_logo'] === 'tokopedia')
                                                                    <svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="5" fill="#03AC0E"/><path d="M7 9h10l-1 9H8L7 9z" fill="white"/><path d="M10 9V7a2 2 0 1 1 4 0v2" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
                                                                @endif
                                                                <span class="text-xs font-bold text-slate-800 truncate">{{ $profile['company'] }}</span>
                                                            </div>
                                                        </div>
                                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100/80 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 flex-shrink-0">
                                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                            Sesuai Bidang
                                                        </span>
                                                    </div>

                                                    <!-- Quote / Kata-kata Alumni -->
                                                    <div class="relative mt-4 rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                                                        <svg class="h-5 w-5 text-blue-400/70 mb-2" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                                        </svg>
                                                        <p class="text-sm italic leading-relaxed text-slate-700">
                                                            "{{ $profile['quote'] }}"
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Card Footer -->
                                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                                                    <span class="font-medium text-slate-400">
                                                        Lokasi: <span class="font-semibold text-slate-600">{{ $profile['location'] }}</span>
                                                    </span>
                                                    <button
                                                        type="button"
                                                        class="inline-flex items-center gap-1 text-xs font-bold text-[#006CFF] hover:text-blue-700 transition"
                                                        data-bio-trigger
                                                        data-name="{{ $profile['name'] }}"
                                                        data-program="{{ $profile['program'] }}"
                                                        data-company="{{ $profile['company'] }}"
                                                        data-role="{{ $profile['role'] }}"
                                                        data-location="{{ $profile['location'] }}"
                                                        data-category="{{ $profile['category'] }}"
                                                        data-cohort="{{ $profile['cohort'] }}"
                                                        data-initials="{{ $profile['initials'] }}"
                                                        data-tone="{{ $profile['tone'] }}"
                                                        data-photo="{{ $profile['photo'] }}"
                                                        data-bio="{{ $profile['bio'] }}"
                                                    >
                                                        <span>Lihat Bio</span>
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                    </button>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <section id="profile-bio-panel" class="landing-saintek-bio-panel hidden" aria-live="polite">
                            <button type="button" class="landing-saintek-bio-close" data-bio-close aria-label="Tutup bio">Tutup</button>
                            <div class="landing-saintek-bio-hero">
                                <div class="landing-saintek-bio-photo landing-saintek-person-photo-blue" data-bio-photo>
                                    <img src="{{ $showcaseProfiles[0]['photo'] }}" alt="Foto dummy alumni" data-bio-image>
                                </div>
                                <p class="mt-6 sm:mt-8 text-2xl sm:text-4xl font-black text-white" data-bio-name>Alumni Sistem Informasi</p>
                                <p class="mt-4 text-lg font-semibold text-white/90" data-bio-role>Software Engineer</p>
                                <p class="mt-2 text-sm font-semibold uppercase tracking-[0.18em] text-white/80" data-bio-cohort>Sistem Informasi - 2020</p>
                                <p class="mt-2 text-sm font-semibold uppercase tracking-[0.2em] text-white/70" data-bio-location>Jakarta</p>
                            </div>
                            <div class="landing-saintek-bio-content">
                                <div>
                                    <p class="meta-badge text-[#006CFF]">Profile</p>
                                    <h4 class="mt-3 text-3xl font-black text-slate-900" data-bio-program>Sistem Informasi</h4>
                                    <p class="mt-4 text-base leading-8 text-slate-600" data-bio-copy></p>
                                </div>
                                <div class="landing-saintek-bio-facts">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Perusahaan / Program</p>
                                        <p class="mt-2 text-lg font-semibold text-slate-900" data-bio-company></p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Status</p>
                                        <p class="mt-2 text-lg font-semibold text-slate-900" data-bio-category></p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Angkatan</p>
                                        <p class="mt-2 text-lg font-semibold text-slate-900" data-bio-cohort-fact></p>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>

                <section id="layanan" class="landing-saintek-section landing-saintek-soft-section relative overflow-hidden">
                    <!-- Ambient Parallax Orbs -->
                    <div class="pointer-events-none absolute left-1/3 -top-12 h-80 w-80 rounded-full bg-sky-200/25 blur-3xl" data-parallax-speed="0.22" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-16 bottom-10 h-72 w-72 rounded-full bg-blue-200/20 blur-3xl" data-parallax-speed="-0.15" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[0.88fr_1.12fr] lg:px-8 lg:py-24 items-start">
                        <!-- Left Column: Pinned Sticky Information -->
                        <div class="lg:sticky lg:top-28 lg:self-start space-y-6" data-reveal data-parallax-speed="0.04">
                            <div>
                                <p class="kicker-wide text-[#006CFF]">Layanan dan Program</p>
                                <h3 class="mt-3 text-4xl font-black leading-tight text-slate-800 sm:text-5xl">
                                    Pilar Keilmuan & Ekosistem Kolaborasi.
                                </h3>
                                <p class="mt-5 text-base leading-8 text-slate-600 sm:text-lg">
                                    Fakultas Sains dan Teknologi mengintegrasikan keunggulan akademik dengan kebutuhan industri riil. Gulir ke bawah untuk menelusuri setiap pilar program studi yang menopang jejaring lulusan kami.
                                </p>
                            </div>

                            <!-- Interactive Stepper Indicators -->
                            <div class="hidden lg:flex flex-col gap-3 rounded-2xl border border-blue-100 bg-blue-50/60 p-4">
                                <span class="text-xs font-bold uppercase tracking-wider text-blue-900">Program Studi Terpadu</span>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($studyAreas as $area)
                                        <div class="flex items-center gap-2 rounded-xl bg-white/80 px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#006CFF] text-[10px] font-black text-white">
                                                {{ $area['number'] }}
                                            </span>
                                            <span class="truncate">{{ $area['title'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Sticky Roll Stacking Cards Deck -->
                        <div class="relative space-y-6 pb-12">
                            @foreach ($studyAreas as $index => $area)
                                @php
                                    $themeMap = [
                                        'blue' => [
                                            'badge' => 'bg-blue-100 text-blue-700 border-blue-200',
                                            'num' => 'bg-blue-600 text-white',
                                            'accent' => 'text-blue-600',
                                            'tag' => 'bg-blue-50 text-blue-800 border-blue-100',
                                            'border' => 'hover:border-blue-300',
                                        ],
                                        'sky' => [
                                            'badge' => 'bg-sky-100 text-sky-700 border-sky-200',
                                            'num' => 'bg-sky-600 text-white',
                                            'accent' => 'text-sky-600',
                                            'tag' => 'bg-sky-50 text-sky-800 border-sky-100',
                                            'border' => 'hover:border-sky-300',
                                        ],
                                        'indigo' => [
                                            'badge' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                            'num' => 'bg-indigo-600 text-white',
                                            'accent' => 'text-indigo-600',
                                            'tag' => 'bg-indigo-50 text-indigo-800 border-indigo-100',
                                            'border' => 'hover:border-indigo-300',
                                        ],
                                        'emerald' => [
                                            'badge' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            'num' => 'bg-emerald-600 text-white',
                                            'accent' => 'text-emerald-600',
                                            'tag' => 'bg-emerald-50 text-emerald-800 border-emerald-100',
                                            'border' => 'hover:border-emerald-300',
                                        ],
                                    ];
                                    $theme = $themeMap[$area['color']] ?? $themeMap['blue'];
                                @endphp
                                <article
                                    class="landing-stack-card p-6 sm:p-8 {{ $theme['border'] }}"
                                    style="top: calc(7rem + {{ $index * 1.5 }}rem); z-index: {{ 10 + $index }};"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-xl {{ $theme['num'] }} text-xs font-black shadow-sm">
                                                {{ $area['number'] }}
                                            </span>
                                            <div>
                                                <h4 class="text-xl sm:text-2xl font-black text-slate-900">{{ $area['title'] }}</h4>
                                                <p class="text-xs font-semibold {{ $theme['accent'] }}">{{ $area['tagline'] }}</p>
                                            </div>
                                        </div>
                                        <span class="rounded-full border px-3 py-1 text-[11px] font-bold uppercase tracking-wider {{ $theme['badge'] }}">
                                            {{ $area['badge'] }}
                                        </span>
                                    </div>

                                    <p class="mt-5 text-sm sm:text-base leading-7 text-slate-600">
                                        {{ $area['copy'] }}
                                    </p>

                                    <div class="mt-6 flex flex-wrap gap-2">
                                        @foreach ($area['tags'] as $tag)
                                            <span class="rounded-lg border px-2.5 py-1 text-xs font-medium {{ $theme['tag'] }}">
                                                #{{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section id="karier" class="landing-saintek-section relative overflow-hidden bg-white">
                    <!-- Ambient Parallax Orbs -->
                    <div class="pointer-events-none absolute -right-20 top-1/4 h-80 w-80 rounded-full bg-blue-200/20 blur-3xl" data-parallax-speed="-0.2" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -left-20 bottom-12 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl" data-parallax-speed="0.18" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                        <div class="text-center" data-reveal data-parallax-speed="0.03">
                            <p class="kicker-wide text-[#006CFF]">Informasi Terkini</p>
                            <h3 class="mt-4 text-4xl font-black text-slate-800 sm:text-5xl">Kegiatan fakultas dan peluang karier dalam satu tampilan</h3>
                            <p class="mx-auto mt-5 max-w-3xl text-base leading-8 text-slate-600 sm:text-lg">
                                Publikasi lowongan kerja dan agenda kegiatan fakultas dapat diakses secara lebih ringkas melalui halaman depan portal, sehingga alumni memperoleh informasi terbaru tanpa harus berpindah kanal.
                            </p>
                        </div>

                        <div class="mt-10 grid gap-6 lg:grid-cols-2">
                            <div class="landing-saintek-content-card" data-reveal data-parallax-speed="0.04">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-4">
                                    <div>
                                        <p class="meta-badge text-[#006CFF]">Lowongan</p>
                                        <h4 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900">Peluang karier untuk alumni</h4>
                                    </div>
                                    <a href="{{ route('login') }}" class="text-sm font-semibold text-[#006CFF] hover:underline self-start sm:self-auto">Masuk untuk melihat semua &rarr;</a>
                                </div>

                                <div class="mt-6 space-y-4">
                                    @forelse ($featuredJobs as $job)
                                        <article class="landing-saintek-list-card">
                                            <p class="text-lg font-semibold text-slate-900">{{ $job->title }}</p>
                                            <p class="mt-1 text-sm text-slate-500">{{ $job->company }} &middot; {{ $job->location }}</p>
                                            <p class="mt-3 text-sm leading-7 text-slate-600">{{ \Illuminate\Support\Str::limit($job->description, 120) }}</p>
                                        </article>
                                    @empty
                                        <div class="landing-saintek-empty-card">
                                            Belum ada lowongan yang dipublikasikan saat ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="landing-saintek-content-card" data-reveal data-parallax-speed="-0.02">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-4">
                                    <div>
                                        <p class="meta-badge text-[#006CFF]">Agenda</p>
                                        <h4 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900">Kegiatan fakultas yang dapat diikuti</h4>
                                    </div>
                                    <a href="{{ route('login') }}" class="text-sm font-semibold text-[#006CFF] hover:underline self-start sm:self-auto">Masuk untuk mendaftar &rarr;</a>
                                </div>

                                <div class="mt-6 space-y-4">
                                    @forelse ($featuredEvents as $event)
                                        <article class="landing-saintek-list-card space-y-1.5">
                                            <div class="flex items-start justify-between gap-2">
                                                <p class="text-lg font-bold text-slate-900">{{ $event->title }}</p>
                                                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-[#006CFF] border border-blue-200">
                                                    {{ $event->event_type }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-500">📍 {{ $event->location }}</p>
                                            <div class="rounded-xl bg-blue-50/80 px-2.5 py-1.5 text-xs font-semibold text-blue-900">
                                                🗓️ Kegiatan ini akan dilakukan pada tanggal {{ $event->start_at->translatedFormat('d F Y') }} pukul {{ $event->start_at->format('H:i') }} WIB
                                            </div>
                                            <p class="text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($event->description, 130) }}</p>
                                        </article>
                                    @empty
                                        <div class="landing-saintek-empty-card">
                                            Belum ada kegiatan yang dipublikasikan saat ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="kontak" class="landing-saintek-section landing-saintek-footer-section relative overflow-hidden">
                    <!-- Ambient Parallax Orbs -->
                    <div class="pointer-events-none absolute inset-x-0 -top-24 mx-auto h-80 w-[450px] rounded-full bg-cyan-400/20 blur-3xl" data-parallax-speed="0.25" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8 lg:py-20" data-reveal data-parallax-speed="-0.04">
                        <img src="{{ $facultyLogo }}" alt="Logo UIN Raden Intan Lampung" class="mx-auto h-20 w-20 rounded-full bg-white/10 object-contain p-2">
                        <h3 class="mt-8 text-4xl font-black uppercase leading-tight text-slate-800 sm:text-5xl lg:text-6xl">
                            UIN Raden Intan Lampung<br>Fakultas Sains dan Teknologi
                        </h3>
                        <p class="mx-auto mt-6 max-w-4xl text-base leading-8 text-slate-600 sm:text-lg">
                            Jalan Letnan Kolonel H. Endro Suratmin, Sukarame, Kota Bandar Lampung, Lampung 35131
                        </p>

                        <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                            <a href="{{ route('register') }}" class="landing-saintek-primary-btn">Bergabung Sekarang</a>
                            <a href="{{ route('login') }}" class="landing-saintek-secondary-inline">Masuk ke Portal</a>
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-200/60 flex items-center justify-center gap-4 text-xs text-slate-500">
                            <span>Area Pengelola:</span>
                            <a href="{{ route('admin.login') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                Akses Panel Administrator &rarr;
                            </a>
                        </div>
                    </div>
                </section>
                </div> <!-- End landing-roll-curtain -->
            </main>
        </div>
    </body>
</html>
