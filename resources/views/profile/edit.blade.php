@extends('layouts.app')

@section('title', 'Profil Saya')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@php
    $inputClass = 'block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand';
    $errorInputClass = 'block w-full rounded-base border border-danger-subtle bg-danger-soft px-3 py-2.5 text-sm text-fg-danger-strong shadow-xs placeholder:text-fg-danger-strong focus:border-danger focus:ring-danger';
    $labelClass = 'mb-2.5 block text-sm font-medium text-heading';
@endphp

@section('content')
    <div class="mb-4">
        <h1 class="text-xl font-semibold text-heading sm:text-2xl">Profil Saya</h1>
        <p class="mt-1 text-sm text-body">Perbarui informasi akun dan foto profil Anda.</p>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
        class="max-w-3xl rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-5">
            @if ($photoUrl)
                <div>
                    <p class="{{ $labelClass }}">Foto Saat Ini</p>
                    <img src="{{ $photoUrl }}" alt="Foto profil {{ $user->name }}"
                        class="size-24 rounded-full border border-default object-cover">
                </div>
            @endif

            <div>
                <x-photo-upload name="photo" label="Foto Profil Baru" />
                <p class="mt-2 text-xs text-body">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="{{ $labelClass }}">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                        class="{{ $errors->has('name') ? $errorInputClass : $inputClass }}" required>
                    @error('name')
                        <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="{{ $labelClass }}">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                        class="{{ $errors->has('email') ? $errorInputClass : $inputClass }}" required>
                    @error('email')
                        <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="{{ $labelClass }}">No. Telepon</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                        class="{{ $errors->has('phone') ? $errorInputClass : $inputClass }}">
                    @error('phone')
                        <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="district_id" class="{{ $labelClass }}">Kecamatan Domisili</label>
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
                        <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="{{ $labelClass }}">Alamat</label>
                    <textarea id="address" name="address" rows="3"
                        class="{{ $errors->has('address') ? $errorInputClass : $inputClass }}">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <x-location-picker id="location-picker" :latitude="$user->latitude" :longitude="$user->longitude" />

            @if ($user->role === 'tukang')
                <p class="-mt-2 text-xs text-body">
                    Untuk tukang, titik ini dipakai sebagai lokasi Anda saat pelanggan melihat jarak.
                    Jangkauan layanan tetap mengikuti kecamatan layanan dan radiusnya.
                </p>
            @endif
        </div>

        <div class="mt-6 flex justify-end border-t border-default pt-4">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan Profil
            </button>
        </div>
    </form>
@endsection
