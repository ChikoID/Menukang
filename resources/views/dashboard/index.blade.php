@extends('layouts.app')

@section('title', 'Dashboard')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="flex flex-col gap-6">
        <header>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">Dashboard</p>
            <h1 class="mt-3 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Selamat datang di {{ config('app.name', 'Menukang') }}.</p>
        </header>

        <div class="border border-amber-700/25 bg-amber-100/60 p-5 text-sm text-amber-900" role="status">
            Akun Anda belum memiliki peran. Silakan hubungi admin untuk mengatur peran akun Anda.
        </div>
    </div>
@endsection
