@extends('layouts.app')

@section('title', $priceReference->name)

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
                    <li><a href="{{ route('admin.price-references.index') }}" class="hover:text-brand">Acuan Harga</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Detail</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">{{ $priceReference->name }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Rentang harga, satuan, dan ketentuan acuan ini.</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.price-references.edit', $priceReference) }}"
                class="ui-btn ui-btn-primary">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
            </a>
            <form method="POST" action="{{ route('admin.price-references.destroy', $priceReference) }}"
                onsubmit="return confirm(@js('Hapus acuan harga '.$priceReference->name.'?'))">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="ui-btn ui-btn-danger">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-3">
        {{-- Price summary --}}
        <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
            <div class="mb-4 flex items-center gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center bg-brand/10 text-xl text-brand">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-sm text-neutral-600">Rentang harga {{ $priceReference->unitLabel() }}</p>
                    <p class="text-xl font-bold text-hijau-gelap">
                        {{ rupiah($priceReference->min_price) }} &ndash; {{ rupiah($priceReference->max_price) }}
                    </p>
                </div>
            </div>
            <x-status-badge :status="$priceReference->is_active ? 'active' : 'inactive'" class="text-xs" />
        </div>

        {{-- Details --}}
        <div class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-2">
            <h2 class="mb-4 font-raleway text-xl font-bold text-hijau-gelap">Rincian Acuan Harga</h2>
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-toolbox w-4" aria-hidden="true"></i> Jenis Tukang</dt>
                    <dd class="font-medium text-hijau-gelap">
                        @if ($priceReference->workerType)
                            <a href="{{ route('admin.worker-types.show', $priceReference->workerType) }}" class="hover:text-brand">
                                {{ $priceReference->workerType->name }}
                            </a>
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-ruler w-4" aria-hidden="true"></i> Satuan</dt>
                    <dd class="font-medium text-hijau-gelap">{{ $priceReference->unitLabel() }}</dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-box w-4" aria-hidden="true"></i> Material</dt>
                    <dd class="font-medium text-hijau-gelap">
                        {{ $priceReference->includes_material ? 'Sudah termasuk dalam harga' : 'Belum termasuk, ditanggung terpisah' }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-calendar w-4" aria-hidden="true"></i> Terakhir diperbarui</dt>
                    <dd class="font-medium text-hijau-gelap">{{ $priceReference->updated_at?->format('d M Y, H:i') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-circle-info w-4" aria-hidden="true"></i> Keterangan</dt>
                    <dd class="font-medium text-hijau-gelap">{{ $priceReference->description ?? '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
