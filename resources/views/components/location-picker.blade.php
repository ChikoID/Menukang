{{--
    Pemilih titik lokasi dengan peta Leaflet (diinisialisasi di resources/js/app.js).
    Klik peta atau geser marker untuk memilih; tombol "Lokasi perangkat" memakai GPS browser.

    Contoh: <x-location-picker :latitude="$user->latitude" :longitude="$user->longitude" />

    Prop `bounds` (opsional, ['south','west','north','east']) mengunci peta ke wilayah itu:
    peta tidak bisa digeser keluar dan titik di luar wilayah ditolak.
    Setiap titik baru memicu event `location-picker:change` dengan detail { latitude, longitude, source }
    (source = 'map' atau 'device').
--}}
@props([
    'latitude' => null,
    'longitude' => null,
    'latitudeName' => 'latitude',
    'longitudeName' => 'longitude',
    'label' => 'Titik Lokasi',
    'help' => 'Klik peta atau geser penanda ke lokasi rumah Anda. Dipakai untuk menghitung jarak ke tukang.',
    'bounds' => null,
    'optional' => true,
])

@php
    $latitudeValue = old($latitudeName, $latitude);
    $longitudeValue = old($longitudeName, $longitude);
    $hasError = $errors->has($latitudeName) || $errors->has($longitudeName);
@endphp

<div data-location-picker @if ($bounds) data-location-bounds='@json($bounds)' @endif
    {{ $attributes->merge(['class' => 'flex flex-col gap-3']) }}>
    <div class="flex flex-wrap items-end justify-between gap-2">
        <div>
            <p class="text-base font-semibold text-heading">{{ $label }} @if ($optional)<span class="font-normal text-body">(opsional)</span>@endif</p>
            <p class="mt-1 text-sm leading-relaxed text-body">{{ $help }}</p>
        </div>

        <div class="flex gap-2">
            <button type="button" data-location-device
                class="inline-flex min-h-12 items-center justify-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-3 text-base font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Lokasi perangkat
            </button>
            <button type="button" data-location-clear
                class="hidden min-h-12 items-center justify-center gap-2 rounded-base border border-default-medium px-4 py-3 text-base font-medium text-body hover:bg-danger-soft hover:text-fg-danger focus:outline-none focus:ring-4 focus:ring-neutral-tertiary [&:not(.hidden)]:inline-flex">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i> Hapus titik
            </button>
        </div>
    </div>

    <div data-location-map aria-label="Peta pemilih lokasi"
        class="z-0 h-72 w-full overflow-hidden rounded-base border {{ $hasError ? 'border-danger-subtle' : 'border-default' }}"></div>

    <input type="hidden" name="{{ $latitudeName }}" value="{{ $latitudeValue }}" data-location-latitude>
    <input type="hidden" name="{{ $longitudeName }}" value="{{ $longitudeValue }}" data-location-longitude>

    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-base">
        <span class="text-body">
            <i class="fa-solid fa-location-dot me-1 text-fg-brand" aria-hidden="true"></i>
            Koordinat: <span data-location-text class="font-medium text-heading">{{ $latitudeValue !== null && $latitudeValue !== '' ? $latitudeValue.', '.$longitudeValue : 'Belum dipilih' }}</span>
        </span>
        <span data-location-status class="text-sm text-body" aria-live="polite"></span>
    </div>

    @if ($hasError)
        <p class="text-sm text-fg-danger-strong">{{ $errors->first($latitudeName) ?: $errors->first($longitudeName) }}</p>
    @endif
</div>
