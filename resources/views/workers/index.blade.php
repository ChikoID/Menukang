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
    <span class="hidden h-5 w-px shrink-0 bg-brand/20 md:block" aria-hidden="true"></span>

    @guest
        <a href="{{ route('login') }}"
            class="whitespace-nowrap px-1 py-2 text-sm font-bold text-neutral-800 transition hover:text-brand">
            Masuk
        </a>
        <a href="{{ route('register') }}"
            class="ui-btn ui-btn-primary">
            Daftar
            <x-lucide-arrow-right class="h-4 w-4" />
        </a>
    @endguest
@endsection

{{-- Leaflet (JS + CSS) dimuat dari npm lewat resources/js/app.js. --}}

@section('content')
    @php
        $pickerOpen = $filters['lat'] !== '' && $filters['loc'] === 'map';
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-10 sm:px-6 sm:py-12 lg:px-8"
        x-data="workerSearch(@js([
            'tab' => $tab,
            'pickerOpen' => $pickerOpen,
            'source' => $filters['lat'] !== '' ? $filters['loc'] : '',
            'reach' => (bool) $filters['reach'],
            'workers' => $mapWorkers,
            'origin' => $origin,
        ]))">
        <header class="flex flex-col gap-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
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
            class="border border-brand/30 bg-white/50 p-4 sm:p-5">
            <input type="hidden" name="tab" value="{{ $tab }}" :value="tab">
            <div class="mb-4 border-b border-brand/20 pb-4">
                <h2 class="font-raleway text-xl font-bold text-hijau-gelap sm:text-xl">Filter tukang</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="type" class="mb-2 block text-base font-semibold text-hijau-gelap">Jenis tukang</label>
                    <select id="type" name="type"
                        class="min-h-12 block w-full border border-brand/30 bg-krem px-4 py-3 text-base text-hijau-gelap focus:border-brand focus:ring-4 focus:ring-brand/20">
                        <option value="">Semua jenis</option>
                        @foreach ($workerTypes as $workerType)
                            <option value="{{ $workerType->id }}" @selected((string) $filters['type'] === (string) $workerType->id)>
                                {{ $workerType->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="district" class="mb-2 block text-base font-semibold text-hijau-gelap">Kecamatan</label>
                    <select id="district" name="district"
                        class="min-h-12 block w-full border border-brand/30 bg-krem px-4 py-3 text-base text-hijau-gelap focus:border-brand focus:ring-4 focus:ring-brand/20">
                        <option value="">Semua kecamatan</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}" @selected((string) $filters['district'] === (string) $district->id)>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('district')
                        <p class="mt-1 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_experience" class="mb-2 block text-base font-semibold text-hijau-gelap">Pengalaman minimum</label>
                    <div class="relative">
                        <input type="number" id="min_experience" name="min_experience" min="0" max="80"
                            value="{{ $filters['min_experience'] }}"
                            class="min-h-12 block w-full border border-brand/30 bg-krem px-4 py-3 pe-20 text-base text-hijau-gelap placeholder:text-neutral-500 focus:border-brand focus:ring-4 focus:ring-brand/20"
                            placeholder="Semua" inputmode="numeric">
                        <span class="pointer-events-none absolute inset-y-0 inset-e-4 flex items-center text-base text-neutral-600">tahun</span>
                    </div>
                    @error('min_experience')
                        <p class="mt-1 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col">
                    <span class="mb-2 block text-base font-semibold text-hijau-gelap">Lainnya</span>
                    <label class="flex min-h-12 cursor-pointer items-center gap-3 border border-brand/25 bg-krem px-4 py-3 transition hover:border-brand/50 has-checked:border-brand has-checked:bg-brand/5">
                        <input type="checkbox" name="verified" value="1"
                            class="size-5 shrink-0 border-brand/40 text-brand focus:ring-4 focus:ring-brand/20"
                            @checked($filters['verified'])>
                        <span class="text-base font-semibold text-hijau-gelap">Terverifikasi saja</span>
                    </label>
                </div>
            </div>

            {{--
                Lokasi pekerjaan: titik asal jarak dan filter jangkauan. Boleh lokasi sendiri
                atau alamat orang lain yang ingin dipesankan tukang (dipilih di peta, khusus Pekanbaru).
            --}}
            <details id="job-location" class="mt-4 border-t border-brand/20 pt-4" @location-change="locationChanged($event.detail)" @if ($filters['lat'] !== '' || $filters['reach']) open @endif>
                <summary class="cursor-pointer text-base font-semibold text-hijau-gelap marker:text-brand focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/20">
                    Lokasi pekerjaan <span class="font-normal text-neutral-600">(opsional)</span>
                </summary>
                <input type="hidden" name="loc" value="{{ $filters['lat'] !== '' ? $filters['loc'] : '' }}" :value="source">

                <div class="mt-4 flex flex-col gap-4">
                    <input type="hidden" name="reach" value="0">
                    <label class="flex min-h-12 cursor-pointer items-center gap-3 border border-brand/25 bg-krem px-4 py-3 transition hover:border-brand/50 has-checked:border-brand has-checked:bg-brand/5">
                        <input type="checkbox" name="reach" value="1" x-model="reach"
                            class="size-5 shrink-0 border-brand/40 text-brand focus:ring-4 focus:ring-brand/20"
                            @checked($filters['reach'])>
                        <span class="text-base font-semibold text-hijau-gelap">Tukang yang menjangkau lokasi ini</span>
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="flex items-start gap-2 text-base text-neutral-700" aria-live="polite">
                            <i class="fa-solid fa-location-dot mt-1 text-brand" aria-hidden="true"></i>
                            <span>
                                @if ($origin === null)
                                    Lokasi belum dipilih
                                @else
                                    @if ($origin['source'] === 'map')
                                        Lokasi dipilih di peta
                                    @elseif ($origin['source'] === 'device')
                                        Lokasi perangkat
                                    @else
                                        Lokasi dari <a href="{{ route('profile.edit') }}" class="font-semibold text-brand underline underline-offset-2">profil</a>
                                    @endif
                                    @if ($origin['district'] ?? null)
                                        <span class="font-semibold text-hijau-gelap">(Kec. {{ $origin['district'] }})</span>
                                    @endif
                                @endif
                            </span>
                        </p>

                        <div>
                            <button type="button" @click="pickerOpen = ! pickerOpen" aria-controls="job-location-panel"
                                aria-expanded="{{ $pickerOpen ? 'true' : 'false' }}" :aria-expanded="pickerOpen"
                                class="ui-btn ui-btn-outline">
                                <i class="fa-solid fa-map-pin" aria-hidden="true"></i> Pilih titik
                            </button>
                        </div>
                    </div>

                    <div id="job-location-panel" :class="{ 'hidden': ! pickerOpen }"
                        class="{{ $pickerOpen ? '' : 'hidden' }} border border-brand/20 bg-white/60 p-4">
                        <x-location-picker
                            latitude-name="lat"
                            longitude-name="lng"
                            :latitude="$filters['lat'] !== '' ? $filters['lat'] : null"
                            :longitude="$filters['lng'] !== '' ? $filters['lng'] : null"
                            :bounds="$serviceBounds"
                            :optional="false"
                            label="Titik pekerjaan"
                            help="Pilih titik rumah atau proyek di peta." />
                    </div>
                </div>
            </details>

            <div class="mt-4 flex flex-col gap-3 border-t border-brand/20 pt-4 sm:flex-row">
                <button type="submit"
                    class="ui-btn ui-btn-primary w-full sm:w-auto">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    Cari tukang
                </button>
                <a href="{{ route('workers.index', ['tab' => $tab]) }}"
                    class="ui-btn ui-btn-outline w-full sm:w-auto">
                    Reset
                </a>
            </div>
        </form>

        @if ($originOutsideArea)
            <div role="alert" class="flex items-center gap-3 border border-amber-700/25 bg-amber-100/70 p-4 text-sm text-amber-900">
                <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
                <span>Lokasi di luar Pekanbaru. Pilih titik di dalam Pekanbaru.</span>
            </div>
        @elseif ($reachIgnored)
            <div role="alert" class="flex items-center gap-3 border border-amber-700/25 bg-amber-100/70 p-4 text-sm text-amber-900">
                <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
                <span>Pilih titik pekerjaan untuk memakai filter jangkauan.</span>
            </div>
        @endif

        <div>
            <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-base text-neutral-600">
                    <span class="font-semibold text-hijau-gelap">{{ $workers->total() }}</span> tukang siap membantu
                </p>
                <ul id="worker-tabs" class="inline-flex self-start border border-brand/30 text-sm font-medium" role="tablist">
                    <li role="presentation">
                        <button id="list-tab" @click="selectTab('list')" type="button" role="tab"
                            aria-controls="list-panel" aria-selected="{{ $tab === 'list' ? 'true' : 'false' }}"
                            :aria-selected="tab === 'list'"
                            :class="tab === 'list' ? 'bg-brand text-white' : 'bg-transparent text-hijau-gelap hover:bg-white/50'"
                            class="inline-flex items-center gap-2 border-e border-brand/30 px-5 py-3 transition">
                            <i class="fa-solid fa-list" aria-hidden="true"></i> Daftar
                        </button>
                    </li>
                    <li role="presentation">
                        <button id="map-tab" @click="selectTab('map')" type="button" role="tab"
                            aria-controls="map-panel" aria-selected="{{ $tab === 'map' ? 'true' : 'false' }}"
                            :aria-selected="tab === 'map'"
                            :class="tab === 'map' ? 'bg-brand text-white' : 'bg-transparent text-hijau-gelap hover:bg-white/50'"
                            class="inline-flex items-center gap-2 px-5 py-3 transition">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Peta
                        </button>
                    </li>
                </ul>
            </div>

            <div id="worker-tabs-content">
                <section id="list-panel" role="tabpanel" aria-labelledby="list-tab"
                    x-show="tab === 'list'" @if ($tab !== 'list') x-cloak @endif>
                    @if ($workers->isEmpty())
                        <div class="border border-brand/20 bg-white/50 py-12">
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
                                        class="relative block aspect-[1.6/1] overflow-hidden bg-brand/10 focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
                                        <img src="{{ $workerPhoto }}"
                                            alt="{{ $latestPortfolio?->title ?? 'Foto ' . $worker->user->name }}"
                                            class="size-full object-cover transition duration-500 group-hover:scale-105">

                                        @if ($worker->verified_at)
                                            <span
                                                class="absolute bottom-3 left-3 inline-flex items-center gap-2 border border-brand/20 bg-krem px-3 py-2 text-sm font-semibold text-hijau-gelap">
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
                                                class="focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/40">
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
                                            class="mt-5 flex items-center justify-between gap-4 border-t border-brand/20 pt-4 text-sm font-medium text-neutral-700 transition hover:text-brand">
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
                    x-show="tab === 'map'" @if ($tab !== 'map') x-cloak @endif>
                    @if ($workers->isEmpty())
                        <div class="border border-brand/20 bg-white/50 py-12">
                            <x-empty-state icon="fa-solid fa-map-location-dot" title="Belum ada tukang di peta"
                                message="Ubah filter untuk melihat lokasi tukang." />
                        </div>
                    @elseif ($mapWorkers === [])
                        <div class="border border-brand/20 bg-white/50 py-12">
                            <x-empty-state icon="fa-solid fa-map-location-dot" title="Belum ada tukang di peta"
                                message="Tukang yang cocok belum memiliki titik lokasi maupun kecamatan layanan." />
                        </div>
                    @else
                        <p class="mb-4 text-sm text-neutral-600">
                            Peta menampilkan semua <span class="font-semibold text-hijau-gelap">{{ count($mapWorkers) }}</span>
                            tukang hasil filter. Klik penanda untuk melihat profil.
                        </p>
                        <div class="overflow-hidden border border-brand/20 bg-white/50">
                            <div x-ref="workersMap" class="h-128 w-full" aria-label="Peta lokasi tukang hasil filter"></div>
                            <p class="border-t border-brand/20 px-4 py-3 text-xs text-neutral-600">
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
