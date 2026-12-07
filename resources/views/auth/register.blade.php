@extends('layouts.app')

@section('title', 'Daftar')
@section('main-class', 'flex-1 p-0')
@section('auth-page', 'true')

@php
    $inputClass =
        'block w-full border border-brand/25 bg-transparent px-4 py-3.5 text-sm text-hijau-gelap placeholder:text-neutral-500 transition focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/10';
    $errorInputClass =
        'block w-full border border-red-700/60 bg-red-500/5 px-4 py-3.5 text-sm text-hijau-gelap placeholder:text-red-800 transition focus:border-red-700 focus:outline-none focus:ring-4 focus:ring-red-700/10';
    $labelClass = 'mb-2 block text-sm font-semibold text-hijau-gelap';
    $selectedDistricts = old('districts', []);
    $selectedDistricts = is_array($selectedDistricts) ? $selectedDistricts : [];
    $detailsHaveErrors = $errors->has('address') || $errors->has('district_id');
    $accountFieldsHaveErrors =
        $errors->has('role') || $errors->has('name') || $errors->has('email') || $errors->has('password');
    $initialRegistrationStep = count($errors->all()) > 0 && !$accountFieldsHaveErrors ? 2 : 1;
@endphp

@section('content')
    <div class="flex h-dvh flex-col overflow-hidden lg:grid lg:grid-cols-[1.05fr_.95fr]">
        <section
            class="relative isolate flex h-48 shrink-0 flex-col justify-end overflow-hidden bg-hijau-gelap px-5 py-4 sm:px-8 lg:h-dvh lg:min-h-0 lg:px-14 lg:py-14 xl:px-20">
            <img src="{{ asset('images/demo/portfolios/portfolio-04.jpg') }}"
                alt="Dua tukang sedang memotong kayu di ruang kerja" class="absolute inset-0 -z-10 size-full object-cover">
            <div class="absolute inset-0 -z-10 bg-linear-to-t from-hijau-gelap via-hijau-gelap/65 to-hijau-gelap/10">
            </div>

            <div class="max-w-2xl">
                <p class="mb-2 text-2sx font-bold uppercase tracking-[0.2em] text-white/85 lg:mb-5 lg:text-[11px]">
                    Keahlian bertemu kepercayaan.
                </p>
                <h2 class="font-raleway text-2xl font-bold leading-tight text-white sm:text-3xl lg:text-5xl xl:text-6xl">
                    Ruang yang lebih baik. Dimulai dari kita.
                </h2>
            </div>
        </section>

        <section data-auth-scroll-panel
            class="flex min-h-0 flex-1 flex-col overflow-y-auto overscroll-contain bg-krem px-6 py-8 sm:px-10 lg:h-dvh lg:flex-none lg:px-12 lg:py-12 xl:px-20">
            <div class="my-auto w-full max-w-md mx-auto">
                <p
                    class="mb-5 flex flex-wrap items-center gap-x-3 text-[11px] font-bold uppercase tracking-[0.18em] text-hijau-gelap">
                    <a href="{{ route('home') }}" class="text-brand hover:text-brand-medium">Menukang</a>
                    <span class="text-brand/50" aria-hidden="true">/</span>
                    <span>Selamat datang</span>
                </p>

                <h1 class="font-raleway text-3xl font-bold leading-tight text-hijau-gelap sm:text-4xl">
                    Mulai langkah baikmu.
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                    Bergabung bersama komunitas Menukang.
                </p>

                <div class="mb-6 mt-8">
                    <div class="mb-2 flex items-center justify-between text-xs font-semibold text-hijau-gelap">
                        <span id="registration-progress-label" role="status" aria-live="polite">
                            Langkah {{ $initialRegistrationStep }} dari 2
                        </span>
                        <span>Pendaftaran</span>
                    </div>
                    <div class="h-1 overflow-hidden bg-brand/10">
                        <div id="registration-progress-bar" class="h-full bg-brand transition-[width] duration-300"
                            style="width: {{ $initialRegistrationStep === 1 ? '50%' : '100%' }}"></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" data-registration-form class="flex flex-col gap-5">
                    @csrf

                    <section data-registration-step="1" aria-labelledby="account-card-title"
                        @if ($initialRegistrationStep !== 1) hidden @endif class="flex flex-col gap-5">
                        <div class="flex items-start gap-3">
                            <span class="pt-1 text-[11px] font-bold tracking-[0.18em] text-brand"
                                aria-hidden="true">01</span>
                            <div>
                                <h2 id="account-card-title" tabindex="-1"
                                    class="font-raleway text-lg font-bold text-hijau-gelap">
                                    Data akun
                                </h2>
                                <p class="mt-1 text-sm text-neutral-600">Informasi dasar untuk membuat akun.</p>
                            </div>
                        </div>

                        <div>
                            <label for="role" class="{{ $labelClass }}">Saya ingin bergabung sebagai</label>
                            <select id="role" name="role" data-role-input
                                class="{{ $errors->has('role') ? $errorInputClass : $inputClass }}" required>
                                <option value="pelanggan" @selected(old('role', 'pelanggan') === 'pelanggan')>Pelanggan</option>
                                <option value="tukang" @selected(old('role') === 'tukang')>Tukang</option>
                            </select>
                            @error('role')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="{{ $labelClass }}">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                class="{{ $errors->has('name') ? $errorInputClass : $inputClass }}"
                                placeholder="Nama lengkap Anda" autocomplete="name" required autofocus>
                            @error('name')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="{{ $labelClass }}">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="{{ $errors->has('email') ? $errorInputClass : $inputClass }}"
                                placeholder="nama@email.com" autocomplete="email" required>
                            @error('email')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="{{ $labelClass }}">Kata sandi</label>
                            <input type="password" id="password" name="password"
                                class="{{ $errors->has('password') ? $errorInputClass : $inputClass }}"
                                placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                            @error('password')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi kata sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="{{ $inputClass }}" placeholder="Ulangi kata sandi" autocomplete="new-password"
                                required>
                        </div>

                        <button type="button" data-next-step
                            class="group inline-flex w-full items-center justify-center gap-3 bg-brand px-5 py-3.5 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/30">
                            Lanjut ke profil
                            <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"
                                aria-hidden="true"></i>
                        </button>
                    </section>

                    <section data-registration-step="2" aria-labelledby="profile-card-title"
                        @if ($initialRegistrationStep !== 2) hidden @endif class="flex flex-col gap-5">
                        <div class="flex items-start gap-3">
                            <span class="pt-1 text-[11px] font-bold tracking-[0.18em] text-brand"
                                aria-hidden="true">02</span>
                            <div>
                                <h2 id="profile-card-title" tabindex="-1"
                                    class="font-raleway text-lg font-bold text-hijau-gelap">
                                    Informasi profil
                                </h2>
                                <p class="mt-1 text-sm text-neutral-600">Lengkapi detail sesuai peran yang dipilih.</p>
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="{{ $labelClass }}">
                                Nomor telepon <span class="font-normal text-neutral-500">(opsional)</span>
                            </label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                class="{{ $errors->has('phone') ? $errorInputClass : $inputClass }}"
                                placeholder="08xxxxxxxxxx" autocomplete="tel">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>

                        <details class="group border-y border-brand/20 py-4" @if ($detailsHaveErrors) open @endif>
                            <summary
                                class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-hijau-gelap">
                                Informasi tambahan <span class="font-normal text-neutral-500">(opsional)</span>
                                <i class="fa-solid fa-chevron-down shrink-0 text-xs transition-transform group-open:rotate-180"
                                    aria-hidden="true"></i>
                            </summary>
                            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="address" class="{{ $labelClass }}">Alamat</label>
                                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                                        class="{{ $errors->has('address') ? $errorInputClass : $inputClass }}"
                                        autocomplete="street-address">
                                    @error('address')
                                        <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="district_id" class="{{ $labelClass }}">Kecamatan domisili</label>
                                    <select id="district_id" name="district_id"
                                        class="{{ $errors->has('district_id') ? $errorInputClass : $inputClass }}">
                                        <option value="">Pilih kecamatan</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}" @selected((string) old('district_id') === (string) $district->id)>
                                                {{ $district->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('district_id')
                                        <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </details>

                        <fieldset id="worker-fields" class="flex flex-col gap-5 border border-brand/25 p-4 sm:p-5"
                            @if (old('role', 'pelanggan') !== 'tukang') hidden @endif>
                            <legend class="px-2 text-sm font-semibold text-hijau-gelap">Data tukang</legend>

                            <div>
                                <span class="{{ $labelClass }}">Kecamatan layanan</span>
                                <p class="mb-3 text-sm text-neutral-600">Pilih minimal satu kecamatan tempat Anda melayani.
                                </p>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($districts as $district)
                                        <label
                                            class="flex cursor-pointer items-center gap-3 border border-brand/20 bg-transparent px-3 py-2.5 text-sm text-hijau-gelap">
                                            <input type="checkbox" name="districts[]" value="{{ $district->id }}"
                                                class="size-4 rounded border-brand/40 bg-transparent text-brand focus:ring-2 focus:ring-brand/20"
                                                @checked(in_array($district->id, $selectedDistricts))>
                                            <span>{{ $district->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('districts')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                                @error('districts.*')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="worker_type_id" class="{{ $labelClass }}">Jenis tukang</label>
                                    <select id="worker_type_id" name="worker_type_id"
                                        class="{{ $errors->has('worker_type_id') ? $errorInputClass : $inputClass }}">
                                        <option value="">Pilih jenis tukang</option>
                                        @foreach ($workerTypes as $workerType)
                                            <option value="{{ $workerType->id }}" @selected((string) old('worker_type_id') === (string) $workerType->id)>
                                                {{ $workerType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('worker_type_id')
                                        <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="experience_years" class="{{ $labelClass }}">Pengalaman (tahun)</label>
                                    <input type="number" id="experience_years" name="experience_years" min="0"
                                        value="{{ old('experience_years') }}"
                                        class="{{ $errors->has('experience_years') ? $errorInputClass : $inputClass }}">
                                    @error('experience_years')
                                        <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="description" class="{{ $labelClass }}">
                                    Deskripsi keahlian <span class="font-normal text-neutral-500">(opsional)</span>
                                </label>
                                <textarea id="description" name="description" rows="3"
                                    class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}" placeholder="Ceritakan keahlian Anda">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>
                        </fieldset>

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" data-previous-step
                                class="inline-flex items-center justify-center gap-2 border border-brand/30 px-4 py-3.5 text-sm font-semibold text-hijau-gelap transition hover:bg-brand/5 focus:outline-none focus:ring-4 focus:ring-brand/20">
                                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                                Kembali
                            </button>
                            <button type="submit"
                                class="group inline-flex items-center justify-center gap-2 bg-brand px-4 py-3.5 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/30">
                                Buat akun
                                <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1"
                                    aria-hidden="true"></i>
                            </button>
                        </div>
                    </section>
                </form>

                <p class="mt-8 text-center text-sm text-neutral-700">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                        class="font-bold text-hijau-gelap underline underline-offset-4 hover:text-brand">
                        Masuk
                    </a>
                </p>

                <p class="mt-10 border-t border-brand/20 pt-5 text-center text-xs leading-relaxed text-neutral-500">
                    Menghubungkan keahlian lokal dengan kebutuhan nyata.
                </p>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const registrationForm = document.querySelector('[data-registration-form]');
            const accountStep = document.querySelector('[data-registration-step="1"]');
            const profileStep = document.querySelector('[data-registration-step="2"]');
            const progressLabel = document.getElementById('registration-progress-label');
            const progressBar = document.getElementById('registration-progress-bar');
            const nextStepButton = document.querySelector('[data-next-step]');
            const previousStepButton = document.querySelector('[data-previous-step]');
            const roleInput = document.querySelector('[data-role-input]');
            const workerFields = document.getElementById('worker-fields');

            if (
                !registrationForm ||
                !accountStep ||
                !profileStep ||
                !progressLabel ||
                !progressBar ||
                !nextStepButton ||
                !previousStepButton ||
                !roleInput ||
                !workerFields
            ) {
                return;
            }

            const showStep = (step) => {
                const isAccountStep = step === 1;

                accountStep.hidden = !isAccountStep;
                profileStep.hidden = isAccountStep;
                progressLabel.textContent = `Langkah ${step} dari 2`;
                progressBar.style.width = isAccountStep ? '50%' : '100%';
                (isAccountStep ? accountStep : profileStep).querySelector('h2').focus();
            };

            registrationForm.addEventListener('submit', (event) => {
                if (profileStep.hidden) {
                    event.preventDefault();
                    nextStepButton.click();
                }
            });

            nextStepButton.addEventListener('click', () => {
                const invalidField = registrationForm.querySelector(
                    '[data-registration-step="1"] :invalid'
                );

                if (invalidField) {
                    invalidField.reportValidity();

                    return;
                }

                showStep(2);
            });

            previousStepButton.addEventListener('click', () => {
                showStep(1);
            });

            roleInput.addEventListener('change', () => {
                workerFields.hidden = roleInput.value !== 'tukang';
            });
        });
    </script>
@endpush
