@extends('layouts.app')

@section('title', 'Cari Tukang')

{{-- Leaflet (JS + CSS) dimuat dari npm lewat resources/js/app.js. --}}

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-6">
        <header class="flex flex-col gap-2">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl">Cari Tukang</h1>
            <p class="text-sm text-body">Temukan tukang aktif sesuai jenis pekerjaan dan area layanan Anda.</p>
        </header>

        <form method="GET" action="{{ route('workers.index') }}"
            class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-5">
            <input id="active-worker-tab" type="hidden" name="tab" value="{{ $tab }}">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-heading">Jenis Tukang</label>
                    <select id="type" name="type"
                        class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">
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
                        class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">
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
                            class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 pe-14 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand"
                            placeholder="Semua">
                        <span class="pointer-events-none absolute inset-y-0 inset-e-3 flex items-center text-sm text-body">tahun</span>
                    </div>
                    @error('min_experience')
                        <p class="mt-1 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col justify-end gap-3">
                    <label class="inline-flex cursor-pointer items-center gap-3">
                        <input type="checkbox" name="verified" value="1"
                            class="size-4 rounded border-default-medium text-brand focus:ring-brand"
                            @checked($filters['verified'])>
                        <span class="text-sm font-medium text-heading">Tukang terverifikasi saja</span>
                    </label>
                    <div class="flex gap-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Terapkan
                        </button>
                        <a href="{{ route('workers.index', ['tab' => $tab]) }}"
                            class="inline-flex items-center rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading hover:bg-neutral-tertiary-medium">
                            Reset
                        </a>
                    </div>
                </div>
            </div>

            {{-- Lokasi saya: titik asal jarak dan filter jangkauan --}}
            <div id="my-location" class="mt-4 flex flex-col gap-3 border-t border-default pt-4 md:flex-row md:items-center md:justify-between">
                <input type="hidden" name="lat" value="{{ $filters['lat'] }}" data-origin-latitude>
                <input type="hidden" name="lng" value="{{ $filters['lng'] }}" data-origin-longitude>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                    <label class="inline-flex cursor-pointer items-center gap-3">
                        <input type="checkbox" name="reach" value="1"
                            class="size-4 rounded border-default-medium text-brand focus:ring-brand"
                            @checked($filters['reach'])>
                        <span class="text-sm font-medium text-heading">Menjangkau lokasi saya</span>
                    </label>

                    <p class="text-sm text-body" data-origin-status aria-live="polite">
                        <i class="fa-solid fa-location-dot me-1 text-fg-brand" aria-hidden="true"></i>
                        @if ($origin === null)
                            Lokasi Anda belum diketahui.
                        @elseif ($origin['source'] === 'device')
                            Memakai lokasi perangkat.
                        @else
                            Memakai titik lokasi di <a href="{{ route('profile.edit') }}" class="font-medium text-fg-brand hover:underline">profil Anda</a>.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="button" data-origin-device
                        class="inline-flex items-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Pakai lokasi perangkat
                    </button>
                    @guest
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center rounded-base px-4 py-2.5 text-sm font-medium text-fg-brand hover:bg-brand-softer">
                            Masuk untuk memakai lokasi profil
                        </a>
                    @endguest
                </div>
            </div>
        </form>

        @if ($reachIgnored)
            <div role="alert" class="flex items-center gap-3 rounded-base border border-warning-subtle bg-warning-soft p-4 text-sm text-fg-warning">
                <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
                <span>
                    Filter "Menjangkau lokasi saya" belum diterapkan karena lokasi Anda belum diketahui.
                    Klik "Pakai lokasi perangkat"@auth atau atur titik lokasi di <a href="{{ route('profile.edit') }}" class="font-medium underline">profil</a>@endauth.
                </span>
            </div>
        @endif

        <div>
            <div class="border-b border-default">
                <ul id="worker-tabs" class="-mb-px flex flex-wrap text-center text-sm font-medium" data-tabs-toggle="#worker-tabs-content"
                    data-tabs-active-classes="border-brand text-fg-brand"
                    data-tabs-inactive-classes="border-transparent text-body hover:border-default-medium hover:text-heading"
                    role="tablist">
                    <li role="presentation">
                        <button id="list-tab" data-tabs-target="#list-panel" type="button" role="tab"
                            aria-controls="list-panel" aria-selected="{{ $tab === 'list' ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 rounded-t-base border-b-2 px-5 py-3">
                            <i class="fa-solid fa-list" aria-hidden="true"></i> Daftar
                        </button>
                    </li>
                    <li role="presentation">
                        <button id="map-tab" data-tabs-target="#map-panel" type="button" role="tab"
                            aria-controls="map-panel" aria-selected="{{ $tab === 'map' ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 rounded-t-base border-b-2 px-5 py-3">
                            <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Peta
                        </button>
                    </li>
                </ul>
            </div>

            <div id="worker-tabs-content" class="pt-5">
                <section id="list-panel" role="tabpanel" aria-labelledby="list-tab"
                    class="@if ($tab !== 'list') hidden @endif">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <p class="text-sm text-body">
                            Menampilkan <span class="font-semibold text-heading">{{ $workers->total() }}</span> tukang aktif
                            yang cocok dengan filter.
                        </p>
                    </div>

                    @if ($workers->isEmpty())
                        <div class="rounded-base border border-default bg-neutral-primary-soft py-12">
                            <x-empty-state icon="fa-solid fa-magnifying-glass" title="Tukang tidak ditemukan"
                                message="Coba ubah filter jenis tukang, kecamatan, pengalaman, atau verifikasi." />
                        </div>
                    @else
                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($workers as $worker)
                                @php
                                    $selectedServiceDistrict = $filters['district']
                                        ? $worker->districts->firstWhere('id', (int) $filters['district'])
                                        : null;
                                    $serviceRadius = $filters['district']
                                        ? $selectedServiceDistrict?->pivot?->service_radius_km
                                        : $worker->districts->max(fn ($district) => $district->pivot->service_radius_km);
                                    $distanceKm = $distances[$worker->id] ?? null;
                                @endphp
                                <div class="flex flex-col gap-3">
                                    <x-worker-card
                                        :photo="$worker->user->photo"
                                        :name="$worker->user->name"
                                        :type="$worker->workerType->name"
                                        :experience="$worker->experience_years ?? 0"
                                        :district="$worker->districts->pluck('name')->join(', ') ?: '-'"
                                        :badge="$worker->verified_at ? 'Terverifikasi' : null">
                                        @if ($distanceKm !== null)
                                            {{-- Tanpa titik lokasi tukang, jarak diukur ke pusat kecamatan layanan terdekat. --}}
                                            {{ $worker->user->hasLocation() ? '' : '± ' }}{{ \App\Support\Haversine::format($distanceKm) }} dari lokasi Anda{{ $serviceRadius !== null ? ' · jangkauan '.$serviceRadius.' km' : '' }}
                                        @elseif ($serviceRadius !== null)
                                            @if ($selectedServiceDistrict)
                                                Jangkauan {{ $selectedServiceDistrict->name }}: {{ $serviceRadius }} km
                                            @else
                                                Jangkauan maksimum: {{ $serviceRadius }} km
                                            @endif
                                        @endif
                                    </x-worker-card>
                                    <a href="{{ route('workers.show', $worker) }}"
                                        aria-label="Lihat profil {{ $worker->user->name }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-base border border-brand px-4 py-2.5 text-sm font-medium text-fg-brand hover:bg-brand hover:text-white focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                        Lihat Profil <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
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
                                message="Ubah filter untuk melihat kecamatan layanan tukang." />
                        </div>
                    @elseif ($mapLocations === [])
                        <div class="rounded-base border border-default bg-neutral-primary-soft py-12">
                            <x-empty-state icon="fa-solid fa-map-location-dot" title="Belum ada tukang di peta"
                                message="Kecamatan layanan tukang yang cocok belum memiliki titik koordinat." />
                        </div>
                    @else
                        <div class="overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs">
                            <div id="workers-map" class="h-128 w-full" aria-label="Peta kecamatan layanan tukang"></div>
                            <p class="border-t border-default px-4 py-3 text-xs text-body">
                                Titik menunjukkan kecamatan layanan, bukan posisi real-time tukang. Lingkaran menandai jangkauan layanan yang tersedia.
                                Peta © OpenStreetMap.
                            </p>
                        </div>
                        <div class="mt-6">
                            {{ $workers->links() }}
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // "Pakai lokasi perangkat": isi lat/lng dari GPS browser, centang filter jangkauan, lalu kirim form.
        (() => {
            const button = document.querySelector('[data-origin-device]');
            const latitudeInput = document.querySelector('[data-origin-latitude]');
            const longitudeInput = document.querySelector('[data-origin-longitude]');
            const statusText = document.querySelector('[data-origin-status]');

            button?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    statusText.textContent = 'Browser ini tidak mendukung lokasi perangkat.';
                    return;
                }

                statusText.textContent = 'Mengambil lokasi perangkat...';
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        latitudeInput.value = position.coords.latitude.toFixed(7);
                        longitudeInput.value = position.coords.longitude.toFixed(7);
                        button.form.querySelector('input[name="reach"]').checked = true;
                        button.form.submit();
                    },
                    () => {
                        statusText.textContent = 'Lokasi perangkat tidak bisa diambil. Izinkan akses lokasi di browser, lalu coba lagi.';
                    },
                    { enableHighAccuracy: true, timeout: 10000 },
                );
            });
        })();
    </script>

    @if ($mapLocations !== [])
        <script>
            (() => {
                const origin = {{ \Illuminate\Support\Js::from($origin) }};
                const locations = {{ \Illuminate\Support\Js::from($mapLocations) }};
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

                    const mapCenter = locations.length
                        ? [
                            locations.reduce((sum, location) => sum + location.latitude, 0) / locations.length,
                            locations.reduce((sum, location) => sum + location.longitude, 0) / locations.length,
                        ]
                        : [0.5203804, 101.4479099];

                    map = window.L.map(mapContainer).setView(mapCenter, 12);
                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                    }).addTo(map);

                    const bounds = [];

                    locations.forEach((location) => {
                        const coordinates = [location.latitude, location.longitude];
                        bounds.push(coordinates);

                        const marker = window.L.marker(coordinates).addTo(map);
                        const popup = document.createElement('div');
                        const title = document.createElement('strong');
                        const workerList = document.createElement('ul');

                        title.textContent = location.name;
                        workerList.className = 'mt-2 list-inside list-disc';

                        location.workers.forEach((worker) => {
                            const item = document.createElement('li');
                            const range = worker.radius_km ? ` · Jangkauan ${worker.radius_km} km` : '';

                            item.textContent = `${worker.name} — ${worker.type}${range}`;
                            workerList.appendChild(item);

                            if (worker.radius_km) {
                                window.L.circle(coordinates, {
                                    radius: worker.radius_km * 1000,
                                    color: '#16a34a',
                                    fillColor: '#22c55e',
                                    fillOpacity: 0.12,
                                    weight: 1,
                                }).addTo(map);
                            }
                        });

                        popup.append(title, workerList);
                        marker.bindPopup(popup);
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
                        }).addTo(map).bindTooltip('Lokasi Anda', { permanent: true, direction: 'top', offset: [0, -10] });
                    }

                    if (bounds.length > 1) {
                        map.fitBounds(bounds, { padding: [24, 24] });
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
