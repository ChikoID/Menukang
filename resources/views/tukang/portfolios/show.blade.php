@extends('layouts.app')

@section('title', $portfolio->title)

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    @php
        $photoUrl = str_starts_with($portfolio->photo, 'demo/')
            ? asset('images/' . $portfolio->photo)
            : asset('storage/' . $portfolio->photo);
    @endphp

    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                    <li><a href="{{ route('tukang.dashboard') }}" class="hover:text-fg-brand">Dashboard</a></li>
                    <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                    <li><a href="{{ route('tukang.portfolios.index') }}" class="hover:text-fg-brand">Portofolio</a></li>
                    <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                    <li class="text-heading" aria-current="page">Detail</li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-heading sm:text-2xl">{{ $portfolio->title }}</h1>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('tukang.portfolios.edit', $portfolio) }}"
                class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
            </a>
            <form method="POST" action="{{ route('tukang.portfolios.destroy', $portfolio) }}"
                onsubmit="return confirm(@js('Hapus portofolio ' . $portfolio->title . '?'))">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-base bg-danger px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-danger-strong focus:outline-none focus:ring-4 focus:ring-danger-medium">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <article class="grid gap-4 xl:grid-cols-3">
        <div class="overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs xl:col-span-2">
            <img src="{{ $photoUrl }}" alt="{{ $portfolio->title }}" class="max-h-[70vh] w-full object-contain">
        </div>
        <div class="rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
            <h2 class="mb-4 text-lg font-semibold text-heading">Keterangan Pekerjaan</h2>
            <p class="whitespace-pre-line text-sm leading-relaxed text-body">{{ $portfolio->description ?: 'Tidak ada keterangan.' }}</p>
            <p class="mt-6 border-t border-default pt-4 text-xs text-body">
                Diperbarui {{ $portfolio->updated_at?->format('d M Y, H:i') }}
            </p>
        </div>
    </article>
@endsection
