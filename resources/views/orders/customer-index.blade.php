@extends('layouts.app')

@section('title', 'Pesanan saya')
@section('main-class', 'flex-1 bg-krem')
@include('partials.customer-navbar-sections')

@section('footer')
    @include('partials.brand-footer')
@endsection

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-7 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <header>
            <div class="flex items-start justify-between gap-4 text-sm text-neutral-500">
                <p>Semua kebutuhanmu ada di sini</p>
                <time datetime="{{ now()->toDateString() }}" class="shrink-0">
                    {{ now()->locale('id')->translatedFormat('j F Y') }}
                </time>
            </div>
            <h1 class="mt-6 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">
                Pesanan saya
            </h1>
            <p class="mt-3 text-base leading-relaxed text-neutral-600">
                Pilih pekerjaan untuk melihat status, penawaran, pembayaran, dan catatan progresnya.
            </p>
        </header>

        @if ($orders->isEmpty())
            <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Belum ada pesanan</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-neutral-600">
                    Temukan tukang yang sesuai kebutuhanmu, lalu ajukan pekerjaan dari halaman profil mereka.
                </p>
                <a href="{{ route('workers.index') }}"
                    class="ui-btn ui-btn-primary mt-5">
                    Cari tukang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        @else
            <p class="text-sm text-neutral-600">
                Jumlah pekerjaan: {{ number_format($orders->total()) }}
            </p>

            <ul role="list" class="flex flex-col gap-4">
                @foreach ($orders as $order)
                    @include('orders.partials.customer-card', [
                        'order' => $order,
                        'position' => $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage(),
                    ])
                @endforeach
            </ul>

            @if ($orders->hasPages())
                <nav aria-label="Navigasi halaman pesanan" class="border-t border-brand/20 pt-5">
                    {{ $orders->onEachSide(1)->links() }}
                </nav>
            @endif
        @endif
    </div>
@endsection
