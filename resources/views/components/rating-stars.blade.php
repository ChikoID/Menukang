@props([
    'rating' => 0,
    'max' => 5,
])

@php
    $rating = max(0, min((float) $rating, $max));
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-1']) }}>
    @for ($i = 1; $i <= $max; $i++)
        @if ($rating >= $i)
            <i class="fa-solid fa-star text-amber-500" aria-hidden="true"></i>
        @elseif ($rating >= $i - 0.5)
            <i class="fa-solid fa-star-half-stroke text-amber-500" aria-hidden="true"></i>
        @else
            <i class="fa-regular fa-star text-neutral-300" aria-hidden="true"></i>
        @endif
    @endfor

    <span class="ml-1 text-sm font-semibold text-neutral-600">
        {{ number_format($rating, 1) }}
    </span>
</div>
