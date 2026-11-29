@extends('layouts.app')

@section('title', 'Edit Portofolio')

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
                <li class="text-heading" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h1 class="text-xl font-semibold text-heading sm:text-2xl">Edit Portofolio: {{ $portfolio->title }}</h1>
    </div>

    <form method="POST" action="{{ route('tukang.portfolios.update', $portfolio) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('tukang.portfolios.form', ['portfolio' => $portfolio])
    </form>
@endsection
