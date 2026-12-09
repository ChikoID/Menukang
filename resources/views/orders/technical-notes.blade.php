{{--
    Daftar saran teknis survei. Variabel: $notes (Collection<TechnicalNote>), $interactive (bool):
    true = checkbox "acknowledged[]" untuk saran yang belum dicentang (form persetujuan penawaran).
--}}
@php
    $riskClasses = [
        'info' => 'bg-brand/10 text-hijau-gelap',
        'warning' => 'bg-amber-100/70 text-amber-900',
        'danger' => 'bg-red-500/5 text-red-800',
    ];
@endphp

<ul role="list" class="flex flex-col gap-3">
    @foreach ($notes as $note)
        <li class="border border-brand/20 bg-white/50 p-4">
            <label class="flex items-start gap-3 {{ $interactive && ! $note->isAcknowledged() ? 'cursor-pointer' : '' }}">
                @if ($interactive && ! $note->isAcknowledged())
                    <input type="checkbox" name="acknowledged[]" value="{{ $note->id }}" data-offer-note
                        @checked(in_array((string) $note->id, (array) old('acknowledged', []), true))
                        class="mt-1 size-4 shrink-0 border-brand/25 text-brand focus:ring-brand">
                @else
                    <i class="fa-solid {{ $note->isAcknowledged() ? 'fa-square-check text-emerald-800' : 'fa-square text-neutral-400' }} mt-1 shrink-0" aria-hidden="true"></i>
                @endif
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <span class="font-medium text-hijau-gelap">{{ $note->title }}</span>
                        <span class="px-2 py-0.5 text-xs font-medium {{ $riskClasses[$note->risk_level] ?? 'bg-brand/10 text-hijau-gelap' }}">{{ $note->riskLabel() }}</span>
                    </span>
                    <span class="mt-1 block whitespace-pre-line text-sm text-neutral-600">{{ $note->body }}</span>
                    @if ($note->isAcknowledged())
                        <span class="mt-2 block text-xs text-emerald-900">Dicentang pelanggan pada {{ $note->acknowledged_at->format('d M Y, H:i') }}</span>
                    @elseif ($interactive)
                        <span class="mt-2 block text-xs font-medium text-hijau-gelap">Saya sudah membaca dan memahami saran ini.</span>
                    @else
                        <span class="mt-2 block text-xs text-neutral-600">Belum dicentang pelanggan.</span>
                    @endif
                </span>
            </label>
        </li>
    @endforeach
</ul>
