@extends('layouts.app')

@section('title', 'Masuk')
@section('main-class', 'flex-1 p-0')
@section('auth-page', 'true')

@php
    $inputClass = 'ui-input';
    $errorInputClass = 'ui-input ui-input-error';
    $labelClass = 'ui-label';
@endphp

@section('content')
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_.95fr]">
        <section
            class="relative isolate flex min-h-72 flex-col justify-end overflow-hidden bg-hijau-gelap px-6 py-8 sm:min-h-88 sm:px-10 sm:py-10 lg:min-h-screen lg:px-14 lg:py-14 xl:px-20">
            <img src="{{ asset('images/demo/portfolios/portfolio-04.jpg') }}"
                alt="Dua tukang sedang memotong kayu di ruang kerja" class="absolute inset-0 -z-10 size-full object-cover">
            <div class="absolute inset-0 -z-10 bg-linear-to-t from-hijau-gelap via-hijau-gelap/65 to-hijau-gelap/10">
            </div>

            <div class="max-w-2xl">
                <p class="mb-5 text-xs font-bold uppercase tracking-[0.16em] text-white/85">
                    Keahlian bertemu kepercayaan.
                </p>
                <h2 class="font-raleway text-4xl font-bold leading-tight text-white sm:text-5xl xl:text-6xl">
                    Ruang yang lebih baik. Dimulai dari kita.
                </h2>
            </div>
        </section>

        <section
            class="flex min-h-120 items-center justify-center bg-krem px-6 py-12 sm:px-10 lg:min-h-screen lg:px-12 xl:px-20">
            <div class="w-full max-w-md">
                <p
                    class="mb-5 flex flex-wrap items-center gap-x-3 text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">
                    <a href="{{ route('home') }}" class="text-brand hover:text-brand-medium">Menukang</a>
                    <span class="text-brand/50" aria-hidden="true">/</span>
                    <span>Selamat datang</span>
                </p>

                <h1 class="font-raleway text-3xl font-extrabold leading-tight text-hijau-gelap sm:text-4xl tracking-tight">
                    Senang bertemu lagi.
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                    Masuk untuk melanjutkan kebutuhanmu.
                </p>

                <form method="POST" action="{{ route('login') }}" class="mt-8 flex flex-col gap-5">
                    @csrf

                    <div>
                        <label for="email" class="{{ $labelClass }}">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="{{ $errors->has('email') ? $errorInputClass : $inputClass }}"
                            placeholder="nama@email.com" autocomplete="email" required autofocus
                            @if ($errors->has('email')) aria-invalid="true" @endif>
                        @error('email')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="{{ $labelClass }}">Kata sandi</label>
                        <input type="password" id="password" name="password"
                            class="{{ $errors->has('password') ? $errorInputClass : $inputClass }}"
                            placeholder="Masukkan kata sandi" autocomplete="current-password" required
                            @if ($errors->has('password')) aria-invalid="true" @endif>
                        @error('password')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="ui-btn ui-btn-primary group mt-1 w-full">
                        Masuk
                        <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"
                            aria-hidden="true"></i>
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-neutral-700">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        class="font-bold text-hijau-gelap underline underline-offset-4 hover:text-brand">
                        Daftar sekarang
                    </a>
                </p>

                <p class="mt-10 border-t border-brand/20 pt-5 text-center text-xs leading-relaxed text-neutral-500">
                    Menghubungkan keahlian lokal dengan kebutuhan nyata.
                </p>
            </div>
        </section>
    </div>
@endsection
