@props([
    'icon' => 'fa-solid fa-folder-open',
    'title' => 'Belum ada data',
    'message' => 'Data yang kamu cari belum tersedia.',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-6 text-center']) }}>
    <div class="mb-5 flex size-14 items-center justify-center border border-brand/20 bg-brand/5 text-brand">
        <i class="{{ $icon }} text-2xl" aria-hidden="true"></i>
    </div>

    <h3 class="mb-2 font-raleway text-lg font-bold text-hijau-gelap">
        {{ $title }}
    </h3>

    <p class="max-w-md text-sm leading-relaxed text-neutral-600">
        {{ $message }}
    </p>

    @if ($slot->isNotEmpty())
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            {{ $slot }}
        </div>
    @endif
</div>
