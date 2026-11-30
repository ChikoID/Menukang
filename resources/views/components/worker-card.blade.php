@props([
    'photo' => null,
    'name' => 'Nama Pekerja',
    'type' => 'Jenis Pekerjaan',
    'experience' => 0,
    'district' => '-',
    'badge' => null,
    'rating' => 0,
])

<div
    {{ $attributes->merge(['class' => 'w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs overflow-hidden']) }}>
    <div class="relative">
        <img src="{{ $photo ? asset('storage/' . $photo) : asset('images/demo/profiles/worker-01.jpg') }}"
            alt="Foto {{ $name }}" class="w-full h-48 object-cover">

        @if ($badge)
            <div class="absolute top-3 right-3">
                <span class="bg-success-soft text-fg-success-strong text-xs font-medium px-2.5 py-1 rounded">
                    {{ $badge }}
                </span>
            </div>
        @endif
    </div>

    <div class="p-5">
        <h5 class="mb-1 text-lg font-bold tracking-tight text-heading">
            {{ $name }}
        </h5>

        <p class="mb-4 text-sm text-fg-brand font-medium">
            {{ $type }}
        </p>

        <div class="mb-4">
            <x-rating-stars :rating="$rating" />
        </div>

        <div class="space-y-3 text-sm text-body">

            <div class="flex items-center gap-2">
                <i class="fa-solid fa-briefcase w-4 text-gray-400"></i>
                <span>{{ $experience }} Tahun Pengalaman</span>
            </div>

            <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot w-4 text-gray-400"></i>
                <span>{{ $district }}</span>
            </div>

            @if ($distance = trim($slot->toHtml()))
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-route w-4 text-gray-400"></i>
                    <span>{{ $distance }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
