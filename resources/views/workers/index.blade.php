@extends('layouts.app')

@section('title', 'Cari Tukang')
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

{{-- Leaflet (JS + CSS) dimuat dari npm lewat resources/js/app.js. --}}

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <header class="flex flex-col gap-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand">
                Direktori <span class="px-2 text-brand/40">/</span> Mitra lokal Pekanbaru
            </p>
            <h1 class="max-w-5xl font-raleway text-4xl font-extrabold leading-[1.05] tracking-tight text-hijau-gelap sm:text-6xl lg:text-7xl">
                Keahlian yang kamu cari.
                <span class="block font-normal italic">Lebih dekat dari dugaan</span>
            </h1>
            <p class="max-w-2xl text-base leading-relaxed text-neutral-600 sm:text-lg">
                Temukan orang yang tepat untuk rencana besarmu, atau perbaikan kecilmu.
            </p>
        </header>

        <form method="GET" action="{{ route('workers.index') }}"
            class="border border-brand/25 bg-white/40 p-4 sm:p-5">
            <input id="active-worker-tab" type="hidden" name="tab" value="{{ $tab }}">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-heading">Jenis Tukang</label>
                    <select id="type" name="type"
                        class="block w-full border border-brand/30 bg-krem px-3 py-2.5 text-sm text-hijau-gelap focus:border-brand focus:ring-brand/20">
                        <option value="">Semua jenis</option>
                        @foreach ($workerTypes as $workerType)
                            <option value="{{ $workerType->id }}" @selected((string) $filters['type'] === (string) $workerType->id)>
                                {{ $workerType->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="district" class="mb-2 block text-sm font-medium text-heading">Kecamatan Layanan</label>
                    <select id="district" name="district"
                        class="block w-full border border-brand/30 bg-krem px-3 py-2.5 text-sm text-hijau-gelap focus:border-brand focus:ring-brand/20">
                        <option value="">Semua kecamatan</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}" @selected((string) $filters['district'] === (string) $district->id)>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('district')
                        <p class="mt-1 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_experience" class="mb-2 block text-sm font-medium text-heading">Pengalaman minimum</label>
                    <div class="relative">
                        <input type="number" id="min_experience" name="min_experience" min="0" max="80"
                            value="{{ $filters['min_experience'] }}"
                            class="block w-full border border-brand/30 bg-krem px-3 py-2.5 pe-14 text-sm text-hijau-gelap placeholder:text-neutral-500 focus:border-brand focus:ring-brand/20"
                            placeholder="Semua">
                        <span class="pointer-events-none absolute inset-y-0 inset-e-3 flex items-center text-sm text-neutral-600">tahun</span>
                    </div>
                    @error('min_experience')
                        <p class="mt-1 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col justify-end gap-3">
                    <label class="inline-flex cursor-pointer items-center gap-3">
                        <input type="checkbox" name="verified" value="1"
                            class="size-4 border-brand/40 text-brand focus:ring-brand/30"
                            @checked($filters['verified'])>
                        <span class="text-sm font-medium text-heading">Tukang terverifikasi saja</span>
                    </label>
                    <div class="flex gap-2">
                        <button type="submit"
                        class="inline-flex items-center gap-2 bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/25">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Terapkan
                        </button>
                        <a href="{{ route('workers.index', ['tab' => $tab]) }}"
                        class="inline-flex items-center border border-brand/30 px-4 py-2.5 text-sm font-semibold text-hijau-gelap transition hover:bg-white/60">
                            Reset
                        </a>
                    </div>
                </div>
            </div>

            {{--
                Lokasi pekerjaan: titik asal jarak dan filter jangkauan. Boleh lokasi sendiri
                atau alamat orang lain yang ingin dipesankan tukang (dipilih di peta, khusus Pekanbaru).
            --}}
            @php
                $pickerOpen = $filters['lat'] !== '' && $filters['loc'] === 'map';
            @endphp
            <div id="job-location" class="mt-4 flex flex-col gap-3 border-t border-brand/20 pt-4">
                <input type="hidden" name="loc" value="{{ $filters['lat'] !== '' ? $filters['loc'] : '' }}" data-origin-source>

                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                        <label class="inline-flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="reach" value="1"
                                class="size-4 border-brand/40 text-brand focus:ring-brand/30"
                                @checked($filters['reach'])>
                            <span class="text-sm font-medium text-heading">Menjangkau lokasi pekerjaan</span>
                        </label>

                        <p class="text-sm text-body" data-origin-status aria-live="polite">
                            <i class="fa-solid fa-location-dot me-1 text-fg-brand" aria-hidden="true"></i>
                            @if ($origin === null)
                                Lokasi pekerjaan belum dipilih.
                            @else
                                @if ($origin['source'] === 'map')
                                    Titik pekerjaan dipilih di peta
                                @elseif ($origin['source'] === 'device')
                                    Memakai lokasi perangkat
                                @else
                                    Memakai titik di <a href="{{ route('profile.edit') }}" class="font-medium text-fg-brand hover:underline">profil Anda</a>
                                @endif
                                @if ($origin['district'] ?? null)
                                    <span class="font-medium text-heading">(sekitar Kec. {{ $origin['district'] }})</span>
                                @endif
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-job-location-toggle aria-controls="job-location-panel"
                            aria-expanded="{{ $pickerOpen ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 border border-brand/35 px-4 py-2.5 text-sm font-semibold text-hijau-gelap transition hover:bg-white/60 focus:outline-none focus:ring-4 focus:ring-brand/20">
                            <i class="fa-solid fa-map-pin" aria-hidden="true"></i> Pilih titik di peta
                        </button>
                        <button type="button" data-origin-device
                            class="inline-flex items-center gap-2 border border-brand/20 px-4 py-2.5 text-sm font-medium text-hijau-gelap transition hover:bg-white/60 focus:outline-none focus:ring-4 focus:ring-brand/20">
                            <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Pakai lokasi perangkat
                        </button>
                    </div>
                </div>

                <div id="job-location-panel"
                    class="{{ $pickerOpen ? '' : 'hidden' }} border border-brand/20 bg-white/40 p-4">
                    <x-location-picker
                        latitude-name="lat"
                        longitude-name="lng"
                        :latitude="$filters['lat'] !== '' ? $filters['lat'] : null"
                        :longitude="$filters['lng'] !== '' ? $filters['lng'] : null"
                        :bounds="$serviceBounds"
                        :optional="false"
                        label="Titik Lokasi Pekerjaan (khusus Pekanbaru)"
                        help="Klik lokasi pekerjaan di peta. Tidak harus lokasi Anda, misalnya rumah keluarga yang ingin Anda pesankan tukang." />

                    <div class="mt-4 flex flex-wrap justify-end gap-2 border-t border-brand/20 pt-4">
                        <button type="submit" name="reach" value="1"
                            class="inline-flex items-center gap-2 bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/25">
                            <i class="fa-solid fa-magnifying-glass-location" aria-hidden="true"></i> Cari tukang yang menjangkau titik ini
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @if ($originOutsideArea)
            <div role="alert" class="flex items-center gap-3 rounded-base border border-warning-subtle bg-warning-soft p-4 text-sm text-fg-warning">
                <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
                <span>Titik lokasi berada di luar wilayah Pekanbaru, jadi tidak dipakai. Klik "Pilih titik di peta" lalu pilih titik di dalam Pekanbaru.</span>
            </div>
        @elseif ($reachIgnored)
            <div role="alert" class="flex items-center gap-3 rounded-base border border-warning-subtle bg-warning-soft p-4 text-sm text-fg-warning">
                <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
                <span>
                    Filter "Menjangkau lokasi pekerjaan" belum diterapkan karena titik lokasinya belum dipilih.
                    Klik "Pilih titik di peta" atau "Pakai lokasi perangkat"@auth, atau atur titik lokasi di <a href="{{ route('profile.edit') }}" class="font-medium underline">profil</a>@endauth.
                </span>
            </div>
        @endif

        <div>
            <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-base text-body">
                    <span class="font-semibold text-heading">{{ $workers->total() }}</span> tukang siap membantu
                </p>
                <ul id="worker-tabs" class="inline-flex self-start border border-brand/30 text-sm font-medium"
                    data-tabs-toggle="#worker-tabs-content"
                    data-tabs-active-classes="bg-brand text-white"
                    data-tabs-inactive-classes="bg-transparent text-hijau-gelap hover:bg-white/50"
                    role="tablist">
                    <li role="presentation">
                        <button id="list-tab" data-tabs-target="#list-panel" type="button" role="tab"
                            aria-controls="list-panel" aria-selected="{{ $tab === 'list' ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 border-e border-brand/30 px-5 py-3 transition {{ $tab === 'list' ? 'bg-brand text-white' : 'bg-transparent text-hijau-gelap hover:bg-white/50' }}">
                            <i class="fa-solid fa-list" aria-hidden="true"></i> Daftar
                        </button>
                    </li>
                    <li role="presentation">
                        <button id="map-tab" data-tabs-target="#map-panel" type="button" role="tab"
                            aria-controls="map-panel" aria-selected="{{ $tab === 'map' ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 px-5 py-3 transition {{ $tab === 'map' ? 'bg-brand text-white' : 'bg-transparent text-hijau-gelap hover:bg-white/50' }}">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Peta
                        </button>
                    </li>
                </ul>
            </div>

            <div id="worker-tabs-content">
                <section id="list-panel" role="tabpanel" aria-labelledby="list-tab"
                    class="@if ($tab !== 'list') hidden @endif">
                    @if ($workers->isEmpty())
                        <div class="rounded-base border border-default bg-neutral-primary-soft py-12">
                            <x-empty-state icon="fa-solid fa-magnifying-glass" title="Tukang tidak ditemukan"
                                message="Coba ubah filter jenis tukang, kecamatan, pengalaman, atau verifikasi." />
                        </div>
                    @else
                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                            @foreach ($workers as $worker)
                                @php
                                    $selectedServiceDistrict = $filters['district']
                                        ? $worker->districts->firstWhere('id', (int) $filters['district'])
                                        : null;
                                    $serviceRadius = $filters['district']
                                        ? $selectedServiceDistrict?->pivot?->service_radius_km
                                        : $worker->districts->max(fn ($district) => $district->pivot->service_radius_km);
                                    $distanceKm = $distances[$worker->id] ?? null;
                                    $latestPortfolio = $worker->latestPortfolio;
                                    $workerPhoto =
                                        photo_url($latestPortfolio?->photo ?? $worker->user->photo) ??
                                        asset('images/demo/profiles/worker-01.jpg');
                                @endphp
                                <article class="group overflow-hidden border border-brand/35 transition hover:border-brand/70">
                                    <a href="{{ route('workers.show', $worker) }}"
                                        aria-label="Lihat profil {{ $worker->user->name }}"
                                        class="relative block aspect-[1.6/1] overflow-hidden bg-brand-softer focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
                                        <img src="{{ $workerPhoto }}"
                                            alt="{{ $latestPortfolio?->title ?? 'Foto ' . $worker->user->name }}"
                                            class="size-full object-cover transition duration-500 group-hover:scale-105">

                                        @if ($worker->verified_at)
                                            <span
                                                class="absolute bottom-3 left-3 inline-flex items-center gap-2 border border-brand/20 bg-krem px-3 py-2 text-sm font-semibold text-hijau-gelap shadow-sm">
                                                <i class="fa-solid fa-shield-halved text-brand" aria-hidden="true"></i>
                                                Terverifikasi
                                            </span>
                                        @endif
                                    </a>

                                    <div class="p-4 sm:p-5">
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <p class="text-xs font-bold uppercase tracking-wide text-brand">
                                                {{ $worker->workerType->name }}
                                            </p>

                                            @if ($worker->reviews_count > 0)
                                                <p class="inline-flex items-center gap-1.5 text-sm font-semibold text-hijau-gelap"
                                                    aria-label="Rating {{ number_format((float) $worker->reviews_avg_rating, 1) }} dari 5, {{ $worker->reviews_count }} ulasan">
                                                    <i class="fa-solid fa-star text-brand" aria-hidden="true"></i>
                                                    {{ number_format((float) $worker->reviews_avg_rating, 1) }}
                                                    <span class="font-normal text-neutral-500">({{ $worker->reviews_count }})</span>
                                                </p>
                                            @else
                                                <p class="text-sm text-neutral-500">Belum ada ulasan</p>
                                            @endif
                                        </div>

                                        <h2 class="mt-4 font-raleway text-xl font-bold text-hijau-gelap sm:text-2xl">
                                            <a href="{{ route('workers.show', $worker) }}"
                                                class="rounded-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
                                                {{ $worker->user->name }}
                                            </a>
                                        </h2>

                                        <p class="mt-2 text-sm text-neutral-600">
                                            {{ $worker->experience_years ?? 0 }} tahun pengalaman
                                            <span class="px-1 text-neutral-400" aria-hidden="true">&middot;</span>
                                            {{ $worker->districts->pluck('name')->join(', ') ?: '-' }}
                                        </p>

                                        @if ($distanceKm !== null)
                                            <p class="mt-1 text-xs text-neutral-500">
                                                {{ $worker->user->hasLocation() ? '' : '± ' }}{{ \App\Support\Haversine::format($distanceKm) }}
                                                dari lokasi pekerjaan{{ $serviceRadius !== null ? ' · jangkauan '.$serviceRadius.' km' : '' }}
                                            </p>
                                        @elseif ($serviceRadius !== null)
                                            <p class="mt-1 text-xs text-neutral-500">
                                                @if ($selectedServiceDistrict)
                                                    Jangkauan {{ $selectedServiceDistrict->name }}: {{ $serviceRadius }} km
                                                @else
                                                    Jangkauan maksimum: {{ $serviceRadius }} km
                                                @endif
                                            </p>
                                        @endif

                                        <a href="{{ route('workers.show', $worker) }}"
                                            class="mt-5 flex items-center justify-between gap-4 border-t border-neutral-300 pt-4 text-sm font-medium text-neutral-700 transition hover:text-brand">
                                            <span class="line-clamp-1">
                                                {{ $latestPortfolio?->title ?? ($worker->description ?? 'Lihat profil tukang') }}
                                            </span>
                                            <i class="fa-solid fa-arrow-right shrink-0" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $workers->links() }}
                        </div>
                    @endif
                </section>

                <section id="map-panel" role="tabpanel" aria-labelledby="map-tab"
                    class="@if ($tab !== 'map') hidden @endif">
                    @if ($workers->isEmpty())
                        <div class="rounded-base border border-default bg-neutral-primary-soft py-12">
                            <x-empty-state icon="fa-solid fa-map-location-dot" title="Belum ada tukang di peta"
                                message="Ubah filter untuk melihat lokasi tukang." />
                        </div>
                    @elseif ($mapWorkers === [])
                        <div class="rounded-base border border-default bg-neutral-primary-soft py-12">
                            <x-empty-state icon="fa-solid fa-map-location-dot" title="Belum ada tukang di peta"
                                message="Tukang yang cocok belum memiliki titik lokasi maupun kecamatan layanan." />
                        </div>
                    @else
                        <p class="mb-4 text-sm text-body">
                            Peta menampilkan semua <span class="font-semibold text-heading">{{ count($mapWorkers) }}</span>
                            tukang hasil filter. Klik penanda untuk melihat profil.
                        </p>
                        <div class="overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs">
                            <div id="workers-map" class="h-128 w-full" aria-label="Peta lokasi tukang hasil filter"></div>
                            <p class="border-t border-default px-4 py-3 text-xs text-body">
                                Penanda menunjukkan titik lokasi tukang, bukan posisi real-time. Tukang yang belum mengatur titik lokasi
                                ditempatkan di sekitar pusat kecamatan layanannya (ditandai "perkiraan"). Peta © OpenStreetMap.
                            </p>
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    @include('partials.brand-footer')
@endsection

@push('scripts')
    <script>
        // Lokasi pekerjaan: panel peta, sumber titik (loc), dan tombol cepat lokasi perangkat.
        (() => {
            const section = document.getElementById('job-location');
            const form = section.closest('form');
            const panel = document.getElementById('job-location-panel');
            const toggle = section.querySelector('[data-job-location-toggle]');
            const deviceButton = section.querySelector('[data-origin-device]');
            const sourceInput = section.querySelector('[data-origin-source]');
            const latitudeInput = form.querySelector('input[name="lat"]');
            const longitudeInput = form.querySelector('input[name="lng"]');
            const statusText = section.querySelector('[data-origin-status]');
            const bounds = @json($serviceBounds);

            toggle.addEventListener('click', () => {
                const open = panel.classList.toggle('hidden') === false;
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            // Pemilih peta memberi tahu dari mana titik berasal (klik peta atau GPS di dalam panel).
            section.addEventListener('location-picker:change', (event) => {
                sourceInput.value = event.detail.source ?? '';
            });

            deviceButton.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    statusText.textContent = 'Browser ini tidak mendukung lokasi perangkat.';
                    return;
                }

                statusText.textContent = 'Mengambil lokasi perangkat...';
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const { latitude, longitude } = position.coords;
                        const insidePekanbaru = latitude >= bounds.south && latitude <= bounds.north
                            && longitude >= bounds.west && longitude <= bounds.east;

                        if (!insidePekanbaru) {
                            statusText.textContent = 'Lokasi perangkat Anda di luar Pekanbaru. Klik "Pilih titik di peta" untuk memilih lokasi pekerjaan.';
                            return;
                        }

                        latitudeInput.value = latitude.toFixed(7);
                        longitudeInput.value = longitude.toFixed(7);
                        sourceInput.value = 'device';
                        form.querySelector('input[type="checkbox"][name="reach"]').checked = true;
                        form.submit();
                    },
                    () => {
                        statusText.textContent = 'Lokasi perangkat tidak bisa diambil. Izinkan akses lokasi di browser, atau pilih titik di peta.';
                    },
                    { enableHighAccuracy: true, timeout: 10000 },
                );
            });
        })();
    </script>

    @if ($mapWorkers !== [])
        <script>
            (() => {
                const origin = @json($origin);
                const workers = @json($mapWorkers);
                const mapButton = document.getElementById('map-tab');
                const listButton = document.getElementById('list-tab');
                const activeTabInput = document.getElementById('active-worker-tab');
                const mapContainer = document.getElementById('workers-map');
                let map;

                function syncTab(tab) {
                    activeTabInput.value = tab;

                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', tab);
                    window.history.replaceState({}, '', url);

                    document.querySelectorAll('#worker-tabs-content nav[aria-label="Navigasi halaman"] a')
                        .forEach((link) => {
                            const pageUrl = new URL(link.href);
                            pageUrl.searchParams.set('tab', tab);
                            link.href = pageUrl.toString();
                        });
                }

                function showMap() {
                    if (!mapContainer || !window.L || map) {
                        if (map) {
                            window.setTimeout(() => map.invalidateSize(), 50);
                        }

                        return;
                    }

                    map = window.L.map(mapContainer).setView([0.5203804, 101.4479099], 12);
                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                    }).addTo(map);

                    const bounds = [];

                    // Satu L.marker per tukang. Popup dibangun dengan textContent agar nama tidak bisa menyisipkan HTML.
                    workers.forEach((worker) => {
                        const coordinates = [worker.latitude, worker.longitude];
                        bounds.push(coordinates);

                        const popup = document.createElement('div');
                        const title = document.createElement('strong');
                        const type = document.createElement('p');
                        const details = document.createElement('p');
                        const link = document.createElement('a');

                        title.textContent = worker.verified ? `${worker.name} ✓` : worker.name;
                        type.textContent = worker.type;
                        type.style.margin = '2px 0';
                        details.textContent = [
                            worker.districts,
                            worker.distance ? `${worker.distance} dari lokasi pekerjaan` : null,
                            worker.approximate ? 'lokasi perkiraan' : null,
                        ].filter(Boolean).join(' · ');
                        details.style.margin = '0 0 6px';
                        link.href = worker.url;
                        link.textContent = 'Lihat profil →';

                        popup.append(title, type, details, link);

                        window.L.marker(coordinates, {
                            title: worker.name,
                            opacity: worker.approximate ? 0.75 : 1,
                        }).addTo(map).bindPopup(popup);
                    });

                    if (origin) {
                        const originPoint = [origin.latitude, origin.longitude];
                        bounds.push(originPoint);

                        window.L.circleMarker(originPoint, {
                            radius: 9,
                            color: '#ffffff',
                            weight: 3,
                            fillColor: '#174c3c',
                            fillOpacity: 1,
                        }).addTo(map).bindTooltip('Lokasi pekerjaan', { permanent: true, direction: 'top', offset: [0, -10] });
                    }

                    if (bounds.length > 1) {
                        map.fitBounds(bounds, { padding: [24, 24] });
                    } else if (bounds.length === 1) {
                        map.setView(bounds[0], 15);
                    }
                }

                mapButton?.addEventListener('click', () => {
                    syncTab('map');
                    window.setTimeout(showMap, 50);
                });

                listButton?.addEventListener('click', () => {
                    syncTab('list');
                });

                if (mapButton?.getAttribute('aria-selected') === 'true') {
                    window.addEventListener('load', showMap, { once: true });
                }
            })();
        </script>
    @endif
@endpush
