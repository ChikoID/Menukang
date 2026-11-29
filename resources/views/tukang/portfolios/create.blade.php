@extends('layouts.app')

@section('title', 'Tambah Portofolio')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-4">
        <nav class="mb-2 flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 text-sm font-medium text-body">
                <li><a href="{{ route('tukang.dashboard') }}" class="hover:text-fg-brand">Dashboard</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li><a href="{{ route('tukang.portfolios.index') }}" class="hover:text-fg-brand">Portofolio</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li class="text-heading" aria-current="page">Tambah</li>
            </ol>
        </nav>
        <h1 class="text-xl font-semibold text-heading sm:text-2xl">Tambah Portofolio</h1>
    </div>

    <form method="POST" action="{{ route('tukang.portfolios.store') }}" enctype="multipart/form-data">
        @csrf
        @include('tukang.portfolios.form', ['portfolio' => null])
    </form>
@endsection
