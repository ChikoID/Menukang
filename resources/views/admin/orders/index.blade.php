@extends('layouts.app')

@section('title', 'Pesanan')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-4">
        <nav class="mb-2 flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                <li><a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 hover:text-fg-brand"><i class="fa-solid fa-house text-xs" aria-hidden="true"></i> Dashboard</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li class="text-heading" aria-current="page">Pesanan</li>
            </ol>
        </nav>
        <h1 class="text-xl font-semibold text-heading sm:text-2xl">Pesanan</h1>
    </div>

    {{-- Filter status --}}
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index', array_filter(['search' => $search])) }}"
            class="inline-flex items-center gap-2 rounded-base border px-3 py-1.5 text-sm font-medium {{ $status === null ? 'border-brand bg-brand-softer text-fg-brand' : 'border-default bg-neutral-primary-soft text-body hover:bg-neutral-tertiary' }}">
            Semua <span class="rounded-sm bg-neutral-tertiary px-1.5 text-xs text-heading">{{ number_format($statusCounts->sum()) }}</span>
        </a>
        @foreach (\App\Enums\OrderStatus::cases() as $orderStatus)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $orderStatus->value, 'search' => $search])) }}"
                class="inline-flex items-center gap-2 rounded-base border px-3 py-1.5 text-sm font-medium {{ $status === $orderStatus ? 'border-brand bg-brand-softer text-fg-brand' : 'border-default bg-neutral-primary-soft text-body hover:bg-neutral-tertiary' }}">
                {{ $orderStatus->label() }}
                <span class="rounded-sm bg-neutral-tertiary px-1.5 text-xs text-heading">{{ number_format($statusCounts->get($orderStatus->value, 0)) }}</span>
            </a>
        @endforeach
    </div>

    <div class="relative overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col gap-3 border-b border-default p-4 md:flex-row md:items-center">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status->value }}">
            @endif
            <div class="relative w-full md:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-body">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                </div>
                <label for="search" class="sr-only">Cari pesanan</label>
                <input type="search" id="search" name="search" value="{{ $search }}" placeholder="Cari pekerjaan, pelanggan, atau tukang..."
                    class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium py-2.5 ps-9 pe-3 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari
                </button>
                @if ($search !== '' || $status)
                    <a href="{{ route('admin.orders.index') }}"
                        class="inline-flex items-center rounded-base px-4 py-2.5 text-sm font-medium text-body hover:bg-neutral-tertiary hover:text-heading">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-body rtl:text-right">
                <thead class="border-b border-default bg-neutral-secondary-soft text-sm text-body">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">Pekerjaan</th>
                        <th scope="col" class="px-6 py-3 font-medium">Pelanggan</th>
                        <th scope="col" class="px-6 py-3 font-medium">Tukang</th>
                        <th scope="col" class="px-6 py-3 text-right font-medium">Total</th>
                        <th scope="col" class="px-6 py-3 text-right font-medium">Dibayar</th>
                        <th scope="col" class="px-6 py-3 font-medium">Status</th>
                        <th scope="col" class="px-6 py-3 font-medium"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-b border-default bg-neutral-primary last:border-b-0 hover:bg-neutral-secondary-soft">
                            <th scope="row" class="px-6 py-4">
                                <div class="font-medium text-heading">#{{ $order->id }} &middot; {{ $order->title }}</div>
                                <div class="font-normal text-body">{{ $order->worker?->workerType?->name ?? '-' }} &middot; {{ $order->created_at?->format('d M Y') }}</div>
                            </th>
                            <td class="whitespace-nowrap px-6 py-4">{{ $order->customer?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $order->worker?->user?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right font-medium text-heading">{{ $order->agreed_price !== null ? rupiah($order->agreed_price) : '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">{{ rupiah((int) $order->paid_amount) }}</td>
                            <td class="whitespace-nowrap px-6 py-4"><x-status-badge :status="$order->status" class="text-xs" /></td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" title="Detail"
                                    class="inline-flex size-8 items-center justify-center rounded-base text-body hover:bg-neutral-tertiary hover:text-heading">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i><span class="sr-only">Detail pesanan #{{ $order->id }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-neutral-primary">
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
            <div class="border-t border-default p-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
