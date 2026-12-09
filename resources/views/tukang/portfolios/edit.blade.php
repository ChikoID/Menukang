@extends('layouts.app')

@section('title', 'Edit Portofolio')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6">
        <nav class="mb-2 flex" aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                <li><a href="{{ route('tukang.dashboard') }}" class="hover:text-brand">Dashboard</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('tukang.portfolios.index') }}" class="hover:text-brand">Portofolio</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-hijau-gelap" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Ubah karya: {{ $portfolio->title }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Perbarui foto atau keterangan karyamu.</p>
    </div>

    <form method="POST" action="{{ route('tukang.portfolios.update', $portfolio) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('tukang.portfolios.form', ['portfolio' => $portfolio])
    </form>
@endsection
