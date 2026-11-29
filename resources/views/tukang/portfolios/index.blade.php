@extends('layouts.app')

@section('title', 'Portofolio Saya')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                    <li><a href="{{ route('tukang.dashboard') }}" class="hover:text-fg-brand">Dashboard</a></li>
                    <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                    <li class="text-heading" aria-current="page">Portofolio</li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-heading sm:text-2xl">Portofolio Saya</h1>
        </div>

        <a href="{{ route('tukang.portfolios.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Portofolio
        </a>
    </div>

    @if ($portfolios->isEmpty())
        <div class="rounded-base border border-default bg-neutral-primary-soft py-12 shadow-xs">
            <x-empty-state icon="fa-solid fa-images" title="Belum ada portofolio"
                message="Tambahkan foto hasil pekerjaan agar calon pelanggan dapat melihat pengalaman Anda.">
                <a href="{{ route('tukang.portfolios.create') }}"
                    class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Portofolio
                </a>
            </x-empty-state>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($portfolios as $portfolio)
                @php
                    $photoUrl = str_starts_with($portfolio->photo, 'demo/')
                        ? asset('images/' . $portfolio->photo)
                        : asset('storage/' . $portfolio->photo);
                @endphp
                <article class="overflow-hidden rounded-base border border-default bg-neutral-primary-soft shadow-xs">
                    <a href="{{ route('tukang.portfolios.show', $portfolio) }}" class="block">
                        <img src="{{ $photoUrl }}" alt="{{ $portfolio->title }}"
                            class="aspect-[4/3] w-full object-cover">
                    </a>
                    <div class="flex flex-col gap-3 p-4">
                        <div>
                            <h2 class="text-lg font-semibold text-heading">
                                <a href="{{ route('tukang.portfolios.show', $portfolio) }}" class="hover:text-fg-brand">
                                    {{ $portfolio->title }}
                                </a>
                            </h2>
                            <p class="mt-1 text-sm text-body">
                                {{ \Illuminate\Support\Str::limit($portfolio->description ?? 'Tidak ada keterangan.', 120) }}
                            </p>
                        </div>
                        <div class="flex gap-2 border-t border-default pt-3">
                            <a href="{{ route('tukang.portfolios.show', $portfolio) }}"
                                class="inline-flex items-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2 text-sm font-medium text-heading hover:bg-neutral-tertiary-medium">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i> Detail
                            </a>
                            <a href="{{ route('tukang.portfolios.edit', $portfolio) }}"
                                class="inline-flex items-center gap-2 rounded-base bg-brand px-3 py-2 text-sm font-medium text-white hover:bg-brand-strong">
                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $portfolios->links() }}
        </div>
    @endif
@endsection
