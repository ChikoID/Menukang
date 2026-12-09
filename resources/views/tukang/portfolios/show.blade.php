@extends('layouts.app')

@section('title', $portfolio->title)

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    @php
        $photoUrl = photo_url($portfolio->photo);
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                    <li><a href="{{ route('tukang.dashboard') }}" class="hover:text-brand">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('tukang.portfolios.index') }}" class="hover:text-brand">Portofolio</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Detail</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">{{ $portfolio->title }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Begini karyamu tampil di profil publik.</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('tukang.portfolios.edit', $portfolio) }}"
                class="ui-btn ui-btn-primary">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
            </a>
            <form method="POST" action="{{ route('tukang.portfolios.destroy', $portfolio) }}"
                onsubmit="return confirm(@js('Hapus portofolio ' . $portfolio->title . '?'))">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="ui-btn ui-btn-danger">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <article class="grid gap-4 xl:grid-cols-3">
        <div class="overflow-hidden border border-brand/20 bg-white/50 xl:col-span-2">
            <img src="{{ $photoUrl }}" alt="{{ $portfolio->title }}" class="max-h-[70vh] w-full object-contain">
        </div>
        <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
            <h2 class="mb-4 font-raleway text-xl font-bold text-hijau-gelap">Keterangan Pekerjaan</h2>
            <p class="whitespace-pre-line text-sm leading-relaxed text-neutral-600">{{ $portfolio->description ?: 'Tidak ada keterangan.' }}</p>
            <p class="mt-6 border-t border-brand/20 pt-4 text-xs text-neutral-600">
                Diperbarui {{ $portfolio->updated_at?->format('d M Y, H:i') }}
            </p>
        </div>
    </article>
@endsection
