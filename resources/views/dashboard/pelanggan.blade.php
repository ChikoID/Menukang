@extends('layouts.app')

@section('title', 'Beranda pelanggan')
@section('main-class', 'flex-1 bg-krem')
@include('partials.customer-navbar-sections')

@section('footer')
    @include('partials.brand-footer')
@endsection

@section('content')
    @php
        $customerName = explode(' ', trim(auth()->user()->name), 2)[0];
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <section>
            <div class="flex items-start justify-between gap-4 text-sm text-neutral-500">
                <p>Semua kebutuhanmu ada di sini</p>
                <time datetime="{{ now()->toDateString() }}" class="shrink-0">
                    {{ now()->locale('id')->translatedFormat('j F Y') }}
                </time>
            </div>

            <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-neutral-600">Apa yang ingin kamu perbaiki hari ini?</p>
                    <h1 class="mt-2 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">
                        Selamat datang, {{ $customerName }}.
                    </h1>
                    <p class="mt-3 max-w-2xl text-base leading-relaxed text-neutral-600">
                        Kami bantu kamu melihat pekerjaan dan menemukan tukang dengan lebih mudah.
                    </p>
                </div>
                <a href="{{ route('workers.index') }}"
                    class="ui-btn ui-btn-primary shrink-0">
                    Cari tukang
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </a>
            </div>
        </section>

        <section aria-label="Ringkasan pesanan">
            <dl class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                @foreach ([
                    ['label' => 'Menunggu respons', 'value' => $waitingResponseCount],
                    ['label' => 'Perlu kesepakatan', 'value' => $needsAgreementCount],
                    ['label' => 'Pekerjaan aktif', 'value' => $activeOrders],
                    ['label' => 'Selesai', 'value' => $completedOrders],
                ] as $stat)
                    <div class="border border-brand/20 bg-white/50 p-4 sm:p-5">
                        <dt class="text-sm text-neutral-600">{{ $stat['label'] }}</dt>
                        <dd class="mt-3 font-raleway text-3xl font-bold text-hijau-gelap">{{ number_format($stat['value']) }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="grid gap-5 border border-brand bg-brand p-5 text-white sm:grid-cols-[1fr_auto] sm:items-center sm:p-7">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-white/70">Langkah berikutnya</p>
                <p class="mt-4 max-w-3xl text-sm leading-relaxed text-white/95">
                    @if ($nextActionOrder)
                        @if ($nextActionType === 'offer')
                            Penawaran untuk {{ $nextActionOrder->title }} sudah tersedia. Tinjau rinciannya sebelum menyepakati.
                        @elseif ($nextActionType === 'change')
                            Ada permintaan pekerjaan tambahan untuk {{ $nextActionOrder->title }}. Tinjau sebelum menyetujui.
                        @else
                            Pekerjaan {{ $nextActionOrder->title }} sudah selesai. Bagikan pengalamanmu melalui ulasan.
                        @endif
                    @else
                        Semua pesananmu aman. Cari tukang tepercaya saat ada kebutuhan berikutnya.
                    @endif
                </p>
            </div>
            <div class="flex flex-col gap-3 sm:min-w-60">
                <h2 class="font-raleway text-xl font-bold">
                    {{ $nextActionOrder ? 'Ada yang perlu kamu lihat' : 'Siap untuk pekerjaan berikutnya?' }}
                </h2>
                <a href="{{ $nextActionOrder ? route('orders.show', $nextActionOrder) : route('workers.index') }}"
                    class="inline-flex min-h-12 items-center justify-between gap-4 bg-krem px-5 py-3 text-sm font-bold text-hijau-gelap transition hover:bg-white focus:outline-none focus:ring-4 focus:ring-white/40">
                    {{ $nextActionOrder ? 'Buka rincian pekerjaan' : 'Cari tukang' }}
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Pekerjaan terbaru</h2>
                <a href="{{ route('pelanggan.orders.index') }}"
                    class="shrink-0 text-sm font-semibold text-hijau-gelap underline decoration-brand/40 underline-offset-4 transition hover:text-brand">
                    Lihat semua
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                    <h3 class="font-raleway text-lg font-bold text-hijau-gelap">Belum ada pekerjaan</h3>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-neutral-600">
                        Cari tukang sesuai kebutuhanmu, lalu ajukan pekerjaan dari halaman profil mereka.
                    </p>
                    <a href="{{ route('workers.index') }}"
                        class="ui-btn ui-btn-outline mt-5">
                        Cari tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            @else
                <ul role="list" class="flex flex-col gap-4">
                    @foreach ($recentOrders as $order)
                        @include('orders.partials.customer-card', ['order' => $order, 'position' => $loop->iteration])
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
