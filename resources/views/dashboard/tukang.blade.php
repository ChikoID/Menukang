@extends('layouts.app')

@section('title', 'Dashboard Tukang')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-heading">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-body">Ringkasan pesanan dan pendapatan Anda.</p>
    </div>

    @if (! $worker)
        <div class="rounded-base border border-warning-subtle bg-warning-soft p-4 text-sm text-fg-warning" role="alert">
            Profil tukang Anda belum lengkap. Silakan hubungi admin.
        </div>
    @else
        @php
            /** @var list<array{label: string, value: string, hint: string, icon: string, iconClass: string}> $statCards */
            $statCards = [
                ['label' => 'Permintaan Baru', 'value' => number_format($newRequests), 'hint' => 'Menunggu respons Anda', 'icon' => 'fa-solid fa-inbox', 'iconClass' => 'bg-warning-soft text-fg-warning'],
                ['label' => 'Pekerjaan Berjalan', 'value' => number_format($activeJobs), 'hint' => 'Disetujui s.d. diproses', 'icon' => 'fa-solid fa-person-digging', 'iconClass' => 'bg-brand-softer text-fg-brand'],
                ['label' => 'Pekerjaan Selesai', 'value' => number_format($completedJobs), 'hint' => 'Sepanjang waktu', 'icon' => 'fa-solid fa-flag-checkered', 'iconClass' => 'bg-success-soft text-fg-success'],
                ['label' => 'Pendapatan Diterima', 'value' => rupiah($earnings), 'hint' => 'Pembayaran yang sudah Anda konfirmasi', 'icon' => 'fa-solid fa-wallet', 'iconClass' => 'bg-neutral-tertiary text-heading'],
            ];

            /** @var list<array{show: bool, text: string, icon: string}> $actions */
            $actions = [
                ['show' => $needOfferCount > 0, 'text' => number_format($needOfferCount).' pesanan belum Anda beri penawaran', 'icon' => 'fa-solid fa-file-invoice-dollar'],
                ['show' => $unconfirmedPaymentCount > 0, 'text' => number_format($unconfirmedPaymentCount).' pembayaran ('.rupiah($unconfirmedPaymentAmount).') menunggu konfirmasi Anda', 'icon' => 'fa-solid fa-money-bill-wave'],
                ['show' => $readyToStartCount > 0, 'text' => number_format($readyToStartCount).' pekerjaan sudah disepakati dan siap dimulai', 'icon' => 'fa-solid fa-play'],
            ];
            $visibleActions = array_values(array_filter($actions, fn (array $action): bool => $action['show']));
        @endphp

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
            {{-- Pesanan masuk --}}
            <section id="pesanan" class="scroll-mt-20 overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs xl:col-span-2">
                <div class="flex items-center justify-between gap-3 p-4 sm:px-6">
                    <h2 class="text-lg font-semibold text-heading">Pesanan Masuk</h2>
                    <span class="text-sm text-body">{{ number_format($recentOrders->total()) }} pesanan</span>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="border-t border-default p-6">
                        <x-empty-state icon="fa-solid fa-inbox" title="Belum ada pesanan"
                            message="Pesanan dari pelanggan akan muncul di sini. Lengkapi profil dan portofolio agar mudah ditemukan." />
                    </div>
                @else
                    <ul role="list" class="divide-y divide-default border-t border-default">
                        @foreach ($recentOrders as $order)
                            <li>
                                <a href="{{ route('orders.show', $order) }}" class="flex items-start justify-between gap-4 px-4 py-3 hover:bg-neutral-secondary-soft sm:px-6">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-heading">{{ $order->title }}</p>
                                        <p class="truncate text-sm text-body">
                                            {{ $order->customer?->name }}
                                            @if ($order->district)
                                                &middot; Kec. {{ $order->district->name }}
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

                    @if ($recentOrders->hasPages())
                        <div class="border-t border-default p-4">
                            {{ $recentOrders->fragment('pesanan')->onEachSide(1)->links() }}
                        </div>
                    @endif
                @endif
            </section>

            <div class="flex flex-col gap-4">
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

                {{-- Rating --}}
                <section class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
                    <h2 class="mb-2 text-lg font-semibold text-heading">Rating Anda</h2>
                    @if ($worker->reviews_count > 0)
                        <div class="flex items-center gap-3">
                            <span class="text-3xl font-bold text-heading">{{ number_format((float) $worker->reviews_avg_rating, 1, ',', '.') }}</span>
                            <div>
                                <x-rating-stars :rating="$worker->reviews_avg_rating" class="[&>span]:hidden" />
                                <p class="text-xs text-body">dari {{ number_format($worker->reviews_count) }} ulasan</p>
                            </div>
                        </div>
                        <a href="{{ route('workers.show', $worker) }}#ulasan" class="mt-3 inline-block text-sm font-medium text-fg-brand hover:underline">Lihat ulasan</a>
                    @else
                        <p class="text-sm text-body">Belum ada ulasan. Ulasan muncul setelah pesanan selesai.</p>
                    @endif
                </section>
            </div>
        </div>

        {{-- Profil singkat --}}
        <section class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-heading">Profil Tukang</h2>
                <x-status-badge :status="$worker->status" class="text-xs" />
            </div>
            <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="text-body">Jenis Tukang</dt>
                    <dd class="font-medium text-heading">{{ $worker->workerType?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-body">Pengalaman</dt>
                    <dd class="font-medium text-heading">{{ $worker->experience_years ?? 0 }} tahun</dd>
                </div>
                <div>
                    <dt class="text-body">Kecamatan Layanan</dt>
                    <dd class="font-medium text-heading">{{ $worker->districts->pluck('name')->join(', ') ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-body">No. Telepon</dt>
                    <dd class="font-medium text-heading">{{ auth()->user()->phone ?? '-' }}</dd>
                </div>
            </dl>
        </section>
    @endif
@endsection
