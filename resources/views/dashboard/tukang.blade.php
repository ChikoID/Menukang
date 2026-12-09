@extends('layouts.app')

@section('title', 'Dashboard Tukang')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    @php
        $workerFirstName = explode(' ', trim(auth()->user()->name), 2)[0];
    @endphp

    <div class="flex flex-col gap-6">
        {{-- Header --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">Dashboard tukang</p>
                <h1 class="mt-3 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Halo, {{ $workerFirstName }}.</h1>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">
                    Pantau pesanan masuk, pekerjaan yang sedang jalan, dan pendapatanmu di sini.
                </p>
            </div>
            <time datetime="{{ now()->toDateString() }}" class="shrink-0 text-sm text-neutral-500">
                {{ now()->locale('id')->translatedFormat('j F Y') }}
            </time>
        </header>

        @if (! $worker)
            <div class="border border-amber-700/25 bg-amber-100/60 p-4 text-sm text-amber-900" role="alert">
                Profil tukangmu belum lengkap. Hubungi admin agar profilmu bisa diaktifkan.
            </div>
        @else
            @php
                /** @var list<array{label: string, value: string, hint: string}> $statCards */
                $statCards = [
                    ['label' => 'Permintaan baru', 'value' => number_format($newRequests), 'hint' => 'Menunggu responsmu'],
                    ['label' => 'Pekerjaan berjalan', 'value' => number_format($activeJobs), 'hint' => 'Disetujui hingga diproses'],
                    ['label' => 'Pekerjaan selesai', 'value' => number_format($completedJobs), 'hint' => 'Sepanjang waktu'],
                    ['label' => 'Pendapatan diterima', 'value' => rupiah($earnings), 'hint' => 'Pembayaran yang sudah kamu konfirmasi'],
                ];

                /** @var list<array{show: bool, text: string, icon: string}> $actions */
                $actions = [
                    ['show' => $needOfferCount > 0, 'text' => number_format($needOfferCount).' pesanan belum kamu beri penawaran', 'icon' => 'fa-solid fa-file-invoice-dollar'],
                    ['show' => $unconfirmedPaymentCount > 0, 'text' => number_format($unconfirmedPaymentCount).' pembayaran ('.rupiah($unconfirmedPaymentAmount).') menunggu konfirmasimu', 'icon' => 'fa-solid fa-money-bill-wave'],
                    ['show' => $readyToStartCount > 0, 'text' => number_format($readyToStartCount).' pekerjaan sudah disepakati dan siap kamu mulai', 'icon' => 'fa-solid fa-play'],
                ];
                $visibleActions = array_values(array_filter($actions, fn (array $action): bool => $action['show']));
            @endphp

            {{-- Angka utama --}}
            <section aria-label="Ringkasan pekerjaan">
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

            <div class="grid gap-6 xl:grid-cols-3">
                {{-- Pesanan masuk --}}
                <section id="pesanan" class="scroll-mt-20 border border-brand/20 bg-white/50 xl:col-span-2">
                    <div class="flex items-end justify-between gap-3 p-5 sm:px-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">01 / Pesanan</p>
                            <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">Pesanan masuk</h2>
                        </div>
                        <span class="text-sm text-neutral-500">{{ number_format($recentOrders->total()) }} pesanan</span>
                    </div>

                    @if ($recentOrders->isEmpty())
                        <div class="border-t border-brand/15 p-6">
                            <x-empty-state icon="fa-solid fa-inbox" title="Belum ada pesanan"
                                message="Pesanan dari pelanggan akan muncul di sini. Lengkapi profil dan portofoliomu supaya mudah ditemukan." />
                        </div>
                    @else
                        <ul role="list" class="divide-y divide-brand/15 border-t border-brand/15">
                            @foreach ($recentOrders as $order)
                                <li>
                                    <a href="{{ route('orders.show', $order) }}" class="flex items-start justify-between gap-4 px-5 py-4 transition hover:bg-brand/5 sm:px-6">
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-hijau-gelap">{{ $order->title }}</p>
                                            <p class="truncate text-sm text-neutral-500">
                                                {{ $order->customer?->name }}
                                                @if ($order->district)
                                                    &middot; Kec. {{ $order->district->name }}
                                                @endif
                                                &middot; {{ $order->created_at?->format('d M Y') }}
                                            </p>
                                        </div>
                                        <div class="flex shrink-0 flex-col items-end gap-1">
                                            <x-status-badge :status="$order->status" />
                                            @if ($order->agreed_price !== null)
                                                <span class="text-xs font-semibold text-hijau-gelap">{{ rupiah($order->agreed_price) }}</span>
                                            @endif
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        @if ($recentOrders->hasPages())
                            <div class="border-t border-brand/15 p-4">
                                {{ $recentOrders->fragment('pesanan')->onEachSide(1)->links() }}
                            </div>
                        @endif
                    @endif
                </section>

                <div class="flex flex-col gap-6">
                    {{-- Perlu tindakan --}}
                    <section class="border border-brand bg-brand p-5 text-white sm:p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-white/70">Langkah berikutnya</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold">
                            {{ $visibleActions === [] ? 'Semua beres' : 'Ada yang perlu kamu urus' }}
                        </h2>
                        @if ($visibleActions === [])
                            <p class="mt-3 text-sm leading-relaxed text-white/90">Tidak ada yang menunggumu saat ini. Tetap perbarui portofolio supaya makin dipercaya.</p>
                        @else
                            <ul class="mt-4 flex flex-col gap-2">
                                @foreach ($visibleActions as $action)
                                    <li>
                                        <a href="#pesanan" class="flex items-start gap-3 border border-white/25 p-3 text-sm text-white transition hover:bg-white/10">
                                            <i class="{{ $action['icon'] }} mt-0.5 shrink-0" aria-hidden="true"></i>
                                            <span>{{ $action['text'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>

                    {{-- Rating --}}
                    <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">02 / Ulasan</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">Ratingmu</h2>
                        @if ($worker->reviews_count > 0)
                            <div class="mt-3 flex items-center gap-3">
                                <span class="font-raleway text-3xl font-bold text-hijau-gelap">{{ number_format((float) $worker->reviews_avg_rating, 1, ',', '.') }}</span>
                                <div>
                                    <x-rating-stars :rating="$worker->reviews_avg_rating" class="[&>span]:hidden" />
                                    <p class="text-xs text-neutral-500">dari {{ number_format($worker->reviews_count) }} ulasan</p>
                                </div>
                            </div>
                            <a href="{{ route('workers.show', $worker) }}#ulasan" class="mt-4 inline-block text-sm font-semibold text-brand hover:underline">Lihat ulasan</a>
                        @else
                            <p class="mt-3 text-sm text-neutral-600">Belum ada ulasan. Ulasan muncul setelah pesananmu selesai.</p>
                        @endif
                    </section>
                </div>
            </div>

            {{-- Profil singkat --}}
            <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">03 / Profil</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">Profil tukangmu</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-status-badge :status="$worker->status" />
                        <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-brand hover:underline">Ubah profil</a>
                    </div>
                </div>
                <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    <div class="border-l-2 border-brand/30 pl-3">
                        <dt class="text-neutral-500">Jenis tukang</dt>
                        <dd class="mt-1 font-semibold text-hijau-gelap">{{ $worker->workerType?->name ?? '-' }}</dd>
                    </div>
                    <div class="border-l-2 border-brand/30 pl-3">
                        <dt class="text-neutral-500">Pengalaman</dt>
                        <dd class="mt-1 font-semibold text-hijau-gelap">{{ $worker->experience_years ?? 0 }} tahun</dd>
                    </div>
                    <div class="border-l-2 border-brand/30 pl-3">
                        <dt class="text-neutral-500">Kecamatan layanan</dt>
                        <dd class="mt-1 font-semibold text-hijau-gelap">{{ $worker->districts->pluck('name')->join(', ') ?: '-' }}</dd>
                    </div>
                    <div class="border-l-2 border-brand/30 pl-3">
                        <dt class="text-neutral-500">No. telepon</dt>
                        <dd class="mt-1 font-semibold text-hijau-gelap">{{ auth()->user()->phone ?? '-' }}</dd>
                    </div>
                </dl>
            </section>
        @endif
    </div>
@endsection
