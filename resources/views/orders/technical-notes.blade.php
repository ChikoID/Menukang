{{--
    Daftar saran teknis survei. Variabel: $notes (Collection<TechnicalNote>), $interactive (bool):
    true = checkbox "acknowledged[]" untuk saran yang belum dicentang (form persetujuan penawaran).
--}}
@php
    $riskClasses = [
        'info' => 'bg-brand-softer text-fg-brand-strong',
        'warning' => 'bg-warning-soft text-fg-warning',
        'danger' => 'bg-danger-soft text-fg-danger-strong',
    ];
@endphp

<ul role="list" class="flex flex-col gap-3">
    @foreach ($notes as $note)
        <li class="rounded-base border border-default bg-neutral-primary p-4">
            <label class="flex items-start gap-3 {{ $interactive && ! $note->isAcknowledged() ? 'cursor-pointer' : '' }}">
                @if ($interactive && ! $note->isAcknowledged())
                    <input type="checkbox" name="acknowledged[]" value="{{ $note->id }}" data-offer-note
                        @checked(in_array((string) $note->id, (array) old('acknowledged', []), true))
                        class="mt-1 size-4 shrink-0 rounded border-default-medium text-brand focus:ring-brand">
                @else
                    <i class="fa-solid {{ $note->isAcknowledged() ? 'fa-square-check text-fg-success' : 'fa-square text-fg-disabled' }} mt-1 shrink-0" aria-hidden="true"></i>
                @endif
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <span class="font-medium text-heading">{{ $note->title }}</span>
                        <span class="rounded-sm px-2 py-0.5 text-xs font-medium {{ $riskClasses[$note->risk_level] ?? 'bg-neutral-tertiary text-heading' }}">{{ $note->riskLabel() }}</span>
                    </span>
                    <span class="mt-1 block whitespace-pre-line text-sm text-body">{{ $note->body }}</span>
                    @if ($note->isAcknowledged())
                        <span class="mt-2 block text-xs text-fg-success-strong">Dicentang pelanggan pada {{ $note->acknowledged_at->format('d M Y, H:i') }}</span>
                    @elseif ($interactive)
                        <span class="mt-2 block text-xs font-medium text-heading">Saya sudah membaca dan memahami saran ini.</span>
                    @else
                        <span class="mt-2 block text-xs text-body">Belum dicentang pelanggan.</span>
                    @endif
                </span>
            </label>
        </li>
    @endforeach
</ul>
