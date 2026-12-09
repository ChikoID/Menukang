@extends('layouts.app')

@section('title', 'Ajukan Pekerjaan ke ' . $worker->user->name)
@section('main-class', 'flex-1 bg-krem')
@include('partials.public-navbar-sections')

@php
    $inputClass =
        'block min-h-12 w-full border border-brand/25 bg-white px-4 py-3 text-base text-hijau-gelap placeholder:text-neutral-500 transition focus:border-brand focus:outline-none focus:ring-4 focus:ring-brand/10';
    $errorInputClass =
        'block min-h-12 w-full border border-red-700/60 bg-red-500/5 px-4 py-3 text-base text-hijau-gelap placeholder:text-red-800 transition focus:border-red-700 focus:outline-none focus:ring-4 focus:ring-red-700/10';
    $labelClass = 'mb-2 block text-sm font-semibold text-hijau-gelap';

    $workerPhotoUrl = photo_url($worker->user->photo) ?? asset('images/demo/profiles/worker-01.jpg');
    $orderingForOthers = old('contact_name') !== null && old('contact_name') !== '';
    $jobTypeField = collect($detailFields)->firstWhere('key', 'job_type');
    $detailFieldsHaveErrors = collect($detailFields)->contains(
        fn(array $field): bool => $errors->has('details.' . $field['key']),
    );
    $stepHasErrors = [
        1 => $errors->hasAny(['title', 'description', 'price_reference_id']) || $detailFieldsHaveErrors,
        2 => $errors->hasAny(['photo_object', 'photo_surroundings']),
        3 => $errors->hasAny([
            'address',
            'district_id',
            'latitude',
            'longitude',
            'contact_name',
            'contact_phone',
            'scheduled_date',
        ]),
        4 => false,
    ];
    $activeStep = array_search(true, $stepHasErrors, true) ?: 1;
@endphp

@section('content')
    <div class="order-page mx-auto flex max-w-7xl flex-col gap-8 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <header class="flex flex-col gap-5">
            <nav aria-label="Breadcrumb">
                <ol
                    class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                    <li><a href="{{ route('workers.index') }}" class="transition hover:text-brand">Mulai rencanamu</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Pengajuan pekerjaan</li>
                </ol>
            </nav>

            <div class="flex items-center gap-4">
                <img src="{{ $workerPhotoUrl }}" alt="Foto {{ $worker->user->name }}"
                    class="size-14 shrink-0 border border-brand/20 object-cover">
                <div>
                    <h1 class="font-raleway text-3xl font-bold leading-tight text-hijau-gelap sm:text-4xl">
                        Ceritakan kebutuhanmu.
                    </h1>
                    <p class="mt-2 text-sm text-neutral-600">
                        Ditujukan kepada <span class="font-semibold text-hijau-gelap">{{ $worker->user->name }}</span>
                        · {{ $worker->workerType->name }}
                    </p>
                </div>
            </div>

            <ol class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4" aria-label="Langkah pengajuan" data-step-indicators>
                @foreach ([1 => 'Informasi', 2 => 'Foto pekerjaan', 3 => 'Lokasi & jadwal', 4 => 'Tinjau'] as $step => $label)
                    <li data-step-indicator="{{ $step }}"
                        @if ($activeStep === $step) aria-current="step" @endif>
                        <span data-step-bar class="mb-2 block h-1 bg-brand/20"></span>
                        <span class="text-sm text-neutral-500">
                            <span class="font-semibold text-hijau-gelap">{{ $step }}</span>
                            <span data-step-label>{{ $label }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>
        </header>

        @if ($errors->any())
            <div role="alert" class="border border-red-700/25 bg-red-500/5 p-4 text-sm text-red-800">
                <p class="font-semibold">Pengajuan belum terkirim. Periksa isian pada langkah yang ditandai.</p>
                <p class="mt-1">Pilih ulang foto jika browser menghapus file yang sudah dipilih.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store', $worker) }}" enctype="multipart/form-data"
            class="flex flex-col gap-6" data-order-stepper data-initial-step="{{ $activeStep }}" novalidate>
            @csrf

            <section id="order-step-1" data-order-step="1" @if ($activeStep !== 1) hidden @endif
                class="order-panel flex flex-col gap-6 border border-brand/20 bg-white/50 p-5 sm:p-8">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">01 / Detail pekerjaan</p>
                    <h2 class="font-raleway text-2xl font-bold text-hijau-gelap">Apa yang perlu dikerjakan?</h2>
                </div>

                <div class="flex flex-col gap-5">
                    <div>
                        <label for="title" class="{{ $labelClass }}">Judul pekerjaan</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                            maxlength="255"
                            placeholder="{{ \App\Support\OrderDetailFields::categoryOf($worker->workerType) === 'kebun' ? 'Contoh: Rapikan taman depan rumah' : 'Contoh: Renovasi teras rumah' }}"
                            class="{{ $errors->has('title') ? $errorInputClass : $inputClass }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($jobTypeField)
                        @php
                            $jobTypeError = 'details.job_type';
                            $oldJobType = old('details.job_type');
                        @endphp
                        <div>
                            <label for="details-job_type" class="{{ $labelClass }}">{{ $jobTypeField['label'] }}</label>
                            <select id="details-job_type" name="details[job_type]" @required($jobTypeField['required'])
                                class="{{ $errors->has($jobTypeError) ? $errorInputClass : $inputClass }}">
                                <option value="">Pilih {{ mb_strtolower($jobTypeField['label']) }}</option>
                                @foreach ($jobTypeField['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected($oldJobType === $optionValue)>{{ $optionLabel }}
                                    </option>
                                @endforeach
                            </select>
                            @error($jobTypeError)
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div>
                        <label for="description" class="{{ $labelClass }}">Deskripsi kebutuhan</label>
                        <textarea id="description" name="description" rows="4" required maxlength="5000"
                            placeholder="Ceritakan kondisi, bagian yang perlu dikerjakan, dan hasil yang kamu harapkan."
                            class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    @foreach ($detailFields as $field)
                        @continue($field['key'] === 'job_type')
                        @php
                            $fieldName = 'details[' . $field['key'] . ']';
                            $fieldId = 'details-' . $field['key'];
                            $fieldError = 'details.' . $field['key'];
                            $oldValue = old('details.' . $field['key']);
                        @endphp

                        @if ($field['type'] === 'checkbox')
                            <div>
                                <input type="hidden" name="{{ $fieldName }}" value="0">
                                <label for="{{ $fieldId }}"
                                    class="flex min-h-12 cursor-pointer items-start gap-3 border border-brand/20 bg-white px-4 py-3 transition hover:border-brand/50 has-checked:bg-brand/5">
                                    <input type="checkbox" id="{{ $fieldId }}" name="{{ $fieldName }}"
                                        value="1" @checked($oldValue)
                                        class="mt-1 size-4 shrink-0 accent-brand">
                                    <span>
                                        <span
                                            class="block text-sm font-semibold text-hijau-gelap">{{ $field['label'] }}</span>
                                        @isset($field['help'])
                                            <span class="mt-1 block text-sm text-neutral-600">{{ $field['help'] }}</span>
                                        @endisset
                                    </span>
                                </label>
                                @error($fieldError)
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>
                        @elseif ($field['type'] === 'select')
                            <div>
                                <label for="{{ $fieldId }}"
                                    class="{{ $labelClass }}">{{ $field['label'] }}</label>
                                <select id="{{ $fieldId }}" name="{{ $fieldName }}" @required($field['required'])
                                    class="{{ $errors->has($fieldError) ? $errorInputClass : $inputClass }}">
                                    <option value="">Pilih {{ mb_strtolower($field['label']) }}</option>
                                    @foreach ($field['options'] as $optionValue => $optionLabel)
                                        <option value="{{ $optionValue }}" @selected($oldValue === $optionValue)>
                                            {{ $optionLabel }}</option>
                                    @endforeach
                                </select>
                                @error($fieldError)
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>
                        @else
                            <div>
                                <label for="{{ $fieldId }}" class="{{ $labelClass }}">
                                    {{ $field['label'] }}
                                    @unless ($field['required'])
                                        <span class="font-normal text-neutral-500">(opsional)</span>
                                    @endunless
                                </label>
                                <div class="relative">
                                    <input type="number" id="{{ $fieldId }}" name="{{ $fieldName }}"
                                        value="{{ $oldValue }}" min="0" max="100000" @required($field['required'])
                                        class="{{ $errors->has($fieldError) ? $errorInputClass : $inputClass }} pe-20">
                                    @isset($field['suffix'])
                                        <span
                                            class="pointer-events-none absolute inset-y-0 inset-e-4 flex items-center text-sm text-neutral-500">
                                            {{ $field['suffix'] }}
                                        </span>
                                    @endisset
                                </div>
                                @error($fieldError)
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                    @endforeach

                    <div>
                        <label for="price_reference_id" class="{{ $labelClass }}">
                            Acuan harga <span class="font-normal text-neutral-500">(opsional)</span>
                        </label>
                        <select id="price_reference_id" name="price_reference_id"
                            class="{{ $errors->has('price_reference_id') ? $errorInputClass : $inputClass }}">
                            <option value="">Belum tahu / diskusikan dengan tukang</option>
                            @foreach ($priceReferences as $priceReference)
                                <option value="{{ $priceReference->id }}" @selected((string) old('price_reference_id') === (string) $priceReference->id)>
                                    {{ $priceReference->name }}: {{ rupiah($priceReference->min_price) }} –
                                    {{ rupiah($priceReference->max_price) }}
                                    {{ $priceReference->unitLabel() }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm text-neutral-600">Harga akhir tetap dibicarakan dan disepakati bersama.</p>
                        @error('price_reference_id')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end border-t border-brand/15 pt-5">
                    <button type="button" data-step-next
                        class="inline-flex min-h-12 items-center justify-center gap-4 bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Lanjutkan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </section>

            <section id="order-step-2" data-order-step="2" @if ($activeStep !== 2) hidden @endif
                class="order-panel flex flex-col gap-6 border border-brand/20 bg-white/50 p-5 sm:p-8">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">02 / Perlihatkan kondisinya
                    </p>
                    <h2 class="font-raleway text-2xl font-bold text-hijau-gelap">Bantu tukang memahami lokasi.</h2>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                        Unggah foto objek pekerjaan dan lingkungan sekitarnya. Maksimal 4 MB per foto, format JPG, PNG, atau
                        WebP.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <x-photo-upload name="photo_object" label="Foto objek pekerjaan *" :required="true" />
                    <x-photo-upload name="photo_surroundings" label="Foto lingkungan sekitar *" :required="true" />
                </div>

                <div class="flex flex-col-reverse justify-between gap-3 border-t border-brand/15 pt-5 sm:flex-row">
                    <button type="button" data-step-back
                        class="inline-flex min-h-12 items-center justify-center border border-brand/30 px-6 py-3 text-sm font-semibold text-hijau-gelap transition hover:bg-brand/5 focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Kembali
                    </button>
                    <button type="button" data-step-next
                        class="inline-flex min-h-12 items-center justify-center gap-4 bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Lanjutkan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </section>

            <section id="order-step-3" data-order-step="3" @if ($activeStep !== 3) hidden @endif
                class="order-panel flex flex-col gap-6 border border-brand/20 bg-white/50 p-5 sm:p-8">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">03 / Di mana dan kapan?</p>
                    <h2 class="font-raleway text-2xl font-bold text-hijau-gelap">Tentukan lokasi pekerjaan.</h2>
                </div>

                <div class="flex flex-col gap-5">
                    <div>
                        <label for="address" class="{{ $labelClass }}">Alamat lengkap</label>
                        <textarea id="address" name="address" rows="3" required maxlength="1000"
                            placeholder="Jalan, nomor rumah, dan patokan"
                            class="{{ $errors->has('address') ? $errorInputClass : $inputClass }}">{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="district_id" class="{{ $labelClass }}">Kecamatan</label>
                        <select id="district_id" name="district_id"
                            class="{{ $errors->has('district_id') ? $errorInputClass : $inputClass }}">
                            <option value="">Pilih kecamatan</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}" @selected((string) old('district_id', $customer->district_id) === (string) $district->id)>
                                    {{ $district->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('district_id')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="scheduled_date" class="{{ $labelClass }}">
                            Tanggal yang diharapkan <span class="font-normal text-neutral-500">(opsional)</span>
                        </label>
                        <input type="date" id="scheduled_date" name="scheduled_date"
                            value="{{ old('scheduled_date') }}" min="{{ now()->toDateString() }}"
                            class="{{ $errors->has('scheduled_date') ? $errorInputClass : $inputClass }}">
                        @error('scheduled_date')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 border-s-4 border-brand/40 bg-brand/5 px-4 py-3 text-sm text-neutral-600">
                            Jadwal final dibicarakan dan disepakati bersama tukang.
                        </p>
                    </div>

                    <div>
                        <label
                            class="flex min-h-12 cursor-pointer items-center gap-3 border border-brand/20 bg-white px-4 py-3 transition hover:border-brand/50 has-checked:bg-brand/5">
                            <input type="checkbox" data-order-for-others @checked($orderingForOthers)
                                class="size-4 shrink-0 accent-brand">
                            <span class="text-sm font-semibold text-hijau-gelap">Saya memesankan untuk orang lain</span>
                        </label>
                    </div>

                    <div data-contact-fields @if (!$orderingForOthers) hidden @endif
                        class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="contact_name" class="{{ $labelClass }}">Nama penerima di lokasi</label>
                            <input type="text" id="contact_name" name="contact_name"
                                value="{{ old('contact_name') }}" maxlength="255"
                                class="{{ $errors->has('contact_name') ? $errorInputClass : $inputClass }}">
                            @error('contact_name')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="contact_phone" class="{{ $labelClass }}">Nomor telepon penerima</label>
                            <input type="tel" id="contact_phone" name="contact_phone"
                                value="{{ old('contact_phone') }}" maxlength="20" placeholder="08xxxxxxxxxx"
                                class="{{ $errors->has('contact_phone') ? $errorInputClass : $inputClass }}">
                            @error('contact_phone')
                                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <details class="border border-brand/20 bg-white/50 p-4">
                        <summary class="cursor-pointer font-semibold text-hijau-gelap marker:text-brand">
                            Tandai lokasi tepat di peta <span class="font-normal text-neutral-500">(opsional)</span>
                        </summary>
                        <div class="mt-4">
                            <x-location-picker :latitude="$customer->latitude" :longitude="$customer->longitude" :bounds="$serviceBounds"
                                label="Titik lokasi pekerjaan"
                                help="Pilih titik di peta agar tukang lebih mudah menemukan alamat." />
                        </div>
                    </details>
                </div>

                <div class="flex flex-col-reverse justify-between gap-3 border-t border-brand/15 pt-5 sm:flex-row">
                    <button type="button" data-step-back
                        class="inline-flex min-h-12 items-center justify-center border border-brand/30 px-6 py-3 text-sm font-semibold text-hijau-gelap transition hover:bg-brand/5 focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Kembali
                    </button>
                    <button type="button" data-step-next
                        class="inline-flex min-h-12 items-center justify-center gap-4 bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Lanjutkan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </section>

            <section id="order-step-4" data-order-step="4" @if ($activeStep !== 4) hidden @endif
                class="order-panel flex flex-col gap-6 border border-brand/20 bg-white/50 p-5 sm:p-8">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">04 / Pastikan sudah sesuai</p>
                    <h2 class="font-raleway text-2xl font-bold text-hijau-gelap">Tinjau pengajuanmu.</h2>
                </div>

                <div class="border-b border-brand/15 pb-5">
                    <h3 data-review-title class="font-raleway text-xl font-bold text-hijau-gelap">Judul pekerjaan</h3>
                    <p data-review-description class="mt-2 whitespace-pre-line text-sm leading-relaxed text-neutral-600">
                    </p>
                    <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                        @foreach ($detailFields as $field)
                            <div data-review-detail="{{ $field['key'] }}" data-unit="{{ $field['suffix'] ?? '' }}">
                                <dt class="text-neutral-500">{{ $field['label'] }}</dt>
                                <dd data-review-value class="font-semibold text-hijau-gelap">-</dd>
                            </div>
                        @endforeach
                        <div>
                            <dt class="text-neutral-500">Acuan harga</dt>
                            <dd data-review-price class="font-semibold text-hijau-gelap">-</dd>
                        </div>
                    </dl>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach (['photo_object' => 'Foto objek pekerjaan', 'photo_surroundings' => 'Foto lingkungan sekitar'] as $photoName => $photoLabel)
                        <figure class="border border-brand/20 p-3">
                            <img data-review-photo="{{ $photoName }}" alt="{{ $photoLabel }}"
                                class="hidden aspect-4/3 w-full object-cover">
                            <figcaption class="mt-2 text-sm font-semibold text-hijau-gelap">{{ $photoLabel }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                <dl class="grid gap-4 border-y border-brand/15 py-5 text-sm sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="text-neutral-500">Alamat</dt>
                        <dd data-review-address class="mt-1 whitespace-pre-line font-semibold text-hijau-gelap">-</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Kecamatan</dt>
                        <dd data-review-district class="mt-1 font-semibold text-hijau-gelap">-</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Tanggal yang diharapkan</dt>
                        <dd data-review-date class="mt-1 font-semibold text-hijau-gelap">-</dd>
                    </div>
                    <div data-review-contact-wrap class="hidden sm:col-span-2">
                        <dt class="text-neutral-500">Penerima di lokasi</dt>
                        <dd data-review-contact class="mt-1 font-semibold text-hijau-gelap">-</dd>
                    </div>
                </dl>

                <p class="text-sm leading-relaxed text-neutral-600">
                    Pengajuan ini belum menentukan harga final. Tukang akan meninjau kebutuhan dan memberikan penawaran.
                </p>

                <div class="flex flex-col-reverse justify-between gap-3 border-t border-brand/15 pt-5 sm:flex-row">
                    <button type="button" data-step-back
                        class="inline-flex min-h-12 items-center justify-center border border-brand/30 px-6 py-3 text-sm font-semibold text-hijau-gelap transition hover:bg-brand/5 focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Kembali
                    </button>
                    <button type="submit"
                        class="inline-flex min-h-12 items-center justify-center gap-4 bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-medium focus:outline-none focus:ring-4 focus:ring-brand/20">
                        Kirim Pengajuan <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </section>
        </form>

        <noscript>
            <p class="border border-amber-700/30 bg-amber-100 p-4 text-sm text-amber-900">
                Aktifkan JavaScript untuk melanjutkan pengajuan bertahap ini.
            </p>
        </noscript>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.querySelector('[data-order-stepper]');

            if (!form) {
                return;
            }

            const steps = [...form.querySelectorAll('[data-order-step]')];
            const indicators = [...document.querySelectorAll('[data-step-indicator]')];
            const contactToggle = form.querySelector('[data-order-for-others]');
            const contactFields = form.querySelector('[data-contact-fields]');
            let currentStep = Number(form.dataset.initialStep) || 1;
            const previewUrls = new Map();

            function setStep(step, shouldScroll = true) {
                currentStep = step;

                steps.forEach((panel) => {
                    panel.hidden = Number(panel.dataset.orderStep) !== step;
                });

                indicators.forEach((indicator) => {
                    const indicatorStep = Number(indicator.dataset.stepIndicator);
                    const active = indicatorStep === step;
                    const complete = indicatorStep < step;
                    const bar = indicator.querySelector('[data-step-bar]');
                    const label = indicator.querySelector('[data-step-label]');

                    indicator.toggleAttribute('aria-current', active);
                    indicator.classList.toggle('text-brand', active || complete);
                    bar.classList.toggle('bg-brand', active || complete);
                    bar.classList.toggle('bg-brand/20', !active && !complete);
                    label.classList.toggle('font-semibold', active || complete);
                    label.classList.toggle('text-hijau-gelap', active || complete);
                });

                if (step === 4) {
                    updateReview();
                }

                if (shouldScroll) {
                    form.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }

            function invalidControl(panel) {
                return [...panel.querySelectorAll('input, select, textarea')]
                    .find((control) => !control.disabled && !control.checkValidity());
            }

            function focusInvalid(control) {
                if (control.type === 'file') {
                    const error = form.querySelector(`[data-file-error="${control.name}"]`);
                    const dropzone = form.querySelector(`[data-dropzone="${control.id}"]`);

                    if (error) {
                        error.hidden = false;
                    }

                    dropzone?.focus();
                    return;
                }

                control.reportValidity();
            }

            function validateStep(panel) {
                const invalid = invalidControl(panel);

                if (!invalid) {
                    return true;
                }

                focusInvalid(invalid);
                return false;
            }

            function setReviewText(selector, value) {
                const element = form.querySelector(selector);

                if (element) {
                    element.textContent = value || '-';
                }
            }

            function updateReview() {
                setReviewText('[data-review-title]', form.elements.title.value.trim() || 'Judul pekerjaan');
                setReviewText('[data-review-description]', form.elements.description.value.trim());
                setReviewText('[data-review-address]', form.elements.address.value.trim());

                const district = form.elements.district_id;
                setReviewText('[data-review-district]', district.value ? district.selectedOptions[0].textContent
                .trim() : 'Belum dipilih');

                const date = form.elements.scheduled_date.value;
                setReviewText('[data-review-date]', date ?
                    new Intl.DateTimeFormat('id-ID', {
                        dateStyle: 'long',
                        timeZone: 'UTC'
                    }).format(new Date(`${date}T00:00:00Z`)) :
                    'Belum ditentukan');

                const price = form.elements.price_reference_id;
                setReviewText('[data-review-price]', price.value ? price.selectedOptions[0].textContent.trim() :
                    'Belum dipilih');

                form.querySelectorAll('[data-review-detail]').forEach((row) => {
                    const key = row.dataset.reviewDetail;
                    const input = form.querySelector(`[name="details[${key}]"]`);
                    let value = '';

                    if (input) {
                        if (input.type === 'checkbox') {
                            value = input.checked ? 'Ya' : 'Tidak';
                        } else if (input.tagName === 'SELECT') {
                            value = input.value ? input.selectedOptions[0].textContent.trim() : '';
                        } else {
                            value = input.value ?
                                `${input.value}${row.dataset.unit ? ` ${row.dataset.unit}` : ''}` : '';
                        }
                    }

                    row.querySelector('[data-review-value]').textContent = value || 'Belum diisi';
                });

                const contactName = form.elements.contact_name?.value.trim();
                const contactPhone = form.elements.contact_phone?.value.trim();
                const contactWrap = form.querySelector('[data-review-contact-wrap]');
                contactWrap.classList.toggle('hidden', !contactName);
                setReviewText('[data-review-contact]', contactName ?
                    `${contactName}${contactPhone ? ` · ${contactPhone}` : ''}` : '');

                ['photo_object', 'photo_surroundings'].forEach((name) => {
                    const input = form.querySelector(`[name="${name}"]`);
                    const image = form.querySelector(`[data-review-photo="${name}"]`);
                    const file = input.files?.[0];

                    if (previewUrls.has(name)) {
                        URL.revokeObjectURL(previewUrls.get(name));
                        previewUrls.delete(name);
                    }

                    if (file) {
                        const url = URL.createObjectURL(file);
                        previewUrls.set(name, url);
                        image.src = url;
                        image.classList.remove('hidden');
                    } else {
                        image.removeAttribute('src');
                        image.classList.add('hidden');
                    }
                });
            }

            form.querySelectorAll('[data-step-next]').forEach((button) => {
                button.addEventListener('click', () => {
                    const panel = steps.find((step) => Number(step.dataset.orderStep) === currentStep);

                    if (validateStep(panel)) {
                        setStep(Math.min(currentStep + 1, steps.length));
                    }
                });
            });

            form.querySelectorAll('[data-step-back]').forEach((button) => {
                button.addEventListener('click', () => setStep(Math.max(currentStep - 1, 1)));
            });

            form.addEventListener('submit', (event) => {
                for (const panel of steps) {
                    const invalid = invalidControl(panel);

                    if (invalid) {
                        event.preventDefault();
                        setStep(Number(panel.dataset.orderStep));
                        focusInvalid(invalid);
                        return;
                    }
                }
            });

            form.querySelectorAll('input[type="file"]').forEach((input) => {
                input.addEventListener('change', () => {
                    const error = form.querySelector(`[data-file-error="${input.name}"]`);
                    const serverError = form.querySelector(`[data-file-server-error="${input.name}"]`);

                    if (error && input.files.length > 0) {
                        error.hidden = true;
                    }

                    if (serverError && input.files.length > 0) {
                        serverError.hidden = true;
                    }
                });
            });

            if (contactToggle && contactFields) {
                contactToggle.addEventListener('change', () => {
                    contactFields.hidden = !contactToggle.checked;

                    if (!contactToggle.checked) {
                        contactFields.querySelectorAll('input').forEach((input) => {
                            input.value = '';
                        });
                    }
                });
            }

            setStep(currentStep, false);
        })();
    </script>
@endpush
