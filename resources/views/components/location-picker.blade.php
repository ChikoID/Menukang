{{--
    Pemilih titik lokasi dengan peta Leaflet (komponen Alpine `locationPicker` di resources/js/components/location-picker.js).
    Klik peta atau geser marker untuk memilih; tombol "Lokasi perangkat" memakai GPS browser.

    Contoh: <x-location-picker :latitude="$user->latitude" :longitude="$user->longitude" />

    Prop `bounds` (opsional, ['south','west','north','east']) mengunci peta ke wilayah itu:
    peta tidak bisa digeser keluar dan titik di luar wilayah ditolak.
    Setiap titik baru memicu event Alpine `location-change` dengan detail { latitude, longitude, source }
    (source = 'map' atau 'device'), misalnya: <div @location-change="...">.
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
    $hasPoint = $latitudeValue !== null && $latitudeValue !== '' && $longitudeValue !== null && $longitudeValue !== '';
    $hasError = $errors->has($latitudeName) || $errors->has($longitudeName);
@endphp

<div x-data="locationPicker(@js([
        'latitude' => $hasPoint ? (string) $latitudeValue : null,
        'longitude' => $hasPoint ? (string) $longitudeValue : null,
        'bounds' => $bounds,
    ]))"
    {{ $attributes->merge(['class' => 'flex flex-col gap-3']) }}>
    <div class="flex flex-wrap items-end justify-between gap-2">
        <div>
            <p class="text-sm font-semibold text-hijau-gelap">{{ $label }} @if ($optional)<span class="font-normal text-neutral-500">(opsional)</span>@endif</p>
            <p class="mt-1 text-sm leading-relaxed text-neutral-600">{{ $help }}</p>
        </div>

        <div class="flex gap-2">
            <button type="button" @click="useDeviceLocation()"
                class="ui-btn ui-btn-outline">
                <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Lokasi perangkat
            </button>
            <button type="button" @click="clear()" x-show="hasPoint" @unless ($hasPoint) x-cloak @endunless
                class="ui-btn ui-btn-danger">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i> Hapus titik
            </button>
        </div>
    </div>

    <div x-ref="map" aria-label="Peta pemilih lokasi"
        class="z-0 h-72 w-full overflow-hidden border {{ $hasError ? 'border-red-700/60' : 'border-brand/25' }}"></div>

    <input type="hidden" name="{{ $latitudeName }}" value="{{ $latitudeValue }}" :value="latitude">
    <input type="hidden" name="{{ $longitudeName }}" value="{{ $longitudeValue }}" :value="longitude">

    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
        <span class="text-neutral-600">
            <i class="fa-solid fa-location-dot me-1 text-brand" aria-hidden="true"></i>
            Koordinat: <span x-text="coordinatesText" class="font-semibold text-hijau-gelap">{{ $hasPoint ? $latitudeValue.', '.$longitudeValue : 'Belum dipilih' }}</span>
        </span>
        <span x-text="status" class="text-xs text-neutral-500" aria-live="polite"></span>
    </div>

    @if ($hasError)
        <p class="text-sm text-red-800">{{ $errors->first($latitudeName) ?: $errors->first($longitudeName) }}</p>
    @endif
</div>
