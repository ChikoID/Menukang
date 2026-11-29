@extends('layouts.app')

@section('title', 'Acuan Harga')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center gap-1.5 hover:text-fg-brand"><i class="fa-solid fa-house text-xs"
                                aria-hidden="true"></i> Dashboard</a></li>
                    <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                    <li class="text-heading" aria-current="page">Acuan Harga</li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-heading sm:text-2xl">Acuan Harga</h1>
        </div>

        <a href="{{ route('admin.price-references.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Acuan Harga
        </a>
    </div>

    <div class="relative overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.price-references.index') }}"
            class="flex flex-col gap-3 border-b border-default p-4 md:flex-row md:items-center">
            <div class="relative w-full md:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-body">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                </div>
                <label for="search" class="sr-only">Cari pekerjaan</label>
                <input type="search" id="search" name="search" value="{{ $search }}"
                    placeholder="Cari nama pekerjaan..."
                    class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium py-2.5 ps-9 pe-3 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">
            </div>

            <label for="worker_type_id" class="sr-only">Filter jenis tukang</label>
            <select id="worker_type_id" name="worker_type_id"
                class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand md:w-52">
                <option value="">Semua jenis tukang</option>
                @foreach ($workerTypes as $workerType)
                    <option value="{{ $workerType->id }}" @selected($workerTypeId === $workerType->id)>{{ $workerType->name }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i> Filter
                </button>
                @if ($search !== '' || $workerTypeId > 0)
                    <a href="{{ route('admin.price-references.index') }}"
                        class="inline-flex items-center rounded-base px-4 py-2.5 text-sm font-medium text-body hover:bg-neutral-tertiary hover:text-heading">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-body rtl:text-right">
                <thead class="border-b border-default bg-neutral-secondary-soft text-sm text-body">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">Pekerjaan</th>
                        <th scope="col" class="px-6 py-3 font-medium">Rentang Harga</th>
                        <th scope="col" class="px-6 py-3 font-medium">Material</th>
                        <th scope="col" class="px-6 py-3 font-medium">Status</th>
                        <th scope="col" class="px-6 py-3 font-medium"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($priceReferences as $priceReference)
                        <tr
                            class="border-b border-default bg-neutral-primary last:border-b-0 hover:bg-neutral-secondary-soft">
                            <th scope="row" class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center rounded-base bg-brand-softer text-fg-brand">
                                        <i class="fa-solid fa-tags" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <div class="font-medium text-heading">{{ $priceReference->name }}</div>
                                        <div class="font-normal text-body">{{ $priceReference->workerType?->name ?? '-' }}</div>
                                    </div>
                                </div>
                            </th>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-heading">
                                    {{ rupiah($priceReference->min_price) }} &ndash; {{ rupiah($priceReference->max_price) }}
                                </div>
                                <div class="text-xs text-body">{{ $priceReference->unitLabel() }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($priceReference->includes_material)
                                    <span class="inline-flex items-center gap-1.5 rounded-sm bg-success-soft px-2 py-0.5 text-xs font-medium text-fg-success-strong">
                                        <i class="fa-solid fa-check" aria-hidden="true"></i> Termasuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-sm bg-neutral-tertiary px-2 py-0.5 text-xs font-medium text-heading">
                                        <i class="fa-solid fa-xmark" aria-hidden="true"></i> Belum termasuk
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-status-badge :status="$priceReference->is_active ? 'active' : 'inactive'" class="text-xs" />
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.price-references.show', $priceReference) }}" title="Detail"
                                        class="inline-flex size-8 items-center justify-center rounded-base text-body hover:bg-neutral-tertiary hover:text-heading">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i><span
                                            class="sr-only">Detail</span>
                                    </a>
                                    <a href="{{ route('admin.price-references.edit', $priceReference) }}" title="Edit"
                                        class="inline-flex size-8 items-center justify-center rounded-base text-body hover:bg-neutral-tertiary hover:text-fg-brand">
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span
                                            class="sr-only">Edit</span>
                                    </a>
                                    <form method="POST"
                                        action="{{ route('admin.price-references.destroy', $priceReference) }}"
                                        onsubmit="return confirm(@js('Hapus acuan harga ' . $priceReference->name . '?'))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="inline-flex size-8 items-center justify-center rounded-base text-body hover:bg-danger-soft hover:text-fg-danger">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i><span
                                                class="sr-only">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-neutral-primary">
                            <td colspan="5" class="px-6 py-10 text-center">
                                <x-empty-state icon="fa-solid fa-tags" title="Belum ada acuan harga"
                                    message="Tambahkan acuan harga agar pelanggan dan tukang punya patokan saat menyepakati biaya." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($priceReferences->hasPages())
            <div class="border-t border-default p-4">
                {{ $priceReferences->links() }}
            </div>
        @endif
    </div>
@endsection
