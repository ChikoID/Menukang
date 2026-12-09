@extends('layouts.app')

@section('title', 'Jenis Tukang')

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
                    <li class="text-hijau-gelap" aria-current="page">Jenis Tukang</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Jenis Tukang</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Kategori keahlian yang dipilih tukang saat mendaftar dan dipakai pelanggan untuk mencari.</p>
        </div>

        <a href="{{ route('admin.worker-types.create') }}"
            class="ui-btn ui-btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Jenis Tukang
        </a>
    </div>

    <div class="relative overflow-hidden border border-brand/20 bg-white/50">
        {{-- Search --}}
        <form method="GET" action="{{ route('admin.worker-types.index') }}"
            class="flex flex-col gap-3 border-b border-brand/20 p-4 md:flex-row md:items-center">
            <div class="relative w-full md:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-neutral-600">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                </div>
                <label for="search" class="sr-only">Cari jenis tukang</label>
                <input type="search" id="search" name="search" value="{{ $search }}"
                    placeholder="Cari jenis tukang..."
                    class="ui-input ps-9 pe-3">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="ui-btn ui-btn-outline">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.worker-types.index') }}"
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
                        <th scope="col" class="px-6 py-3 font-semibold">Nama</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Deskripsi</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Jumlah Tukang</th>
                        <th scope="col" class="px-6 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($workerTypes as $workerType)
                        <tr
                            class="border-b border-brand/15 last:border-b-0 hover:bg-brand/5 transition">
                            <th scope="row" class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center bg-emerald-100/70 text-emerald-800">
                                        <i class="fa-solid fa-toolbox" aria-hidden="true"></i>
                                    </span>
                                    <span class="font-medium text-hijau-gelap">{{ $workerType->name }}</span>
                                </div>
                            </th>
                            <td class="max-w-md px-6 py-4">
                                <p class="line-clamp-2">{{ $workerType->description ?? '-' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 bg-brand/10 px-2 py-0.5 text-xs font-medium text-hijau-gelap">
                                    <i class="fa-solid fa-helmet-safety" aria-hidden="true"></i>
                                    {{ $workerType->workers_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.worker-types.show', $workerType) }}" title="Detail"
                                        class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i><span
                                            class="sr-only">Detail</span>
                                    </a>
                                    <a href="{{ route('admin.worker-types.edit', $workerType) }}" title="Edit"
                                        class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-brand">
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span
                                            class="sr-only">Edit</span>
                                    </a>
                                    @if ($workerType->workers_count === 0)
                                        <form method="POST"
                                            action="{{ route('admin.worker-types.destroy', $workerType) }}"
                                            onsubmit="return confirm(@js('Hapus jenis tukang ' . $workerType->name . '?'))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-red-500/5 hover:text-red-800">
                                                <i class="fa-solid fa-trash" aria-hidden="true"></i><span
                                                    class="sr-only">Hapus</span>
                                            </button>
                                        </form>
                                    @else
                                        <span title="Masih digunakan oleh tukang"
                                            class="inline-flex size-8 cursor-not-allowed items-center justify-center text-neutral-400">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i><span class="sr-only">Tidak
                                                dapat dihapus</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white/60">
                            <td colspan="4" class="px-6 py-10 text-center">
                                <x-empty-state />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($workerTypes->hasPages())
            <div class="border-t border-brand/20 p-4">
                {{ $workerTypes->links() }}
            </div>
        @endif
    </div>
@endsection
