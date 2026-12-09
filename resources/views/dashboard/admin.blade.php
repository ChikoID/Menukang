@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@php
    /** @var list<array{label: string, value: string, hint: string}> $statCards */
    $statCards = [
        ['label' => 'Total pesanan', 'value' => number_format($totalOrders), 'hint' => 'Semua status'],
        ['label' => 'Pesanan berjalan', 'value' => number_format($activeOrders), 'hint' => 'Menunggu hingga diproses'],
        ['label' => 'Pesanan selesai', 'value' => number_format($completedOrders), 'hint' => $totalOrders > 0 ? round($completedOrders / $totalOrders * 100).'% dari seluruh pesanan' : 'Belum ada pesanan'],
        ['label' => 'Transaksi masuk', 'value' => rupiah($confirmedRevenue), 'hint' => 'Pembayaran terkonfirmasi tukang'],
    ];

    /** Warna batang per status pesanan. @var array<string, string> $statusBarClasses */
    $statusBarClasses = [
        'draft' => 'bg-neutral-300',
        'pending' => 'bg-amber-500',
        'approved' => 'bg-sky-400',
        'agreed' => 'bg-brand/50',
        'processing' => 'bg-brand',
        'completed' => 'bg-emerald-600',
        'rejected' => 'bg-red-600',
        'cancelled' => 'bg-neutral-500',
    ];

    $totalLainnya = max($totalUsers - $totalTukang - $totalPelanggan, 0);

    /** @var array<string, string> $roleBadgeClasses */
    $roleBadgeClasses = [
        'admin' => 'bg-brand/10 text-hijau-gelap',
        'tukang' => 'bg-emerald-100/70 text-emerald-900',
        'pelanggan' => 'bg-amber-100/70 text-amber-900',
    ];
@endphp

@section('content')
    <div class="flex flex-col gap-6">
        {{-- Header --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav aria-label="Breadcrumb">
                    <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                        <li>{{ config('app.name', 'Menukang') }}</li>
                        <li aria-hidden="true">/</li>
                        <li class="text-brand" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
                <h1 class="mt-3 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Dashboard Admin</h1>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">
                    Ringkasan aktivitas pesanan, transaksi, dan pengguna Menukang.
                </p>
            </div>
            <time datetime="{{ now()->toDateString() }}" class="shrink-0 text-sm text-neutral-500">
                {{ now()->locale('id')->translatedFormat('j F Y') }}
            </time>
        </header>

        {{-- Angka utama --}}
        <section aria-label="Ringkasan angka">
            <dl class="grid gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-4">
                @foreach ($statCards as $card)
                    <div class="border border-brand/20 bg-white/50 p-4 sm:p-5">
                        <dt class="text-sm text-neutral-600">{{ $card['label'] }}</dt>
                        <dd class="mt-3 truncate font-raleway text-3xl font-bold text-hijau-gelap">{{ $card['value'] }}</dd>
                        <dd class="mt-1 text-xs text-neutral-500">{{ $card['hint'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- Perlu perhatian --}}
        @if ($unconfirmedPaymentCount > 0 || $pendingChangeCount > 0)
            <section role="status" class="flex flex-col gap-2 border border-amber-700/25 bg-amber-100/60 p-4 text-sm text-amber-900 sm:flex-row sm:items-center sm:gap-6">
                <span class="text-xs font-bold uppercase tracking-[0.16em]">Perlu perhatian</span>
                @if ($unconfirmedPaymentCount > 0)
                    <span>{{ number_format($unconfirmedPaymentCount) }} pembayaran ({{ rupiah($unconfirmedPaymentAmount) }}) belum dikonfirmasi tukang.</span>
                @endif
                @if ($pendingChangeCount > 0)
                    <span>{{ number_format($pendingChangeCount) }} permintaan perubahan menunggu tanggapan pelanggan.</span>
                @endif
            </section>
        @endif

        <div class="grid gap-6 xl:grid-cols-3">
            {{-- Sebaran status pesanan --}}
            <section class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-2">
                <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">01 / Status pesanan</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">{{ number_format($totalOrders) }} pesanan</h2>
                    </div>
                    <div class="text-right">
                        <span class="block font-raleway text-lg font-bold text-hijau-gelap">{{ rupiah($agreedValue) }}</span>
                        <span class="text-xs text-neutral-500">Nilai kesepakatan (disepakati hingga selesai)</span>
                    </div>
                </div>

                @if ($totalOrders === 0)
                    <x-empty-state icon="fa-solid fa-clipboard-list" title="Belum ada pesanan" message="Sebaran status akan tampil setelah pelanggan mengajukan pesanan." />
                @else
                    <div class="mb-6 flex h-3 w-full overflow-hidden bg-brand/10">
                        @foreach (\App\Enums\OrderStatus::cases() as $orderStatus)
                            @if ($statusCounts->get($orderStatus->value, 0) > 0)
                                <div class="{{ $statusBarClasses[$orderStatus->value] }} h-3"
                                    style="width: {{ $statusCounts->get($orderStatus->value) / $totalOrders * 100 }}%"
                                    title="{{ $orderStatus->label() }}: {{ $statusCounts->get($orderStatus->value) }}"></div>
                            @endif
                        @endforeach
                    </div>

                    <ul class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
                        @foreach (\App\Enums\OrderStatus::cases() as $orderStatus)
                            <li class="flex items-center justify-between gap-3 border-b border-brand/10 pb-2 text-sm">
                                <a href="{{ route('admin.orders.index', ['status' => $orderStatus->value]) }}" class="flex items-center gap-2 hover:opacity-80">
                                    <span class="size-2.5 shrink-0 {{ $statusBarClasses[$orderStatus->value] }}"></span>
                                    <x-status-badge :status="$orderStatus" />
                                </a>
                                <span class="text-neutral-600">
                                    <span class="font-semibold text-hijau-gelap">{{ number_format($statusCounts->get($orderStatus->value, 0)) }}</span>
                                    &middot; {{ round($statusCounts->get($orderStatus->value, 0) / $totalOrders * 100) }}%
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-6 flex justify-end border-t border-brand/15 pt-4">
                    <a href="{{ route('admin.orders.index') }}"
                        class="ui-btn ui-btn-outline">
                        Kelola pesanan <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </section>

            {{-- Pesanan terbaru --}}
            <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">02 / Terbaru</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">Pesanan terbaru</h2>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-brand hover:underline">Lihat semua</a>
                </div>

                <ul role="list" class="divide-y divide-brand/15">
                    @forelse ($latestOrders as $order)
                        <li>
                            <a href="{{ route('orders.show', $order) }}" class="-mx-2 flex items-start justify-between gap-3 px-2 py-3 transition hover:bg-brand/5">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-hijau-gelap">{{ $order->title }}</p>
                                    <p class="truncate text-xs text-neutral-500">{{ $order->customer?->name }} → {{ $order->worker?->user?->name }}</p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1">
                                    <x-status-badge :status="$order->status" />
                                    <span class="text-xs text-neutral-500">{{ $order->created_at?->format('d M') }}</span>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-neutral-600">Belum ada pesanan.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            {{-- Ringkasan pengguna & tukang --}}
            <section class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-2">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">03 / Pengguna</p>
                <h2 class="mt-2 mb-4 font-raleway text-xl font-bold text-hijau-gelap">Pengguna &amp; tukang</h2>

                <dl class="grid gap-3 sm:grid-cols-3">
                    <div class="border border-brand/15 bg-brand/5 p-4">
                        <dt class="text-sm text-neutral-600">Pengguna terdaftar</dt>
                        <dd class="mt-2 font-raleway text-2xl font-bold text-hijau-gelap">{{ number_format($totalUsers) }}</dd>
                        <dd class="mt-1 text-xs text-neutral-500">{{ number_format($totalPelanggan) }} pelanggan &middot; {{ number_format($totalTukang) }} tukang &middot; {{ number_format($totalLainnya) }} lainnya</dd>
                    </div>
                    <div class="border border-brand/15 bg-brand/5 p-4">
                        <dt class="text-sm text-neutral-600">Tukang aktif</dt>
                        <dd class="mt-2 font-raleway text-2xl font-bold text-hijau-gelap">{{ number_format($activeWorkers) }}</dd>
                        <dd class="mt-1 text-xs text-neutral-500">{{ number_format($verifiedWorkers) }} terverifikasi &middot; {{ number_format($totalWorkerTypes) }} jenis tukang</dd>
                    </div>
                    <div class="border border-brand/15 bg-brand/5 p-4">
                        <dt class="text-sm text-neutral-600">Rating rata-rata</dt>
                        <dd class="mt-2">
                            @if ($reviewCount > 0)
                                <x-rating-stars :rating="$averageRating" />
                            @else
                                <span class="font-raleway text-2xl font-bold text-hijau-gelap">-</span>
                            @endif
                        </dd>
                        <dd class="mt-1 text-xs text-neutral-500">dari {{ number_format($reviewCount) }} ulasan</dd>
                    </div>
                </dl>

                <div class="mt-6 flex justify-end border-t border-brand/15 pt-4">
                    <a href="{{ route('admin.users.index') }}"
                        class="ui-btn ui-btn-outline">
                        Kelola pengguna <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </section>

            {{-- Pengguna terbaru --}}
            <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">04 / Terbaru</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">Pengguna terbaru</h2>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-brand hover:underline">Lihat semua</a>
                </div>

                <ul role="list" class="divide-y divide-brand/15">
                    @forelse ($latestUsers as $user)
                        <li class="flex items-center gap-3 py-3">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand/10 text-sm font-bold text-hijau-gelap">
                                {{ str($user->name)->substr(0, 1)->upper() }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-hijau-gelap">{{ $user->name }}</p>
                                <p class="truncate text-sm text-neutral-500">{{ $user->email }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <span class="px-2.5 py-1 text-xs font-semibold {{ $roleBadgeClasses[$user->role] ?? 'bg-neutral-200 text-neutral-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                                <span class="text-xs text-neutral-500">{{ $user->created_at?->format('d M Y') }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-neutral-600">Belum ada pengguna.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
@endsection
