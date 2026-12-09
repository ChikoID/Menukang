{{--
    Notifikasi flash (session 'success' / 'error') berupa toast melayang di pojok kanan atas.
    Posisinya fixed sehingga tidak menggeser konten halaman. Toast tertutup otomatis
    (timer berhenti saat kursor di atasnya) dan bisa ditutup manual.
--}}
@php
    /** @var array<string, array{class: string, icon: string, timeout: int}> $flashStyles */
    $flashStyles = [
        'success' => [
            'class' => 'border-emerald-700/30 text-emerald-900',
            'icon' => 'fa-solid fa-circle-check text-emerald-700',
            'timeout' => 5000,
        ],
        'error' => [
            'class' => 'border-red-700/30 text-red-800',
            'icon' => 'fa-solid fa-circle-exclamation text-red-700',
            'timeout' => 8000,
        ],
    ];
    $activeFlashes = array_filter(
        $flashStyles,
        fn(string $flashKey): bool => session()->has($flashKey),
        ARRAY_FILTER_USE_KEY,
    );
@endphp

@if ($activeFlashes !== [])
    <div aria-live="polite"
        class="pointer-events-none fixed inset-x-4 top-20 z-60 flex flex-col items-end gap-3 sm:inset-x-auto sm:right-6">
        @foreach ($activeFlashes as $flashKey => $flashStyle)
            <div id="flash-{{ $flashKey }}" role="{{ $flashKey === 'error' ? 'alert' : 'status' }}"
                x-data="{
                    show: false,
                    timer: null,
                    start() { this.timer = setTimeout(() => this.show = false, {{ $flashStyle['timeout'] }}) },
                    pause() { clearTimeout(this.timer) },
                }" x-init="$nextTick(() => show = true);
                start()" x-show="show" x-cloak
                x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-2 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @mouseenter="pause()"
                @mouseleave="start()"
                class="pointer-events-auto flex w-full items-start gap-3 border border-l-4 bg-krem p-4 text-sm shadow-lg sm:w-96 {{ $flashStyle['class'] }}">
                <i class="{{ $flashStyle['icon'] }} mt-0.5 shrink-0" aria-hidden="true"></i>
                <p class="flex-1 font-semibold leading-relaxed">{{ session($flashKey) }}</p>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                    class="-m-1.5 inline-flex size-8 shrink-0 items-center justify-center transition hover:bg-brand/5 focus:outline-none focus:ring-2 focus:ring-current">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
        @endforeach
    </div>
@endif
