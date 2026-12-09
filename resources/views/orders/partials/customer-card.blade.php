@php
    $orderCode = 'MNK-'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
    $status = match ($order->status) {
        \App\Enums\OrderStatus::Pending => ['Menunggu respons', 'bg-amber-100/70 text-amber-900'],
        \App\Enums\OrderStatus::Approved => ['Menunggu kesepakatan', 'bg-brand/10 text-hijau-gelap'],
        \App\Enums\OrderStatus::Agreed => ['Siap dikerjakan', 'bg-brand/10 text-hijau-gelap'],
        \App\Enums\OrderStatus::Processing => ['Sedang dikerjakan', 'bg-brand/10 text-hijau-gelap'],
        \App\Enums\OrderStatus::Completed => ['Selesai', 'bg-emerald-100/70 text-emerald-900'],
        \App\Enums\OrderStatus::Rejected => ['Tidak dapat diproses', 'bg-red-100/70 text-red-900'],
        \App\Enums\OrderStatus::Cancelled => ['Dibatalkan', 'bg-neutral-200 text-neutral-700'],
        \App\Enums\OrderStatus::Draft => ['Draft', 'bg-neutral-200 text-neutral-700'],
    };
    $workValue = $order->agreed_price ?? $order->offer?->total();
@endphp

<li class="border border-brand/20 bg-white/50 p-5 sm:p-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">
                {{ str_pad((string) $position, 2, '0', STR_PAD_LEFT) }} / {{ $orderCode }}
                @if ($order->worker?->workerType)
                    <span class="px-1 text-brand/50">&middot;</span>{{ $order->worker->workerType->name }}
                @endif
            </p>
            <h3 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap sm:text-2xl">{{ $order->title }}</h3>
        </div>
        <span class="inline-flex shrink-0 self-start px-3 py-2 text-xs font-semibold {{ $status[1] }}">
            {{ $status[0] }}
        </span>
    </div>

    <dl class="mt-5 grid gap-4 border-y border-brand/15 py-4 text-sm sm:grid-cols-2">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-location-dot text-brand/70" aria-hidden="true"></i>
            <div class="min-w-0">
                <dt class="text-xs text-neutral-500">Lokasi</dt>
                <dd class="mt-0.5 truncate font-medium text-hijau-gelap">{{ $order->district?->name ?? $order->address }}</dd>
            </div>
        </div>
        <div class="sm:ps-2">
            <dt class="text-xs text-neutral-500">Nilai pekerjaan</dt>
            <dd class="mt-0.5 font-bold text-hijau-gelap">
                {{ $workValue !== null ? rupiah($workValue) : 'Menunggu penawaran' }}
            </dd>
        </div>
    </dl>

    <a href="{{ route('orders.show', $order) }}"
        class="mt-4 flex min-h-10 items-center justify-between gap-4 border-t border-brand/15 pt-4 font-semibold text-hijau-gelap transition hover:text-brand">
        <span class="text-sm">Lihat rincian pekerjaan</span>
        <i class="fa-solid fa-arrow-right shrink-0" aria-hidden="true"></i>
    </a>
</li>
