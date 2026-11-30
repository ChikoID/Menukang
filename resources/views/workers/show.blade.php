@extends('layouts.app')

@section('title', 'Profil '.$worker->user->name)

@section('content')
    @php
        $profilePhotoUrl = $worker->user->photo
            ? (str_starts_with($worker->user->photo, 'demo/')
                ? asset('images/'.$worker->user->photo)
                : asset('storage/'.$worker->user->photo))
            : asset('images/demo/profiles/worker-01.jpg');
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-6">
        <nav aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                <li><a href="{{ route('home') }}" class="hover:text-fg-brand">Beranda</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li><a href="{{ route('workers.index') }}" class="hover:text-fg-brand">Cari Tukang</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li class="text-heading" aria-current="page">{{ $worker->user->name }}</li>
            </ol>
        </nav>

        <section class="grid gap-6 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-8 lg:grid-cols-[auto_1fr_auto] lg:items-center">
            <img src="{{ $profilePhotoUrl }}" alt="Foto {{ $worker->user->name }}"
                class="size-32 rounded-full border border-default object-cover sm:size-40">

            <div class="flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-heading sm:text-3xl">{{ $worker->user->name }}</h1>
                    @if ($worker->verified_at)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-success-soft px-3 py-1 text-xs font-medium text-fg-success-strong">
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Terverifikasi
                        </span>
                    @endif
                </div>
                <p class="text-lg font-medium text-fg-brand">{{ $worker->workerType->name }}</p>
                @if ($worker->reviews_count > 0)
                    <a href="#ulasan" class="inline-flex items-center gap-2 self-start hover:underline">
                        <x-rating-stars :rating="$worker->reviews_avg_rating" />
                        <span class="text-sm text-body">({{ $worker->reviews_count }} ulasan)</span>
                    </a>
                @endif
                <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-body">
                    <span class="inline-flex items-center gap-2">
                        <i class="fa-solid fa-briefcase text-fg-brand" aria-hidden="true"></i>
                        {{ $worker->experience_years ?? 0 }} Tahun Pengalaman
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-fg-brand" aria-hidden="true"></i>
                        {{ $worker->districts->pluck('name')->join(', ') ?: 'Area layanan belum tersedia' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                {{-- Tamu diarahkan ke halaman masuk oleh middleware auth; hanya pelanggan yang boleh memesan (OrderPolicy). --}}
                @if (auth()->guest() || auth()->user()->can('create', \App\Models\Order::class))
                    <a href="{{ route('orders.create', $worker) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-5 py-3 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Ajukan Pekerjaan
                    </a>
                @else
                    <span aria-disabled="true" title="Hanya akun pelanggan yang dapat mengajukan pekerjaan"
                        class="inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-base bg-neutral-tertiary px-5 py-3 text-sm font-semibold text-fg-disabled">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Ajukan Pekerjaan
                    </span>
                    <p class="text-center text-xs text-body">Hanya akun pelanggan yang dapat mengajukan pekerjaan.</p>
                @endif
                <a href="{{ route('workers.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-5 py-2.5 text-sm font-medium text-heading hover:bg-neutral-tertiary-medium">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke Daftar
                </a>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="flex flex-col gap-5 lg:col-span-2">
                <article class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-3 text-lg font-semibold text-heading">Tentang Tukang</h2>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-body">
                        {{ $worker->description ?: 'Tukang ini belum menambahkan deskripsi profil.' }}
                    </p>
                </article>

                <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-semibold text-heading">Galeri Portofolio</h2>
                            <p class="mt-1 text-sm text-body">Pilih foto untuk melihat detail hasil pekerjaan.</p>
                        </div>
                        <span class="text-sm text-body">{{ $worker->portfolios->count() }} karya</span>
                    </div>

                    @if ($worker->portfolios->isEmpty())
                        <x-empty-state icon="fa-solid fa-images" title="Belum ada portofolio"
                            message="Tukang ini belum menambahkan foto hasil pekerjaan." />
                    @else
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($worker->portfolios as $portfolio)
                                @php
                                    $portfolioPhotoUrl = str_starts_with($portfolio->photo, 'demo/')
                                        ? asset('images/'.$portfolio->photo)
                                        : asset('storage/'.$portfolio->photo);
                                    $modalId = 'portfolio-modal-'.$portfolio->id;
                                @endphp

                                <button type="button" data-modal-target="{{ $modalId }}"
                                    data-modal-toggle="{{ $modalId }}"
                                    class="group overflow-hidden rounded-base border border-default bg-neutral-primary text-left shadow-xs transition hover:border-brand focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                    <img src="{{ $portfolioPhotoUrl }}" alt="{{ $portfolio->title }}"
                                        class="aspect-4/3 w-full object-cover transition group-hover:scale-105">
                                    <span class="block p-3">
                                        <span class="block font-medium text-heading">{{ $portfolio->title }}</span>
                                        <span class="mt-1 block text-xs text-body">Lihat foto dan keterangan</span>
                                    </span>
                                </button>

                                <div id="{{ $modalId }}" tabindex="-1" aria-hidden="true"
                                    aria-labelledby="{{ $modalId }}-title"
                                    class="fixed inset-0 z-50 hidden h-full w-full overflow-y-auto overflow-x-hidden p-4">
                                    <div class="relative mx-auto flex min-h-full w-full max-w-4xl items-center">
                                        <div class="relative w-full overflow-hidden rounded-base border border-default bg-neutral-primary shadow-lg">
                                            <div class="flex items-center justify-between border-b border-default p-4 sm:px-6">
                                                <h3 id="{{ $modalId }}-title" class="text-lg font-semibold text-heading">
                                                    {{ $portfolio->title }}
                                                </h3>
                                                <button type="button" data-modal-hide="{{ $modalId }}"
                                                    aria-label="Tutup galeri {{ $portfolio->title }}"
                                                    class="inline-flex size-9 items-center justify-center rounded-base text-body hover:bg-neutral-tertiary hover:text-heading focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <div class="grid gap-5 p-4 sm:p-6 md:grid-cols-[minmax(0,1.5fr)_minmax(14rem,1fr)]">
                                                <img src="{{ $portfolioPhotoUrl }}" alt="{{ $portfolio->title }}"
                                                    class="max-h-[70vh] w-full rounded-base bg-neutral-secondary-soft object-contain">
                                                <div class="flex flex-col gap-3">
                                                    <h4 class="font-semibold text-heading">Keterangan Pekerjaan</h4>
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
            </div>

            <aside class="flex flex-col gap-5">
                <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-4 text-lg font-semibold text-heading">Area Layanan</h2>

                    @if ($serviceAreas !== [] || $workerPoint !== null)
                        <div id="service-area-map" class="z-0 mb-4 h-64 w-full overflow-hidden rounded-base border border-default"
                            aria-label="Peta jangkauan layanan {{ $worker->user->name }}"></div>
                        <p class="-mt-2 mb-4 text-xs text-body">
                            Lingkaran = radius layanan dari pusat kecamatan.
                            @if ($workerPoint !== null)
                                Penanda = titik lokasi tukang.
                            @endif
                            Peta © OpenStreetMap.
                        </p>
                    @endif

                    <div class="flex flex-col gap-3">
                        @forelse ($worker->districts as $district)
                            <div class="rounded-base border border-default bg-neutral-secondary-soft p-3">
                                <p class="font-medium text-heading">{{ $district->name }}</p>
                                @if ($district->pivot->service_radius_km !== null)
                                    <p class="mt-1 text-sm text-body">
                                        Radius layanan {{ $district->pivot->service_radius_km }} km
                                    </p>
                                @else
                                    <p class="mt-1 text-sm text-body">Radius layanan belum ditentukan.</p>
                                @endif
                            </div>
                        @empty
                            <x-empty-state icon="fa-solid fa-location-dot" title="Area belum tersedia"
                                message="Informasi kecamatan layanan belum ditambahkan." />
                        @endforelse
                    </div>
                </section>

                <div class="flex items-start gap-3 rounded-base border border-warning-subtle bg-warning-soft p-4 text-sm text-fg-warning"
                    role="alert">
                    <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                    <div>
                        <h2 class="font-semibold">Perhatikan jangkauan layanan</h2>
                        <p class="mt-1 leading-relaxed">
                            Radius adalah perkiraan cakupan layanan pada kecamatan terkait, bukan jarak tempuh atau jaminan ketersediaan.
                            Konfirmasikan lokasi pekerjaan langsung dengan tukang sebelum mengajukan.
                        </p>
                    </div>
                </div>
            </aside>
        </section>

        <section id="ulasan" class="scroll-mt-20 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-heading">Ulasan Pelanggan</h2>
                    <p class="mt-1 text-sm text-body">Hanya dari pelanggan yang pesanannya sudah selesai dikerjakan tukang ini.</p>
                </div>
                @if ($worker->reviews_count > 0)
                    <div class="flex items-center gap-3">
                        <span class="text-3xl font-bold text-heading">{{ number_format((float) $worker->reviews_avg_rating, 1, ',', '.') }}</span>
                        <div>
                            <x-rating-stars :rating="$worker->reviews_avg_rating" class="[&>span]:hidden" />
                            <p class="text-xs text-body">dari {{ $worker->reviews_count }} ulasan</p>
                        </div>
                    </div>
                @endif
            </div>

            @if ($reviews->isEmpty())
                <x-empty-state icon="fa-solid fa-star" title="Belum ada ulasan"
                    message="Ulasan akan muncul setelah pelanggan menyelesaikan pesanan dengan tukang ini." />
            @else
                <ul role="list" class="divide-y divide-default">
                    @foreach ($reviews as $review)
                        <li class="flex gap-4 py-4 first:pt-0 last:pb-0">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-softer font-semibold text-fg-brand">
                                {{ mb_strtoupper(mb_substr($review->reviewerDisplayName(), 0, 1)) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-medium text-heading">{{ $review->reviewerDisplayName() }}</p>
                                    <span class="text-xs text-body">{{ $review->created_at?->format('d M Y') }}</span>
                                </div>
                                <x-rating-stars :rating="$review->rating" class="mt-1 text-sm" />
                                @if ($review->order)
                                    <p class="mt-1 text-xs text-body">Pekerjaan: {{ $review->order->title }}</p>
                                @endif
                                @if ($review->comment)
                                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-heading">{{ $review->comment }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($worker->reviews_count > $reviews->count())
                    <p class="mt-4 text-sm text-body">Menampilkan {{ $reviews->count() }} ulasan terbaru dari {{ $worker->reviews_count }}.</p>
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

                const map = window.L.map(mapContainer, { scrollWheelZoom: false }).setView([0.5203804, 101.4479099], 12);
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
                    layers.push(window.L.marker([workerPoint.latitude, workerPoint.longitude], { title: workerName })
                        .addTo(map)
                        .bindTooltip(workerName));
                }

                if (layers.length > 0) {
                    map.fitBounds(window.L.featureGroup(layers).getBounds(), { padding: [20, 20], maxZoom: 14 });
                }
            });
        </script>
    @endif
@endpush
