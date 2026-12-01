@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@php
    /** @var list<array{label: string, value: string, hint: string, icon: string, iconClass: string}> $statCards */
    $statCards = [
        ['label' => 'Pesanan Aktif', 'value' => number_format($activeOrders), 'hint' => 'Menunggu s.d. diproses', 'icon' => 'fa-solid fa-person-digging', 'iconClass' => 'bg-brand-softer text-fg-brand'],
        ['label' => 'Pesanan Selesai', 'value' => number_format($completedOrders), 'hint' => 'Sepanjang waktu', 'icon' => 'fa-solid fa-flag-checkered', 'iconClass' => 'bg-success-soft text-fg-success'],
        ['label' => 'Total Dibayar', 'value' => rupiah($totalPaid), 'hint' => 'Sudah dikonfirmasi tukang', 'icon' => 'fa-solid fa-wallet', 'iconClass' => 'bg-neutral-tertiary text-heading'],
        ['label' => 'Tukang Aktif', 'value' => number_format($totalWorkers), 'hint' => 'Siap menerima pesanan', 'icon' => 'fa-solid fa-helmet-safety', 'iconClass' => 'bg-warning-soft text-fg-warning'],
    ];

    /** @var list<array{show: bool, text: string, icon: string}> $actions */
    $actions = [
        ['show' => $offersToApproveCount > 0, 'text' => number_format($offersToApproveCount).' penawaran menunggu persetujuan Anda', 'icon' => 'fa-solid fa-file-invoice-dollar'],
        ['show' => $changesToAnswerCount > 0, 'text' => number_format($changesToAnswerCount).' permintaan perubahan biaya menunggu tanggapan Anda', 'icon' => 'fa-solid fa-code-compare'],
        ['show' => $reviewsToGiveCount > 0, 'text' => number_format($reviewsToGiveCount).' pesanan selesai belum Anda ulas', 'icon' => 'fa-solid fa-star'],
    ];
    $visibleActions = array_values(array_filter($actions, fn (array $action): bool => $action['show']));
@endphp

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-heading">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-body">Ringkasan pesanan dan pembayaran Anda.</p>
        </div>
        <a href="{{ route('workers.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari Tukang
        </a>
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($statCards as $card)
            <div class="flex items-center justify-between gap-3 rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-body">{{ $card['label'] }}</p>
                    <p class="truncate text-2xl font-bold text-heading sm:text-3xl">{{ $card['value'] }}</p>
                    <p class="text-xs text-body">{{ $card['hint'] }}</p>
                </div>
                <span class="flex size-12 shrink-0 items-center justify-center rounded-base {{ $card['iconClass'] }}">
                    <i class="{{ $card['icon'] }} text-xl" aria-hidden="true"></i>
                </span>
            </div>
        @endforeach
    </div>

    <div class="mb-6 grid gap-4 xl:grid-cols-3">
        {{-- Pesanan saya --}}
        <section id="pesanan" class="scroll-mt-20 overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs xl:col-span-2">
            <div class="flex items-center justify-between gap-3 p-4 sm:px-6">
                <h2 class="text-lg font-semibold text-heading">Pesanan Saya</h2>
                <span class="text-sm text-body">{{ number_format($myOrders->total()) }} pesanan</span>
            </div>

            @if ($myOrders->isEmpty())
                <div class="border-t border-default p-6">
                    <x-empty-state icon="fa-solid fa-clipboard-list" title="Belum ada pesanan"
                        message="Cari tukang sesuai kebutuhan Anda, lalu ajukan pekerjaan dari profil tukang.">
                        <a href="{{ route('workers.index') }}" class="text-sm font-medium text-fg-brand hover:underline">Cari Tukang</a>
                    </x-empty-state>
                </div>
            @else
                <ul role="list" class="divide-y divide-default border-t border-default">
                    @foreach ($myOrders as $order)
                        <li>
                            <a href="{{ route('orders.show', $order) }}" class="flex items-start justify-between gap-4 px-4 py-3 hover:bg-neutral-secondary-soft sm:px-6">
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-heading">{{ $order->title }}</p>
                                    <p class="truncate text-sm text-body">
                                        {{ $order->worker?->user?->name }}
                                        @if ($order->worker?->workerType)
                                            &middot; {{ $order->worker->workerType->name }}
                                        @endif
                                        &middot; {{ $order->created_at?->format('d M Y') }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    <x-status-badge :status="$order->status" class="text-xs" />
                                    @if ($order->agreed_price !== null)
                                        <span class="text-xs font-medium text-heading">{{ rupiah($order->agreed_price) }}</span>
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($myOrders->hasPages())
                    <div class="border-t border-default p-4">
                        {{ $myOrders->fragment('pesanan')->onEachSide(1)->links() }}
                    </div>
                @endif
            @endif
        </section>

        {{-- Perlu tindakan --}}
        <section class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
            <h2 class="mb-3 text-lg font-semibold text-heading">Perlu Tindakan</h2>
            @if ($visibleActions === [])
                <p class="flex items-center gap-2 text-sm text-body">
                    <i class="fa-solid fa-circle-check text-fg-success" aria-hidden="true"></i> Tidak ada yang menunggu Anda saat ini.
                </p>
            @else
                <ul class="flex flex-col gap-3">
                    @foreach ($visibleActions as $action)
                        <li>
                            <a href="#pesanan" class="flex items-start gap-3 rounded-base bg-warning-soft p-3 text-sm text-fg-warning hover:opacity-90">
                                <i class="{{ $action['icon'] }} mt-0.5 shrink-0" aria-hidden="true"></i>
                                <span>{{ $action['text'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    {{-- Jenis layanan --}}
    <section class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
        <h2 class="mb-4 text-lg font-semibold text-heading">Jenis Layanan</h2>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($workerTypes as $workerType)
                <a href="{{ route('workers.index', ['type' => $workerType->id]) }}" class="rounded-base border border-default bg-neutral-primary p-4 hover:border-brand">
                    <h3 class="font-semibold text-heading">{{ $workerType->name }}</h3>
                    <p class="mt-1 line-clamp-3 text-sm text-body">{{ $workerType->description ?? 'Belum ada deskripsi.' }}</p>
                </a>
            @empty
                <p class="text-sm text-body">Belum ada jenis layanan.</p>
            @endforelse
        </div>

        @if ($workerTypes->hasPages())
            <div class="mt-6 border-t border-default pt-4">
                {{ $workerTypes->links() }}
            </div>
        @endif
    </section>
@endsection
