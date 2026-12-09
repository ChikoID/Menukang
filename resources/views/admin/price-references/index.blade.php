@extends('layouts.app')

@section('title', 'Acuan Harga')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="transition hover:text-brand"><i class="fa-solid fa-house text-xs"
                                aria-hidden="true"></i> Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Acuan Harga</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Acuan Harga</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Patokan harga per jenis pekerjaan, agar pelanggan dan tukang punya acuan saat menyepakati biaya.</p>
        </div>

        <a href="{{ route('admin.price-references.create') }}"
            class="ui-btn ui-btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Acuan Harga
        </a>
    </div>

    <div class="relative overflow-hidden border border-brand/20 bg-white/50">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.price-references.index') }}"
            class="flex flex-col gap-3 border-b border-brand/20 p-4 md:flex-row md:items-center">
            <div class="relative w-full md:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-neutral-600">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                </div>
                <label for="search" class="sr-only">Cari pekerjaan</label>
                <input type="search" id="search" name="search" value="{{ $search }}"
                    placeholder="Cari nama pekerjaan..."
                    class="ui-input ps-9 pe-3">
            </div>

            <label for="worker_type_id" class="sr-only">Filter jenis tukang</label>
            <select id="worker_type_id" name="worker_type_id"
                class="ui-input md:w-52">
                <option value="">Semua jenis tukang</option>
                @foreach ($workerTypes as $workerType)
                    <option value="{{ $workerType->id }}" @selected($workerTypeId === $workerType->id)>{{ $workerType->name }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="ui-btn ui-btn-outline">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i> Filter
                </button>
                @if ($search !== '' || $workerTypeId > 0)
                    <a href="{{ route('admin.price-references.index') }}"
                        class="inline-flex items-center px-4 py-2.5 text-sm font-medium text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-neutral-600 rtl:text-right">
                <thead class="border-b border-brand/20 bg-brand/5 text-sm text-hijau-gelap">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-semibold">Pekerjaan</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Rentang Harga</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Material</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-6 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($priceReferences as $priceReference)
                        <tr
                            class="border-b border-brand/15 last:border-b-0 hover:bg-brand/5 transition">
                            <th scope="row" class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center bg-brand/10 text-brand">
                                        <i class="fa-solid fa-tags" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <div class="font-medium text-hijau-gelap">{{ $priceReference->name }}</div>
                                        <div class="font-normal text-neutral-600">{{ $priceReference->workerType?->name ?? '-' }}</div>
                                    </div>
                                </div>
                            </th>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-hijau-gelap">
                                    {{ rupiah($priceReference->min_price) }} &ndash; {{ rupiah($priceReference->max_price) }}
                                </div>
                                <div class="text-xs text-neutral-600">{{ $priceReference->unitLabel() }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($priceReference->includes_material)
                                    <span class="inline-flex items-center gap-1.5 bg-emerald-100/70 px-2 py-0.5 text-xs font-medium text-emerald-900">
                                        <i class="fa-solid fa-check" aria-hidden="true"></i> Termasuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 bg-brand/10 px-2 py-0.5 text-xs font-medium text-hijau-gelap">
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
                                        class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i><span
                                            class="sr-only">Detail</span>
                                    </a>
                                    <a href="{{ route('admin.price-references.edit', $priceReference) }}" title="Edit"
                                        class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-brand">
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span
                                            class="sr-only">Edit</span>
                                    </a>
                                    <form method="POST"
                                        action="{{ route('admin.price-references.destroy', $priceReference) }}"
                                        onsubmit="return confirm(@js('Hapus acuan harga ' . $priceReference->name . '?'))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-red-500/5 hover:text-red-800">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i><span
                                                class="sr-only">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white/60">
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
            <div class="border-t border-brand/20 p-4">
                {{ $priceReferences->links() }}
            </div>
        @endif
    </div>
@endsection
