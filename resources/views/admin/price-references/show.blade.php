@extends('layouts.app')

@section('title', $priceReference->name)

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                    <li><a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 hover:text-fg-brand"><i class="fa-solid fa-house text-xs" aria-hidden="true"></i> Dashboard</a></li>
                    <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                    <li><a href="{{ route('admin.price-references.index') }}" class="hover:text-fg-brand">Acuan Harga</a></li>
                    <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                    <li class="text-heading" aria-current="page">Detail</li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-heading sm:text-2xl">{{ $priceReference->name }}</h1>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.price-references.edit', $priceReference) }}"
                class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
            </a>
            <form method="POST" action="{{ route('admin.price-references.destroy', $priceReference) }}"
                onsubmit="return confirm(@js('Hapus acuan harga '.$priceReference->name.'?'))">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-base bg-danger px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-danger-strong focus:outline-none focus:ring-4 focus:ring-danger-medium">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-3">
        {{-- Price summary --}}
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
            <div class="mb-4 flex items-center gap-4">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-base bg-brand-softer text-xl text-fg-brand">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-sm text-body">Rentang harga {{ $priceReference->unitLabel() }}</p>
                    <p class="text-xl font-bold text-heading">
                        {{ rupiah($priceReference->min_price) }} &ndash; {{ rupiah($priceReference->max_price) }}
                    </p>
                </div>
            </div>
            <x-status-badge :status="$priceReference->is_active ? 'active' : 'inactive'" class="text-xs" />
        </div>

        {{-- Details --}}
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6 xl:col-span-2">
            <h2 class="mb-4 text-lg font-semibold text-heading">Rincian Acuan Harga</h2>
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-body"><i class="fa-solid fa-toolbox w-4" aria-hidden="true"></i> Jenis Tukang</dt>
                    <dd class="font-medium text-heading">
                        @if ($priceReference->workerType)
                            <a href="{{ route('admin.worker-types.show', $priceReference->workerType) }}" class="hover:text-fg-brand">
                                {{ $priceReference->workerType->name }}
                            </a>
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-body"><i class="fa-solid fa-ruler w-4" aria-hidden="true"></i> Satuan</dt>
                    <dd class="font-medium text-heading">{{ $priceReference->unitLabel() }}</dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-body"><i class="fa-solid fa-box w-4" aria-hidden="true"></i> Material</dt>
                    <dd class="font-medium text-heading">
                        {{ $priceReference->includes_material ? 'Sudah termasuk dalam harga' : 'Belum termasuk, ditanggung terpisah' }}
                    </dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-body"><i class="fa-solid fa-calendar w-4" aria-hidden="true"></i> Terakhir diperbarui</dt>
                    <dd class="font-medium text-heading">{{ $priceReference->updated_at?->format('d M Y, H:i') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="mb-1 flex items-center gap-2 text-body"><i class="fa-solid fa-circle-info w-4" aria-hidden="true"></i> Keterangan</dt>
                    <dd class="font-medium text-heading">{{ $priceReference->description ?? '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
