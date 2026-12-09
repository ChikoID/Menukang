@extends('layouts.app')

@section('title', $workerType->name)

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                    <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('admin.worker-types.index') }}" class="hover:text-brand">Jenis Tukang</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Detail</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">{{ $workerType->name }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Ringkasan jenis tukang ini beserta tukang yang terdaftar di dalamnya.</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.worker-types.edit', $workerType) }}"
                class="ui-btn ui-btn-primary">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
            </a>
            @if ($workerType->workers_count === 0)
                <form method="POST" action="{{ route('admin.worker-types.destroy', $workerType) }}"
                    onsubmit="return confirm(@js('Hapus jenis tukang '.$workerType->name.'?'))">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="ui-btn ui-btn-danger">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-3">
        {{-- Summary --}}
        <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
            <div class="mb-4 flex items-center gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center bg-emerald-100/70 text-xl text-emerald-800">
                    <i class="fa-solid fa-toolbox" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-sm text-neutral-600">Jumlah tukang</p>
                    <p class="text-2xl font-bold text-hijau-gelap">{{ number_format($workerType->workers_count) }}</p>
                </div>
            </div>
            <h2 class="mb-1 text-sm font-medium text-neutral-600">Deskripsi</h2>
            <p class="text-hijau-gelap">{{ $workerType->description ?? '-' }}</p>
        </div>

        {{-- Workers --}}
        <div class="overflow-hidden border border-brand/20 bg-white/50 xl:col-span-2">
            <h2 class="font-raleway p-4 text-xl font-bold text-hijau-gelap sm:px-6">Daftar Tukang</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-neutral-600 rtl:text-right">
                    <thead class="border-y border-brand/20 bg-brand/5 text-sm text-neutral-600">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold">Nama</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Kecamatan Layanan</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Pengalaman</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($workerType->workers as $worker)
                            <tr class="border-b border-brand/15 last:border-b-0 transition">
                                <th scope="row" class="whitespace-nowrap px-6 py-4">
                                    @if ($worker->user)
                                        <a href="{{ route('admin.users.show', $worker->user) }}" class="font-medium text-hijau-gelap hover:text-brand">
                                            {{ $worker->user->name }}
                                        </a>
                                        <div class="font-normal text-neutral-600">{{ $worker->user->email }}</div>
                                    @else
                                        <span class="text-neutral-600">-</span>
                                    @endif
                                </th>
                                <td class="px-6 py-4">{{ $worker->districts->pluck('name')->join(', ') ?: '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-4">{{ $worker->experience_years ?? 0 }} tahun</td>
                                <td class="px-6 py-4">
                                    @if ($worker->status === 'active')
                                        <span class="bg-emerald-100/70 px-2 py-0.5 text-xs font-medium text-emerald-900">Aktif</span>
                                    @else
                                        <span class="bg-brand/10 px-2 py-0.5 text-xs font-medium text-hijau-gelap">Tidak aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="bg-white/60">
                                <td colspan="4" class="px-6 py-8 text-center">Belum ada tukang dengan jenis ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
