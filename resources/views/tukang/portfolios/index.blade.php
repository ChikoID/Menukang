@extends('layouts.app')

@section('title', 'Portofoliomu')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                    <li><a href="{{ route('tukang.dashboard') }}" class="hover:text-brand">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Portofolio</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Portofoliomu</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Foto hasil kerjamu tampil di profil publik dan membantu pelanggan memilihmu.</p>
        </div>

        <a href="{{ route('tukang.portfolios.create') }}"
            class="ui-btn ui-btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah karya
        </a>
    </div>

    @if ($portfolios->isEmpty())
        <div class="border border-brand/20 bg-white/50 py-12">
            <x-empty-state icon="fa-solid fa-images" title="Belum ada karya"
                message="Unggah foto hasil pekerjaanmu agar calon pelanggan bisa melihat pengalamanmu.">
                <a href="{{ route('tukang.portfolios.create') }}"
                    class="ui-btn ui-btn-primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah karya
                </a>
            </x-empty-state>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($portfolios as $portfolio)
                @php
                    $photoUrl = photo_url($portfolio->photo);
                @endphp
                <article class="overflow-hidden border border-brand/20 bg-white/50">
                    <a href="{{ route('tukang.portfolios.show', $portfolio) }}" class="block">
                        <img src="{{ $photoUrl }}" alt="{{ $portfolio->title }}"
                            class="aspect-[4/3] w-full object-cover">
                    </a>
                    <div class="flex flex-col gap-3 p-4">
                        <div>
                            <h2 class="font-raleway text-xl font-bold text-hijau-gelap">
                                <a href="{{ route('tukang.portfolios.show', $portfolio) }}" class="hover:text-brand">
                                    {{ $portfolio->title }}
                                </a>
                            </h2>
                            <p class="mt-1 text-sm text-neutral-600">
                                {{ \Illuminate\Support\Str::limit($portfolio->description ?? 'Tidak ada keterangan.', 120) }}
                            </p>
                        </div>
                        <div class="flex gap-2 border-t border-brand/20 pt-3">
                            <a href="{{ route('tukang.portfolios.show', $portfolio) }}"
                                class="ui-btn ui-btn-outline bg-white">
                                <i class="fa-solid fa-eye" aria-hidden="true"></i> Detail
                            </a>
                            <a href="{{ route('tukang.portfolios.edit', $portfolio) }}"
                                class="ui-btn ui-btn-primary">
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
