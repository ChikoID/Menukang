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

            {{--
                Lokasi pekerjaan: titik asal jarak dan filter jangkauan. Boleh lokasi sendiri
                atau alamat orang lain yang ingin dipesankan tukang (dipilih di peta, khusus Pekanbaru).
            --}}
            @php
                $pickerOpen = $filters['lat'] !== '' && $filters['loc'] === 'map';
            @endphp
            <div id="job-location" class="mt-4 flex flex-col gap-3 border-t border-default pt-4">
                <input type="hidden" name="loc" value="{{ $filters['lat'] !== '' ? $filters['loc'] : '' }}" data-origin-source>

                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                        <label class="inline-flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="reach" value="1"
                                class="size-4 rounded border-default-medium text-brand focus:ring-brand"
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
                            class="inline-flex items-center gap-2 rounded-base border border-brand px-4 py-2.5 text-sm font-medium text-fg-brand shadow-xs hover:bg-brand-softer focus:outline-none focus:ring-4 focus:ring-brand-medium">
                            <i class="fa-solid fa-map-pin" aria-hidden="true"></i> Pilih titik di peta
                        </button>
                        <button type="button" data-origin-device
                            class="inline-flex items-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                            <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Pakai lokasi perangkat
                        </button>
                    </div>
                </div>

                <div id="job-location-panel"
                    class="{{ $pickerOpen ? '' : 'hidden' }} rounded-base border border-default bg-neutral-primary p-4">
                    <x-location-picker
                        latitude-name="lat"
                        longitude-name="lng"
                        :latitude="$filters['lat'] !== '' ? $filters['lat'] : null"
                        :longitude="$filters['lng'] !== '' ? $filters['lng'] : null"
                        :bounds="$serviceBounds"
                        :optional="false"
                        label="Titik Lokasi Pekerjaan (khusus Pekanbaru)"
                        help="Klik lokasi pekerjaan di peta. Tidak harus lokasi Anda, misalnya rumah keluarga yang ingin Anda pesankan tukang." />

                    <div class="mt-4 flex flex-wrap justify-end gap-2 border-t border-default pt-4">
                        <button type="submit" name="reach" value="1"
                            class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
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
                                        :rating="$worker->reviews_avg_rating ?? 0"
                                        :badge="$worker->verified_at ? 'Terverifikasi' : null">
                                        @if ($distanceKm !== null)
                                            {{-- Tanpa titik lokasi tukang, jarak diukur ke pusat kecamatan layanan terdekat. --}}
                                            {{ $worker->user->hasLocation() ? '' : '± ' }}{{ \App\Support\Haversine::format($distanceKm) }} dari lokasi pekerjaan{{ $serviceRadius !== null ? ' · jangkauan '.$serviceRadius.' km' : '' }}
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
