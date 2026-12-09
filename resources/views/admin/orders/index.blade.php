@extends('layouts.app')

@section('title', 'Pesanan')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6">
        <nav class="mb-2 flex" aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand">Dashboard</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-hijau-gelap" aria-current="page">Pesanan</li>
            </ol>
        </nav>
        <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Pesanan</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Semua pesanan di platform. Saring per status, atau cari berdasarkan pekerjaan, pelanggan, dan tukang.</p>
    </div>

    {{-- Filter status --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index', array_filter(['search' => $search])) }}"
            class="inline-flex items-center gap-2 border px-3 py-1.5 text-sm font-medium {{ $status === null ? 'border-brand bg-brand/10 text-brand' : 'border-brand/20 bg-white/50 text-neutral-600 hover:bg-brand/5' }}">
            Semua <span class="bg-brand/10 px-1.5 text-xs text-hijau-gelap">{{ number_format($statusCounts->sum()) }}</span>
        </a>
        @foreach (\App\Enums\OrderStatus::cases() as $orderStatus)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $orderStatus->value, 'search' => $search])) }}"
                class="inline-flex items-center gap-2 border px-3 py-1.5 text-sm font-medium {{ $status === $orderStatus ? 'border-brand bg-brand/10 text-brand' : 'border-brand/20 bg-white/50 text-neutral-600 hover:bg-brand/5' }}">
                {{ $orderStatus->label() }}
                <span class="bg-brand/10 px-1.5 text-xs text-hijau-gelap">{{ number_format($statusCounts->get($orderStatus->value, 0)) }}</span>
            </a>
        @endforeach
    </div>

    <div class="relative overflow-hidden border border-brand/20 bg-white/50">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col gap-3 border-b border-brand/20 p-4 md:flex-row md:items-center">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status->value }}">
            @endif
            <div class="relative w-full md:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-neutral-600">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                </div>
                <label for="search" class="sr-only">Cari pesanan</label>
                <input type="search" id="search" name="search" value="{{ $search }}" placeholder="Cari pekerjaan, pelanggan, atau tukang..."
                    class="ui-input ps-9 pe-3">
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="ui-btn ui-btn-outline">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari
                </button>
                @if ($search !== '' || $status)
                    <a href="{{ route('admin.orders.index') }}"
                        class="inline-flex items-center px-4 py-2.5 text-sm font-medium text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-neutral-600 rtl:text-right">
                <thead class="border-b border-brand/20 bg-brand/5 text-sm text-hijau-gelap">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-semibold">Pekerjaan</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Pelanggan</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Tukang</th>
                        <th scope="col" class="px-6 py-3 text-right font-semibold">Total</th>
                        <th scope="col" class="px-6 py-3 text-right font-semibold">Dibayar</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-6 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-b border-brand/15 last:border-b-0 hover:bg-brand/5 transition">
                            <th scope="row" class="px-6 py-4">
                                <div class="font-medium text-hijau-gelap">#{{ $order->id }} &middot; {{ $order->title }}</div>
                                <div class="font-normal text-neutral-600">{{ $order->worker?->workerType?->name ?? '-' }} &middot; {{ $order->created_at?->format('d M Y') }}</div>
                            </th>
                            <td class="whitespace-nowrap px-6 py-4">{{ $order->customer?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $order->worker?->user?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right font-medium text-hijau-gelap">{{ $order->agreed_price !== null ? rupiah($order->agreed_price) : '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">{{ rupiah((int) $order->paid_amount) }}</td>
                            <td class="whitespace-nowrap px-6 py-4"><x-status-badge :status="$order->status" class="text-xs" /></td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" title="Detail"
                                    class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i><span class="sr-only">Detail pesanan #{{ $order->id }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white/60">
                            <td colspan="7" class="px-6 py-10 text-center">
                                <x-empty-state icon="fa-solid fa-clipboard-list" title="Belum ada pesanan"
                                    message="Pesanan dari pelanggan akan tampil di sini." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="border-t border-brand/20 p-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
