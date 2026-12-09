@extends('layouts.app')

@section('title', 'Profil ' . $worker->user->name)
@section('main-class', 'flex-1 bg-krem')

@section('navbar-menu')
    <ul class="flex flex-col gap-1 py-3 text-sm font-normal md:flex-row md:gap-8 md:py-0">
        <li>
            <a href="{{ route('home') }}"
                class="block px-3 py-2 text-neutral-700 transition hover:text-brand md:px-0 md:py-0">
                Beranda
            </a>
        </li>
        <li>
            <a href="{{ route('workers.index') }}" aria-current="page"
                class="block px-3 py-2 font-semibold text-brand md:px-0 md:py-0">
                Cari Tukang
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#cara-kerja"
                class="block px-3 py-2 text-neutral-700 transition hover:text-brand md:px-0 md:py-0">
                Cara Kerja
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#tentang"
                class="block px-3 py-2 text-neutral-700 transition hover:text-brand md:px-0 md:py-0">
                Tentang Kami
            </a>
        </li>
    </ul>
@endsection

@section('navbar-actions')
    <span class="inline-flex items-center gap-2 whitespace-nowrap text-sm text-neutral-600">
        <i class="fa-solid fa-location-dot text-neutral-700" aria-hidden="true"></i>
        Pekanbaru
    </span>
    <span class="hidden h-5 w-px shrink-0 bg-neutral-300 md:block" aria-hidden="true"></span>

    @guest
        <a href="{{ route('login') }}"
            class="whitespace-nowrap px-1 py-2 text-sm font-bold text-neutral-800 transition hover:text-brand">
            Masuk
        </a>
        <a href="{{ route('register') }}"
            class="inline-flex items-center justify-center gap-3 whitespace-nowrap bg-brand px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-medium">
            Daftar
            <x-lucide-arrow-right class="h-4 w-4" />
        </a>
    @endguest
@endsection

@section('footer')
    @include('partials.brand-footer')
@endsection

@section('content')
    @php
        $profilePhotoUrl = photo_url($worker->user->photo) ?? asset('images/demo/profiles/worker-01.jpg');
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol
                class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                <li><a href="{{ route('workers.index') }}" class="transition hover:text-brand">Direktori</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-hijau-gelap" aria-current="page">{{ $worker->workerType->name }}</li>
            </ol>
        </nav>

        <section class="grid items-start gap-8 lg:grid-cols-2 lg:gap-10">
            <img src="{{ $profilePhotoUrl }}" alt="Foto {{ $worker->user->name }}"
                class="aspect-1.25/1 w-full border border-brand/20 object-cover">

            <div class="flex flex-col gap-5">
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-brand">
                        Mitra Menukang <span class="px-2 text-brand/40">/</span> {{ $worker->workerType->name }}
                    </p>
                    @if ($worker->verified_at)
                        <span
                            class="mb-3 inline-flex items-center gap-2 border border-brand/20 bg-white/60 px-3 py-1.5 text-sm font-semibold text-hijau-gelap">
                            <i class="fa-solid fa-shield-halved text-brand" aria-hidden="true"></i> Terverifikasi
                        </span>
                    @endif
                    <h1
                        class="font-raleway text-4xl font-extrabold leading-tight tracking-tight text-hijau-gelap sm:text-5xl">
                        {{ $worker->user->name }}
                    </h1>
                    <p class="mt-4 flex items-center gap-2 text-base text-neutral-600">
                        <i class="fa-solid fa-location-dot text-brand" aria-hidden="true"></i>
                        {{ $worker->districts->pluck('name')->join(', ') ?: 'Area layanan belum tersedia' }}, Pekanbaru
                    </p>
                </div>

                <div class="grid grid-cols-3 border-y border-brand/20 py-5">
                    <div class="border-e border-brand/20 pe-3">
                        <p class="font-raleway text-2xl font-bold text-hijau-gelap">{{ $worker->experience_years ?? 0 }}
                        </p>
                        <p class="mt-1 text-xs text-neutral-600 sm:text-sm">Tahun pengalaman</p>
                    </div>
                    <a href="#ulasan" class="border-e border-brand/20 px-3 transition hover:text-brand">
                        <p class="font-raleway text-2xl font-bold text-hijau-gelap">
                            {{ $worker->reviews_count > 0 ? number_format((float) $worker->reviews_avg_rating, 1) : '-' }}
                        </p>
                        <p class="mt-1 text-xs text-neutral-600 sm:text-sm">Rating pelanggan</p>
                    </a>
                    <div class="ps-3">
                        <p class="font-raleway text-2xl font-bold text-hijau-gelap">{{ $worker->completed_orders_count }}
                        </p>
                        <p class="mt-1 text-xs text-neutral-600 sm:text-sm">Pekerjaan selesai</p>
                    </div>
                </div>

                <p class="whitespace-pre-line text-base leading-relaxed text-neutral-600">
                    {{ $worker->description ?: 'Tukang ini belum menambahkan deskripsi profil.' }}
                </p>

                <p class="text-sm leading-relaxed text-neutral-600">
                    <span class="font-semibold text-hijau-gelap">Area layanan:</span>
                    {{ $worker->districts->pluck('name')->join(', ') ?: 'Belum ditentukan' }} dan sekitarnya.
                </p>

                <div class="flex flex-wrap gap-3">
                    {{-- Tamu diarahkan ke halaman masuk oleh middleware auth; hanya pelanggan yang boleh memesan. --}}
                    @if (auth()->guest() || auth()->user()->can('create', \App\Models\Order::class))
                        <a href="{{ route('orders.create', $worker) }}"
                            class="inline-flex min-h-12 items-center justify-center gap-3 bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/25">
                            Ajukan Pekerjaan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <span aria-disabled="true" title="Hanya akun pelanggan yang dapat mengajukan pekerjaan"
                            class="inline-flex min-h-12 cursor-not-allowed items-center justify-center gap-2 bg-neutral-300 px-6 py-3 text-sm font-semibold text-neutral-600">
                            Ajukan Pekerjaan
                        </span>
                        <p class="self-center text-sm text-neutral-600">Hanya akun pelanggan yang dapat mengajukan
                            pekerjaan.</p>
                    @endif
                </div>
            </div>
        </section>

        <section class="border-y border-brand/20 py-8 sm:py-10">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-hijau-gelap">
                        01 <span class="px-2 text-brand/40">/</span> Hasil kerja
                    </p>
                    <h2 class="font-raleway text-2xl font-bold text-hijau-gelap sm:text-3xl">
                        Keahlian dalam setiap detail.
                    </h2>
                </div>
                <span class="text-sm text-neutral-600">{{ $worker->portfolios->count() }} karya</span>
            </div>

            @if ($worker->portfolios->isEmpty())
                <p class="border border-brand/20 p-5 text-base text-neutral-600">Belum ada portofolio.</p>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($worker->portfolios as $portfolio)
                        @php
                            $portfolioPhotoUrl = photo_url($portfolio->photo);
                            $modalId = 'portfolio-modal-' . $portfolio->id;
                        @endphp

                        <button type="button" data-modal-target="{{ $modalId }}"
                            data-modal-toggle="{{ $modalId }}"
                            class="group overflow-hidden border border-brand/25 text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
                            <img src="{{ $portfolioPhotoUrl }}" alt="{{ $portfolio->title }}"
                                class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="block border-t border-brand/15 px-4 py-3 text-sm font-semibold text-hijau-gelap">
                                {{ $portfolio->title }}
                            </span>
                        </button>

                        <div id="{{ $modalId }}" tabindex="-1" aria-hidden="true"
                            aria-labelledby="{{ $modalId }}-title"
                            class="fixed inset-0 z-50 hidden h-full w-full overflow-y-auto overflow-x-hidden p-4">
                            <div class="relative mx-auto flex min-h-full w-full max-w-4xl items-center">
                                <div
                                    class="relative w-full overflow-hidden border border-default bg-neutral-primary shadow-lg">
                                    <div class="flex items-center justify-between border-b border-default p-4 sm:px-6">
                                        <h3 id="{{ $modalId }}-title" class="text-lg font-semibold text-heading">
                                            {{ $portfolio->title }}
                                        </h3>
                                        <button type="button" data-modal-hide="{{ $modalId }}"
                                            aria-label="Tutup galeri {{ $portfolio->title }}"
                                            class="inline-flex size-10 items-center justify-center text-body hover:bg-neutral-tertiary hover:text-heading focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="grid gap-5 p-4 sm:p-6 md:grid-cols-[minmax(0,1.5fr)_minmax(14rem,1fr)]">
                                        <img src="{{ $portfolioPhotoUrl }}" alt="{{ $portfolio->title }}"
                                            class="max-h-[70vh] w-full bg-neutral-secondary-soft object-contain">
                                        <div class="flex flex-col gap-3">
                                            <h4 class="font-semibold text-heading">Keterangan pekerjaan</h4>
                                            <p class="whitespace-pre-line text-sm leading-relaxed text-body">
                                                {{ $portfolio->description ?: 'Tidak ada keterangan untuk karya ini.' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="grid gap-8 border-b border-brand/20 pb-8 sm:pb-10 lg:grid-cols-[1.1fr_0.9fr]">
            <div>
                <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-hijau-gelap">
                    02 <span class="px-2 text-brand/40">/</span> Area layanan
                </p>
                <h2 class="font-raleway text-2xl font-bold text-hijau-gelap sm:text-3xl">Jangkauan pekerjaan</h2>
                <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                    Radius layanan adalah perkiraan. Pastikan kembali lokasi pekerjaan dengan tukang.
                </p>

                @if ($serviceAreas !== [] || $workerPoint !== null)
                    <div id="service-area-map" class="z-0 mt-5 h-80 w-full border border-brand/20"
                        aria-label="Peta jangkauan layanan {{ $worker->user->name }}"></div>
                    <p class="mt-2 text-xs text-neutral-500">
                        Lingkaran menunjukkan radius kecamatan.
                        @if ($workerPoint !== null)
                            Penanda menunjukkan lokasi tukang.
                        @endif
                        Peta © OpenStreetMap.
                    </p>
                @endif
            </div>

            <div class="flex flex-col gap-3 lg:pt-10">
                @forelse ($worker->districts as $district)
                    <div class="flex items-center justify-between gap-4 border-t border-brand/20 py-4">
                        <p class="font-semibold text-hijau-gelap">{{ $district->name }}</p>
                        <p class="text-sm text-neutral-600">
                            {{ $district->pivot->service_radius_km !== null ? $district->pivot->service_radius_km . ' km' : 'Radius belum ditentukan' }}
                        </p>
                    </div>
                @empty
                    <p class="border-t border-brand/20 py-4 text-sm text-neutral-600">Area layanan belum tersedia.</p>
                @endforelse
            </div>
        </section>

        <section id="ulasan" class="scroll-mt-20">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-hijau-gelap">
                        03 <span class="px-2 text-brand/40">/</span> Ulasan pelanggan
                    </p>
                    <h2 class="font-raleway text-2xl font-bold text-hijau-gelap sm:text-3xl">
                        Kata mereka yang sudah percaya.
                    </h2>
                </div>
                @if ($worker->reviews_count > 0)
                    <div class="flex items-center gap-3 border border-brand/20 bg-white/50 px-4 py-3">
                        <span class="font-raleway text-3xl font-bold text-hijau-gelap">
                            {{ number_format((float) $worker->reviews_avg_rating, 1) }}
                        </span>
                        <div>
                            <x-rating-stars :rating="$worker->reviews_avg_rating" class="[&>span]:hidden" />
                            <p class="text-xs text-neutral-600">dari {{ $worker->reviews_count }} ulasan</p>
                        </div>
                    </div>
                @endif
            </div>

            @if ($reviews->isEmpty())
                <p class="border border-brand/20 p-5 text-base text-neutral-600">Belum ada ulasan pelanggan.</p>
            @else
                <ul role="list" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($reviews as $review)
                        <li class="flex min-h-full flex-col gap-4 border border-brand/20 p-5 sm:p-6">
                            <div class="flex items-center justify-between gap-3">
                                <x-rating-stars :rating="$review->rating" />
                                <span class="text-xs text-neutral-500">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                            @if ($review->comment)
                                <p class="flex-1 text-base leading-relaxed text-neutral-700">“{{ $review->comment }}”</p>
                            @endif
                            <div class="border-t border-brand/15 pt-4">
                                <p class="font-semibold text-hijau-gelap">{{ $review->reviewerDisplayName() }}</p>
                                <p class="mt-1 text-xs text-neutral-500">
                                    {{ $review->order?->title ? 'Pekerjaan: ' . $review->order->title : 'Pelanggan Menukang' }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($worker->reviews_count > $reviews->count())
                    <p class="mt-4 text-sm text-neutral-600">
                        Menampilkan {{ $reviews->count() }} ulasan terbaru dari {{ $worker->reviews_count }}.
                    </p>
                @endif
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    @if ($serviceAreas !== [] || $workerPoint !== null)
        <script>
            // Leaflet dimuat oleh resources/js/app.js (module), jadi tunggu sampai halaman selesai dimuat.
            window.addEventListener('load', () => {
                const serviceAreas = @json($serviceAreas);
                const workerPoint = @json($workerPoint);
                const workerName = @json($worker->user->name);
                const mapContainer = document.getElementById('service-area-map');

                if (!mapContainer || !window.L) {
                    return;
                }

                const map = window.L.map(mapContainer, {
                    scrollWheelZoom: false
                }).setView([0.5203804, 101.4479099], 12);
                window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                }).addTo(map);

                const layers = [];

                // Satu L.circle per kecamatan layanan, berpusat di pusat kecamatan dengan radius layanannya.
                serviceAreas.forEach((area) => {
                    const center = [area.latitude, area.longitude];

                    if (area.radius_km) {
                        layers.push(window.L.circle(center, {
                            radius: area.radius_km * 1000,
                            color: '#174c3c',
                            fillColor: '#174c3c',
                            fillOpacity: 0.12,
                            weight: 2,
                        }).addTo(map).bindTooltip(`${area.name} · radius ${area.radius_km} km`));
                    } else {
                        layers.push(window.L.circleMarker(center, {
                            radius: 7,
                            color: '#174c3c',
                            weight: 2,
                            dashArray: '4 4',
                            fillOpacity: 0,
                        }).addTo(map).bindTooltip(`${area.name} · radius belum ditentukan`));
                    }
                });

                if (workerPoint) {
                    layers.push(window.L.marker([workerPoint.latitude, workerPoint.longitude], {
                            title: workerName
                        })
                        .addTo(map)
                        .bindTooltip(workerName));
                }

                if (layers.length > 0) {
                    map.fitBounds(window.L.featureGroup(layers).getBounds(), {
                        padding: [20, 20],
                        maxZoom: 14
                    });
                }
            });
        </script>
    @endif
@endpush
