@extends('layouts.app')

@php
    // Halaman ini dipakai semua peran: pelanggan memakai navbar pelanggan (tanpa sidebar),
    // tukang dan admin memakai sidebar ruang kerja. Nada bahasa ikut menyesuaikan.
    $role = $user->role;
    $isCustomer = $role === 'pelanggan';
    $isFormal = $role === 'admin';

    $roleLabels = ['admin' => 'Admin', 'tukang' => 'Tukang', 'pelanggan' => 'Pelanggan'];

    $inputClass = 'ui-input';
    $errorInputClass = 'ui-input ui-input-error';
    $labelClass = 'ui-label';
@endphp

@section('title', $isFormal ? 'Profil Saya' : 'Profilmu')

@if ($isCustomer)
    @section('main-class', 'flex-1 bg-krem')
    @include('partials.customer-navbar-sections')

    @section('footer')
        @include('partials.brand-footer')
    @endsection
@else
    @section('sidebar')
        @include('partials.sidebar')
    @endsection
@endif

@section('content')
    <div class="{{ $isCustomer ? 'mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8' : '' }}">
        <header class="mb-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
                Akun <span class="px-1 text-brand/40">/</span> {{ $roleLabels[$role] ?? ucfirst($role) }}
            </p>
            <h1 class="mt-2 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">
                {{ $isFormal ? 'Profil Saya' : 'Profilmu' }}
            </h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">
                @if ($role === 'tukang')
                    Data dan titik lokasimu dipakai pelanggan untuk menghubungi dan menghitung jarak ke kamu.
                @elseif ($isCustomer)
                    Data dan titik lokasimu membantu tukang menemukan alamat pekerjaan dengan cepat.
                @else
                    Perbarui informasi akun dan foto profil Anda.
                @endif
            </p>
        </header>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
            class="grid gap-6 lg:grid-cols-[18rem_1fr] lg:items-start">
            @csrf
            @method('PUT')

            {{-- Kartu identitas dan foto --}}
            <aside class="flex flex-col gap-5 border border-brand/20 bg-white/50 p-5 sm:p-6">
                <div class="flex items-center gap-4 lg:flex-col lg:items-start">
                    @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Foto profil {{ $user->name }}"
                            class="size-20 shrink-0 rounded-full border border-brand/20 object-cover">
                    @else
                        <span class="flex size-20 shrink-0 items-center justify-center rounded-full bg-brand font-raleway text-2xl font-bold text-white">
                            {{ str($user->name)->substr(0, 1)->upper() }}
                        </span>
                    @endif
                    <div class="min-w-0">
                        <p class="truncate font-raleway text-lg font-bold text-hijau-gelap">{{ $user->name }}</p>
                        <p class="truncate text-sm text-neutral-600">{{ $user->email }}</p>
                        <p class="mt-2 inline-flex bg-brand/10 px-2.5 py-1 text-xs font-semibold text-hijau-gelap">
                            {{ $roleLabels[$role] ?? ucfirst($role) }}
                        </p>
                    </div>
                </div>

                <div class="border-t border-brand/15 pt-5">
                    <x-photo-upload name="photo" label="{{ $photoUrl ? 'Ganti foto profil' : 'Unggah foto profil' }}" />
                    <p class="mt-2 text-xs text-neutral-500">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                </div>
            </aside>

            <div class="flex flex-col gap-6">
                {{-- 01 Data akun --}}
                <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">01 / Data akun</p>
                    <h2 class="mb-5 font-raleway text-xl font-bold text-hijau-gelap">Informasi kontak</h2>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="{{ $labelClass }}">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                class="{{ $errors->has('name') ? $errorInputClass : $inputClass }}" required>
                            @error('name')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="{{ $labelClass }}">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                class="{{ $errors->has('email') ? $errorInputClass : $inputClass }}" required>
                            @error('email')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="{{ $labelClass }}">No. telepon</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx"
                                class="{{ $errors->has('phone') ? $errorInputClass : $inputClass }}">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="district_id" class="{{ $labelClass }}">Kecamatan domisili</label>
                            <select id="district_id" name="district_id"
                                class="{{ $errors->has('district_id') ? $errorInputClass : $inputClass }}">
                                <option value="">Pilih kecamatan</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}"
                                        @selected((string) old('district_id', $user->district_id) === (string) $district->id)>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('district_id')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address" class="{{ $labelClass }}">Alamat</label>
                            <textarea id="address" name="address" rows="3"
                                class="{{ $errors->has('address') ? $errorInputClass : $inputClass }}">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- 02 Lokasi --}}
                <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">02 / Lokasi</p>
                    <h2 class="mb-5 font-raleway text-xl font-bold text-hijau-gelap">Titik di peta</h2>

                    <x-location-picker id="location-picker" :latitude="$user->latitude" :longitude="$user->longitude"
                        :help="$role === 'tukang'
                            ? 'Klik peta atau geser penanda ke lokasimu. Pelanggan melihat jarak dari titik ini; jangkauan layanan tetap mengikuti kecamatan dan radiusmu.'
                            : ($isCustomer
                                ? 'Klik peta atau geser penanda ke lokasi rumahmu. Dipakai untuk menghitung jarak ke tukang.'
                                : 'Klik peta atau geser penanda ke lokasi Anda.')" />
                </section>

                <div class="flex justify-end">
                    <button type="submit"
                        class="ui-btn ui-btn-primary">
                        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan profil
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
