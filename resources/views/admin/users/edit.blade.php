@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
    <div class="mb-6">
        <nav class="mb-2 flex" aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand">Dashboard</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('admin.users.index') }}" class="hover:text-brand">Pengguna</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-hijau-gelap" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Edit Pengguna: {{ $user->name }}</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Perbarui data akun. Kata sandi tidak berubah bila kolomnya dikosongkan.</p>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('admin.users.form', ['user' => $user])
    </form>
@endsection
