@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@php
    /** @var list<array{label: string, value: string, hint: string, icon: string, iconClass: string}> $statCards */
    $statCards = [
        ['label' => 'Total Pesanan', 'value' => number_format($totalOrders), 'hint' => 'Semua status', 'icon' => 'fa-solid fa-clipboard-list', 'iconClass' => 'bg-brand-softer text-fg-brand'],
        ['label' => 'Pesanan Berjalan', 'value' => number_format($activeOrders), 'hint' => 'Menunggu s.d. diproses', 'icon' => 'fa-solid fa-person-digging', 'iconClass' => 'bg-warning-soft text-fg-warning'],
        ['label' => 'Pesanan Selesai', 'value' => number_format($completedOrders), 'hint' => $totalOrders > 0 ? round($completedOrders / $totalOrders * 100).'% dari semua pesanan' : 'Belum ada pesanan', 'icon' => 'fa-solid fa-flag-checkered', 'iconClass' => 'bg-success-soft text-fg-success'],
        ['label' => 'Transaksi Masuk', 'value' => rupiah($confirmedRevenue), 'hint' => 'Pembayaran terkonfirmasi tukang', 'icon' => 'fa-solid fa-money-bill-wave', 'iconClass' => 'bg-neutral-tertiary text-heading'],
    ];

    /** Warna batang per status pesanan. @var array<string, string> $statusBarClasses */
    $statusBarClasses = [
        'draft' => 'bg-neutral-quaternary',
        'pending' => 'bg-warning',
        'approved' => 'bg-sky',
        'agreed' => 'bg-indigo',
        'processing' => 'bg-teal',
        'completed' => 'bg-success',
        'rejected' => 'bg-danger',
        'cancelled' => 'bg-gray',
    ];

    $totalLainnya = max($totalUsers - $totalTukang - $totalPelanggan, 0);

    /** @var array<string, string> $roleBadgeClasses */
    $roleBadgeClasses = [
        'admin' => 'bg-brand-softer text-fg-brand-strong',
        'tukang' => 'bg-success-soft text-fg-success-strong',
        'pelanggan' => 'bg-warning-soft text-fg-warning',
    ];
@endphp

@section('content')
    {{-- Header --}}
    <div class="mb-4">
        <nav class="mb-2 flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1 text-sm font-medium text-body">
                <li class="inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-house text-xs" aria-hidden="true"></i>
                    {{ config('app.name', 'Menukang') }}
                </li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li class="text-heading" aria-current="page">Dashboard</li>
            </ol>
        </nav>
        <h1 class="text-xl font-semibold text-heading sm:text-2xl">Dashboard Admin</h1>
    </div>

    {{-- Kartu angka utama --}}
    <div class="mb-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($statCards as $card)
            <div class="flex items-center justify-between gap-3 rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
                <div class="min-w-0">
                    <h3 class="text-base font-normal text-body">{{ $card['label'] }}</h3>
                    <span class="block truncate text-2xl font-bold leading-tight text-heading sm:text-3xl">{{ $card['value'] }}</span>
                    <span class="text-xs text-body">{{ $card['hint'] }}</span>
                </div>
                <span class="flex size-12 shrink-0 items-center justify-center rounded-base {{ $card['iconClass'] }}">
                    <i class="{{ $card['icon'] }} text-xl" aria-hidden="true"></i>
                </span>
            </div>
        @endforeach
    </div>

    {{-- Perlu perhatian --}}
    @if ($unconfirmedPaymentCount > 0 || $pendingChangeCount > 0)
        <div role="status" class="mb-4 flex flex-col gap-2 rounded-base border border-warning-subtle bg-warning-soft p-4 text-sm text-fg-warning sm:flex-row sm:items-center sm:gap-6">
            <span class="inline-flex items-center gap-2 font-semibold"><i class="fa-solid fa-bell" aria-hidden="true"></i> Perlu perhatian</span>
            @if ($unconfirmedPaymentCount > 0)
                <span>{{ number_format($unconfirmedPaymentCount) }} pembayaran ({{ rupiah($unconfirmedPaymentAmount) }}) belum dikonfirmasi tukang</span>
            @endif
            @if ($pendingChangeCount > 0)
                <span>{{ number_format($pendingChangeCount) }} permintaan perubahan menunggu tanggapan pelanggan</span>
            @endif
        </div>
    @endif

    <div class="mb-4 grid gap-4 xl:grid-cols-3">
        {{-- Sebaran status pesanan --}}
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6 xl:col-span-2">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="text-2xl font-bold leading-none text-heading sm:text-3xl">{{ number_format($totalOrders) }}</span>
                    <h3 class="text-base font-light text-body">Pesanan berdasarkan status</h3>
                </div>
                <div class="text-right">
                    <span class="block text-lg font-semibold text-heading">{{ rupiah($agreedValue) }}</span>
                    <span class="text-xs text-body">Nilai kesepakatan (disepakati s.d. selesai)</span>
                </div>
            </div>

            @if ($totalOrders === 0)
                <x-empty-state icon="fa-solid fa-clipboard-list" title="Belum ada pesanan" message="Sebaran status akan tampil setelah pelanggan mengajukan pesanan." />
            @else
                <div class="mb-6 flex h-4 w-full overflow-hidden rounded-full bg-neutral-tertiary">
                    @foreach (\App\Enums\OrderStatus::cases() as $orderStatus)
                        @if ($statusCounts->get($orderStatus->value, 0) > 0)
                            <div class="{{ $statusBarClasses[$orderStatus->value] }} h-4"
                                style="width: {{ $statusCounts->get($orderStatus->value) / $totalOrders * 100 }}%"
                                title="{{ $orderStatus->label() }}: {{ $statusCounts->get($orderStatus->value) }}"></div>
                        @endif
                    @endforeach
                </div>

                <ul class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
                    @foreach (\App\Enums\OrderStatus::cases() as $orderStatus)
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <a href="{{ route('admin.orders.index', ['status' => $orderStatus->value]) }}" class="flex items-center gap-2 hover:underline">
                                <span class="size-2.5 shrink-0 rounded-full {{ $statusBarClasses[$orderStatus->value] }}"></span>
                                <x-status-badge :status="$orderStatus" class="text-xs" />
                            </a>
                            <span class="text-body">
                                <span class="font-semibold text-heading">{{ number_format($statusCounts->get($orderStatus->value, 0)) }}</span>
                                &middot; {{ round($statusCounts->get($orderStatus->value, 0) / $totalOrders * 100) }}%
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-6 flex items-center justify-end border-t border-default pt-4">
                <a href="{{ route('admin.orders.index') }}"
                    class="inline-flex items-center gap-1 rounded-base px-3 py-2 text-sm font-medium uppercase text-fg-brand hover:bg-neutral-tertiary">
                    Kelola Pesanan <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Pesanan terbaru --}}
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-xl font-bold leading-none text-heading">Pesanan Terbaru</h3>
                <a href="{{ route('admin.orders.index') }}" class="rounded-base p-2 text-sm font-medium text-fg-brand hover:bg-neutral-tertiary">Lihat semua</a>
            </div>

            <ul role="list" class="divide-y divide-default">
                @forelse ($latestOrders as $order)
                    <li class="py-3">
                        <a href="{{ route('orders.show', $order) }}" class="flex items-start justify-between gap-3 hover:opacity-80">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-heading">{{ $order->title }}</p>
                                <p class="truncate text-xs text-body">{{ $order->customer?->name }} → {{ $order->worker?->user?->name }}</p>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <x-status-badge :status="$order->status" class="text-xs" />
                                <span class="text-xs text-body">{{ $order->created_at?->format('d M') }}</span>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="py-3 text-sm text-body">Belum ada pesanan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-3">
        {{-- Ringkasan pengguna & tukang --}}
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6 xl:col-span-2">
            <h3 class="mb-4 text-xl font-bold leading-none text-heading">Pengguna &amp; Tukang</h3>

            <dl class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-base bg-neutral-secondary-soft p-4">
                    <dt class="text-sm text-body">Pengguna terdaftar</dt>
                    <dd class="text-2xl font-bold text-heading">{{ number_format($totalUsers) }}</dd>
                    <dd class="text-xs text-body">{{ number_format($totalPelanggan) }} pelanggan &middot; {{ number_format($totalTukang) }} tukang &middot; {{ number_format($totalLainnya) }} lainnya</dd>
                </div>
                <div class="rounded-base bg-neutral-secondary-soft p-4">
                    <dt class="text-sm text-body">Tukang aktif</dt>
                    <dd class="text-2xl font-bold text-heading">{{ number_format($activeWorkers) }}</dd>
                    <dd class="text-xs text-body">{{ number_format($verifiedWorkers) }} terverifikasi &middot; {{ number_format($totalWorkerTypes) }} jenis tukang</dd>
                </div>
                <div class="rounded-base bg-neutral-secondary-soft p-4">
                    <dt class="text-sm text-body">Rating rata-rata</dt>
                    <dd>
                        @if ($reviewCount > 0)
                            <x-rating-stars :rating="$averageRating" class="mt-1" />
                        @else
                            <span class="text-2xl font-bold text-heading">-</span>
                        @endif
                    </dd>
                    <dd class="text-xs text-body">dari {{ number_format($reviewCount) }} ulasan</dd>
                </div>
            </dl>

            <div class="mt-6 flex items-center justify-end border-t border-default pt-4">
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-1 rounded-base px-3 py-2 text-sm font-medium uppercase text-fg-brand hover:bg-neutral-tertiary">
                    Kelola Pengguna <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Pengguna terbaru --}}
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-xl font-bold leading-none text-heading">Pengguna Terbaru</h3>
                <a href="{{ route('admin.users.index') }}" class="rounded-base p-2 text-sm font-medium text-fg-brand hover:bg-neutral-tertiary">Lihat semua</a>
            </div>

            <ul role="list" class="divide-y divide-default">
                @forelse ($latestUsers as $user)
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center gap-4">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-neutral-tertiary text-sm font-semibold text-heading">
                                {{ str($user->name)->substr(0, 1)->upper() }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium text-heading">{{ $user->name }}</p>
                                <p class="truncate text-sm text-body">{{ $user->email }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <span class="rounded-sm px-2 py-0.5 text-xs font-medium {{ $roleBadgeClasses[$user->role] ?? 'bg-neutral-tertiary text-heading' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                                <span class="text-xs text-body">{{ $user->created_at?->format('d M Y') }}</span>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-3 text-sm text-body">Belum ada pengguna.</li>
                @endforelse
            </ul>

            @if ($latestUsers->hasPages())
                <div class="mt-4 border-t border-default pt-4">
                    {{ $latestUsers->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
