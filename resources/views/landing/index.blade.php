@extends('layouts.app')

@section('title', 'Temukan Tukang Terpercaya')
@section('main-class', 'flex-1')

@php
    $landingMenu = [
        ['href' => route('workers.index'), 'label' => 'Cari Tukang'],
        ['href' => '#cara-kerja', 'label' => 'Cara Kerja'],
        ['href' => '#tentang', 'label' => 'Tentang Kami'],
    ];

    $services = [
        [
            'title' => 'Tukang Bangunan',
            'description' => 'Bangun, perbaiki, dan wujudkan ruang impianmu.',
            'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=900',
            'alt' => 'Tukang bangunan sedang bekerja',
            'icon' => 'fa-solid fa-house',
        ],
        [
            'title' => 'Tukang Kebun',
            'description' => 'Taman terawat, rumah terasa lebih hidup.',
            'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=900',
            'alt' => 'Tukang kebun merawat tanaman',
            'icon' => 'fa-solid fa-leaf',
        ],
    ];

    $steps = [
        [
            'title' => 'Temukan tukang',
            'description' => 'Pilih keahlian dan temukan tukang yang sesuai di sekitarmu.',
        ],
        [
            'title' => 'Ceritakan kebutuhan',
            'description' => 'Ajukan pekerjaan, diskusikan detail, dan sepakati biayanya.',
        ],
        [
            'title' => 'Wujudkan bersama',
            'description' => 'Pantau pekerjaan, catat pembayaran, dan bagikan ulasan.',
        ],
    ];

    $trustPoints = [
        [
            'title' => 'Mitra Terverifikasi',
            'description' => 'Identitas dan keahlian diperiksa',
            'icon' => 'fa-solid fa-shield-halved',
        ],
        [
            'title' => 'Biaya Transparan',
            'description' => 'Sepakati harga sebelum mulai',
            'icon' => 'fa-solid fa-list-check',
        ],
        [
            'title' => 'Tukang Lokal',
            'description' => 'Dekat, mudah, dan lebih kenal',
            'icon' => 'fa-solid fa-location-dot',
        ],
        [
            'title' => 'Ulasan Pelanggan',
            'description' => 'Pengalaman nyata, bukan janji',
            'icon' => 'fa-regular fa-star',
        ],
    ];
@endphp

@section('navbar-menu')
    <ul class="flex flex-col gap-1 py-3 text-sm font-normal md:flex-row md:gap-8 md:py-0">
        @foreach ($landingMenu as $menuItem)
            <li>
                <a href="{{ $menuItem['href'] }}"
                    class="block rounded-md px-3 py-2 text-neutral-700 hover:bg-neutral-200 hover:text-neutral-950 md:px-0 md:py-0 md:hover:bg-transparent">
                    {{ $menuItem['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection

@section('navbar-actions')
    <span class="inline-flex items-center gap-2 whitespace-nowrap text-sm text-neutral-600">
        <i class="fa-solid fa-location-dot text-neutral-700" aria-hidden="true"></i>
        Pekanbaru
    </span>
    <span class="h-5 w-px shrink-0 bg-neutral-300" aria-hidden="true"></span>

    @guest
        <a href="{{ route('login') }}"
            class="whitespace-nowrap px-1 py-2 text-sm font-bold text-neutral-800 hover:text-neutral-600">
            Masuk
        </a>
        <a href="{{ route('register') }}"
            class="inline-flex bg-brand px-5 py-3 text-sm font-bold text-white hover:bg-brand-medium items-center justify-center gap-4">
            Daftar

            <x-lucide-arrow-right class="w-4 h-4" />
        </a>
    @endguest
@endsection

@section('content')
    <section id="home" class="scroll-mt-16 bg-krem">
        <div
            class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:gap-10 lg:px-8 lg:py-14 xl:gap-16">
            <div class="relative z-10">
                <p class="mb-6 flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.2em] text-brand">
                    <span class="size-2 rounded-full bg-brand" aria-hidden="true"></span>
                    Tangan terampil. Hasil yang berarti.
                </p>

                <h1
                    class="max-w-2xl font-raleway text-4xl font-extrabold leading-[1.05] tracking-tight text-hijau-gelap sm:text-5xl xl:text-6xl">
                    Temukan Tukang yang
                    <span class="relative inline-block italic font-normal">
                        Tepat
                        <svg class="absolute -bottom-2 left-0 h-3 w-full text-hijau" viewBox="0 0 140 12" fill="none"
                            aria-hidden="true">
                            <path d="M3 8C40 2 91 2 137 7M14 11C51 6 94 6 126 9" stroke="currentColor"
                                stroke-linecap="round" stroke-width="2" />
                        </svg>
                    </span>
                    untuk Kebutuhanmu.
                </h1>

                <p class="mt-7 max-w-lg text-base leading-relaxed text-neutral-600 sm:text-lg">
                    Dari membangun rumah hingga merawat halaman. Terhubung dengan tukang berpengalaman di Pekanbaru.
                    Lebih mudah, jelas, dan terpercaya.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('workers.index') }}"
                        class="inline-flex items-center justify-center gap-4 bg-brand px-6 py-3.5 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/30">
                        Cari Tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-4 border border-brand/30 px-6 py-3.5 text-sm font-semibold text-hijau-gelap transition hover:bg-white/60 focus:outline-none focus:ring-4 focus:ring-brand/20">
                            Daftar sebagai Tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endguest
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-x-4 gap-y-3">
                    <div class="flex -space-x-2" aria-hidden="true">
                        <span
                            class="flex size-10 items-center justify-center rounded-full border-2 border-krem bg-brand text-sm text-white">
                            <i class="fa-solid fa-hammer"></i>
                        </span>
                        <span
                            class="flex size-10 items-center justify-center rounded-full border-2 border-krem bg-hijau-gelap text-sm text-white">
                            <i class="fa-solid fa-house"></i>
                        </span>
                        <span
                            class="flex size-10 items-center justify-center rounded-full border-2 border-krem bg-neutral-600 text-sm text-white">
                            <i class="fa-solid fa-seedling"></i>
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-hijau-gelap">Tukang lokal, untuk semua kebutuhan.</p>
                        <p class="mt-1 text-xs text-neutral-600">
                            Bangunan. Perbaikan. Kebun.
                        </p>
                    </div>
                </div>
            </div>

            <div class="relative mx-2 mb-10 sm:mx-8 lg:mx-0">
                <div class="absolute -right-3 -top-3 z-0 hidden size-24 border-r border-t border-brand/40 sm:block"></div>
                <img src="https://images.unsplash.com/photo-1659930087003-2d64e33181f7?w=1200&fit=crop"
                    alt="Tukang kayu sedang menandai papan sebelum dikerjakan"
                    class="relative z-10 aspect-[4/3] w-full object-cover shadow-lg sm:aspect-[1.2/1]">
                <p
                    class="absolute -right-7 top-2 z-20 hidden text-[10px] font-semibold uppercase tracking-[0.25em] text-brand [writing-mode:vertical-rl] lg:block">
                    Dibangun dengan keterampilan
                </p>
                <div
                    class="absolute -bottom-10 left-0 z-20 flex w-full items-center gap-4 bg-brand px-4 py-4 text-white shadow-lg sm:left-6 sm:w-[min(90%,26rem)] sm:px-6 sm:py-5">
                    <span
                        class="flex size-11 shrink-0 items-center justify-center rounded-full border border-white/40 text-xl"
                        aria-hidden="true">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <div>
                        <p class="text-sm font-bold sm:text-base">Keahlian nyata. Kepercayaan terjaga.</p>
                        <p class="mt-1 text-xs leading-relaxed text-white/75">Mitra terverifikasi, siap membantu
                            kebutuhanmu.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-y border-brand/15">
            <ul class="mx-auto grid max-w-7xl grid-cols-2 px-4 py-4 sm:px-6 lg:grid-cols-4 lg:px-8 lg:py-5">
                @foreach ($trustPoints as $trustPoint)
                    <li
                        class="flex items-start gap-3 px-2 py-3 sm:px-4 lg:items-center lg:border-r lg:border-brand/15 lg:px-6 lg:last:border-r-0">
                        <i class="{{ $trustPoint['icon'] }} mt-1 text-lg text-brand lg:mt-0" aria-hidden="true"></i>
                        <div>
                            <h2 class="text-sm font-bold text-hijau-gelap">{{ $trustPoint['title'] }}</h2>
                            <p class="mt-1 text-xs leading-relaxed text-neutral-600">{{ $trustPoint['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- 01 / Keahlian --}}
    <section id="layanan" class="scroll-mt-16 bg-krem">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="mb-10 grid gap-6 lg:grid-cols-[1.4fr_0.6fr] lg:items-end">
                <div>
                    <p class="mb-5 text-[11px] font-bold uppercase tracking-[0.2em] text-hijau-gelap">
                        01 <span class="px-2 text-brand/40">/</span> Keahlian untuk setiap kebutuhan
                    </p>
                    <h2
                        class="max-w-2xl font-raleway text-3xl font-bold leading-tight text-hijau-gelap sm:text-4xl lg:text-5xl">
                        Rencana baik dimulai dari tangan yang tepat.
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-neutral-600 lg:justify-self-end lg:text-base">
                    Dua keahlian, satu tujuan. Membantu mewujudkan ruang hidup yang lebih baik.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:gap-6">
                @foreach ($services as $service)
                    <a href="{{ route('workers.index') }}"
                        class="group relative isolate flex min-h-64 items-end overflow-hidden bg-brand text-white sm:min-h-72">
                        <img src="{{ $service['image'] }}" alt="{{ $service['alt'] }}"
                            class="absolute inset-0 z-0 size-full object-cover transition duration-500 group-hover:scale-105">
                        <span
                            class="absolute inset-0 z-10 bg-gradient-to-t from-neutral-950/85 via-neutral-950/20 to-transparent"
                            aria-hidden="true"></span>

                        <div class="relative z-20 flex w-full items-end justify-between gap-5 p-5 sm:p-7">
                            <div>
                                <p class="mb-7 flex items-center gap-2 text-xs font-medium text-white/90">
                                    <i class="{{ $service['icon'] }}" aria-hidden="true"></i>
                                    0{{ $loop->iteration }}
                                </p>
                                <h3 class="font-raleway text-2xl font-bold sm:text-3xl">{{ $service['title'] }}</h3>
                                <p class="mt-2 text-sm text-white/90">{{ $service['description'] }}</p>
                            </div>
                            <span
                                class="mb-1 flex size-11 shrink-0 items-center justify-center border border-white/60 transition group-hover:bg-white group-hover:text-brand"
                                aria-hidden="true">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 02 / Cara kerja --}}
    <section id="cara-kerja" class="scroll-mt-16 bg-[#e9ede4]">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-[0.9fr_2.1fr] lg:gap-16 lg:px-8 lg:py-20">
            <div>
                <p class="mb-5 text-[11px] font-bold uppercase tracking-[0.2em] text-hijau-gelap">
                    02 <span class="px-2 text-brand/40">/</span> Sederhana dari awal
                </p>
                <h2 class="max-w-sm font-raleway text-3xl font-bold leading-tight text-hijau-gelap sm:text-4xl">
                    Tak perlu rumit. Begini caranya.
                </h2>
            </div>

            <ol class="grid gap-8 sm:grid-cols-3 sm:gap-6">
                @foreach ($steps as $step)
                    <li class="border-t border-brand/30 pt-5">
                        <p class="font-raleway text-3xl font-medium text-brand/60">0{{ $loop->iteration }}</p>
                        <h3 class="mt-5 text-lg font-bold text-hijau-gelap">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-neutral-600">{{ $step['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if ($featuredWorkers->isNotEmpty())
        {{-- 03 / Kenali tukang --}}
        <section id="tukang-lokal" class="scroll-mt-16 bg-krem">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20 border-b border-brand/30">
                <div class="mb-9 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-5 text-[11px] font-bold uppercase tracking-[0.2em] text-hijau-gelap">
                            03 <span class="px-2 text-brand/40">/</span> Kenali tangan di balik karya
                        </p>
                        <h2 class="font-raleway text-3xl font-bold leading-tight text-hijau-gelap sm:text-4xl lg:text-5xl">
                            Orang lokal. Keahlian andal.
                        </h2>
                    </div>
                    <a href="{{ route('workers.index') }}"
                        class="inline-flex items-center gap-4 self-start border-b border-brand pb-2 text-sm font-semibold text-hijau-gelap transition hover:text-brand-medium sm:self-auto">
                        Lihat semua tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                    @foreach ($featuredWorkers as $featuredWorker)
                        @php
                            $latestPortfolio = $featuredWorker->latestPortfolio;
                            $workerPhoto =
                                photo_url($latestPortfolio?->photo ?? $featuredWorker->user->photo) ??
                                asset('images/demo/profiles/worker-01.jpg');
                            $districtName = $featuredWorker->districts->first()?->name ?? 'Pekanbaru';
                        @endphp

                        <article class="group overflow-hidden border border-brand/35 transition hover:border-brand/70">
                            <a href="{{ route('workers.show', $featuredWorker) }}"
                                aria-label="Lihat profil {{ $featuredWorker->user->name }}"
                                class="relative block aspect-[1.6/1] overflow-hidden bg-brand-softer focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
                                <img src="{{ $workerPhoto }}"
                                    alt="{{ $latestPortfolio?->title ?? 'Foto ' . $featuredWorker->user->name }}"
                                    class="size-full object-cover transition duration-500 group-hover:scale-105">

                                @if ($featuredWorker->verified_at)
                                    <span
                                        class="absolute bottom-3 left-3 inline-flex items-center gap-2 border border-brand/20 bg-white px-3 py-2 text-sm font-semibold text-hijau-gelap shadow-sm"
                                        aria-label="Profil terverifikasi">
                                        <i class="fa-solid fa-shield-check text-brand" aria-hidden="true"></i>
                                        Terverifikasi
                                    </span>
                                @endif
                            </a>

                            <div class="p-5 sm:p-6">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-xs font-bold uppercase tracking-wide text-brand">
                                        {{ $featuredWorker->workerType->name }}
                                    </p>

                                    @if ($featuredWorker->reviews_count > 0)
                                        <p class="inline-flex items-center gap-1.5 text-sm font-semibold text-hijau-gelap"
                                            aria-label="Rating {{ number_format((float) $featuredWorker->reviews_avg_rating, 1) }} dari 5, {{ $featuredWorker->reviews_count }} ulasan">
                                            <i class="fa-solid fa-star text-amber-500" aria-hidden="true"></i>
                                            {{ number_format((float) $featuredWorker->reviews_avg_rating, 1) }}
                                            <span
                                                class="font-normal text-neutral-500">({{ $featuredWorker->reviews_count }})</span>
                                        </p>
                                    @else
                                        <p class="text-sm text-neutral-500">Belum ada ulasan</p>
                                    @endif
                                </div>

                                <h3 class="mt-4 font-raleway text-xl font-bold text-hijau-gelap sm:text-2xl">
                                    <a href="{{ route('workers.show', $featuredWorker) }}"
                                        class="rounded-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
                                        {{ $featuredWorker->user->name }}
                                    </a>
                                </h3>

                                <p class="mt-2 text-sm text-neutral-600">
                                    {{ $featuredWorker->experience_years }} tahun pengalaman
                                    <span class="px-1 text-neutral-400" aria-hidden="true">&middot;</span>
                                    {{ $districtName }}
                                </p>

                                <a href="{{ route('workers.show', $featuredWorker) }}"
                                    class="mt-5 flex items-center justify-between gap-4 border-t border-neutral-300 pt-4 text-sm font-medium text-neutral-700 transition hover:text-brand">
                                    <span class="line-clamp-1">
                                        {{ $latestPortfolio?->title ?? ($featuredWorker->description ?? 'Lihat profil tukang') }}
                                    </span>
                                    <i class="fa-solid fa-arrow-right shrink-0" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 04 / Kepercayaan --}}
    <section id="tentang" class="scroll-mt-16 border-b border-brand/20 bg-krem">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-20">
            <div>
                <p class="mb-5 text-[11px] font-bold uppercase tracking-[0.2em] text-hijau-gelap">
                    04 <span class="px-2 text-brand/40">/</span> Jelas di awal, nyaman di akhir
                </p>
                <h2 class="max-w-lg font-raleway text-3xl font-bold leading-tight text-hijau-gelap sm:text-4xl">
                    Bukan sekadar bertemu. Tapi saling percaya.
                </h2>
            </div>

            <div class="flex flex-col gap-7 lg:pt-1">
                <article>
                    <h3 class="text-lg font-bold text-hijau-gelap">Harga dibicarakan, bukan ditebak.</h3>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                        Tukang mengirim rincian penawaran sesuai kebutuhanmu. Periksa biaya jasa, material, dan uang muka
                        sebelum menyepakati pekerjaan.
                    </p>
                </article>
                <article>
                    <h3 class="text-lg font-bold text-hijau-gelap">Setiap langkah tercatat.</h3>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                        Dari kesepakatan hingga progres dan pembayaran. Kamu dan tukang punya acuan yang sama.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-brand text-white">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8 lg:py-14">
            <div>
                <p class="mb-4 text-[11px] font-semibold uppercase tracking-[0.2em] text-white/80">
                    Dari Pekanbaru, untuk ruang hidupmu.
                </p>
                <h2 class="max-w-2xl font-raleway text-3xl font-bold leading-tight sm:text-4xl">
                    Ada rencana? Mari mulai mewujudkannya.
                </h2>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:shrink-0">
                <a href="{{ route('workers.index') }}"
                    class="inline-flex items-center justify-center gap-4 bg-krem px-6 py-3.5 text-sm font-bold text-hijau-gelap transition hover:bg-white focus:outline-none focus:ring-4 focus:ring-white/40">
                    Temukan Tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                @guest
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center gap-4 border border-white/50 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-4 focus:ring-white/40">
                        Bergabung sebagai Tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endguest
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <footer class="bg-krem text-hijau-gelap">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-8 border-b border-brand/20 pb-8 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr] lg:gap-12">
                <div>
                    <a href="{{ route('home') }}" class="font-raleway text-xl font-extrabold tracking-tight">
                        {{ strtolower(config('app.name', 'Menukang')) }}.
                    </a>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed text-neutral-600">
                        Menghubungkan keahlian lokal dengan kebutuhan nyata.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold">Jelajahi</h3>
                    <ul class="mt-4 space-y-3 text-sm text-neutral-600">
                        <li><a href="{{ route('workers.index') }}" class="transition hover:text-brand">Cari Tukang</a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="transition hover:text-brand">
                                Jadi Mitra Tukang
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="sm:col-span-2 lg:col-span-1">
                    <h3 class="text-sm font-bold">Dibuat untuk Pekanbaru.</h3>
                    <p class="mt-4 text-sm leading-relaxed text-neutral-600">Keahlian lokal, dampak yang berarti.</p>
                    <p class="mt-3 text-xs text-neutral-500">Prototipe frontend &middot; Data simulasi sesi ini</p>
                </div>
            </div>

            <div class="flex flex-col gap-3 pt-5 text-xs text-neutral-600 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} Menukang. Tangan terampil, hidup lebih baik.</p>
                <p class="font-medium uppercase tracking-wide">Pekanbaru, Indonesia <span aria-hidden="true">↗</span></p>
            </div>
        </div>
    </footer>
@endsection
