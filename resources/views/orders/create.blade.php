@extends('layouts.app')

@section('title', 'Ajukan Pekerjaan ke '.$worker->user->name)

@php
    $inputClass = 'block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand';
    $errorInputClass = 'block w-full rounded-base border border-danger-subtle bg-danger-soft px-3 py-2.5 text-sm text-fg-danger-strong shadow-xs placeholder:text-fg-danger-strong focus:border-danger focus:ring-danger';
    $labelClass = 'mb-2.5 block text-sm font-medium text-heading';

    $workerPhotoUrl = $worker->user->photo
        ? (str_starts_with($worker->user->photo, 'demo/') ? asset('images/'.$worker->user->photo) : asset('storage/'.$worker->user->photo))
        : asset('images/demo/profiles/worker-01.jpg');

    $orderingForOthers = old('contact_name') !== null && old('contact_name') !== '';
@endphp

@section('content')
    <div class="mx-auto flex max-w-5xl flex-col gap-6">
        <nav aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center gap-1.5 text-sm font-medium text-body">
                <li><a href="{{ route('workers.index') }}" class="hover:text-fg-brand">Cari Tukang</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li><a href="{{ route('workers.show', $worker) }}" class="hover:text-fg-brand">{{ $worker->user->name }}</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li class="text-heading" aria-current="page">Ajukan Pekerjaan</li>
            </ol>
        </nav>

        <header class="flex flex-col gap-4 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:flex-row sm:items-center">
            <img src="{{ $workerPhotoUrl }}" alt="Foto {{ $worker->user->name }}" class="size-16 rounded-full border border-default object-cover">
            <div>
                <h1 class="text-xl font-semibold text-heading sm:text-2xl">Ajukan Pekerjaan ke {{ $worker->user->name }}</h1>
                <p class="text-sm text-body">
                    <span class="font-medium text-fg-brand">{{ $worker->workerType->name }}</span>
                    &middot; Melayani {{ $worker->districts->pluck('name')->join(', ') ?: '-' }}
                </p>
            </div>
        </header>

        @if ($errors->any())
            <div role="alert" class="flex items-start gap-3 rounded-base border border-danger-subtle bg-danger-soft p-4 text-sm text-fg-danger-strong">
                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                <div>
                    <p class="font-medium">Pengajuan belum terkirim. Periksa isian yang ditandai.</p>
                    <p class="mt-1">Pilih ulang kedua foto, karena browser tidak menyimpan file yang sudah dipilih sebelumnya.</p>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.store', $worker) }}" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf

            {{-- 1. Pekerjaan --}}
            <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                <h2 class="mb-1 text-lg font-semibold text-heading">1. Pekerjaan yang Dibutuhkan</h2>
                <p class="mb-5 text-sm text-body">Jelaskan sedetail mungkin agar tukang bisa memperkirakan biaya dan alat.</p>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="title" class="{{ $labelClass }}">Judul pekerjaan</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                            placeholder="{{ \App\Support\OrderDetailFields::categoryOf($worker->workerType) === 'kebun' ? 'Contoh: Pangkas 2 pohon mangga depan rumah' : 'Contoh: Perbaikan atap bocor di kamar belakang' }}"
                            class="{{ $errors->has('title') ? $errorInputClass : $inputClass }}">
                        @error('title')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Isian khusus jenis tukang, disimpan sebagai JSON di orders.details --}}
                    @foreach ($detailFields as $field)
                        @php
                            $fieldName = 'details['.$field['key'].']';
                            $fieldId = 'details-'.$field['key'];
                            $fieldError = 'details.'.$field['key'];
                            $oldValue = old('details.'.$field['key']);
                        @endphp

                        @if ($field['type'] === 'checkbox')
                            <div class="flex items-start gap-3 sm:col-span-2">
                                <input type="hidden" name="{{ $fieldName }}" value="0">
                                <input type="checkbox" id="{{ $fieldId }}" name="{{ $fieldName }}" value="1" @checked($oldValue)
                                    class="mt-0.5 size-4 rounded border-default-medium text-brand focus:ring-brand">
                                <label for="{{ $fieldId }}" class="text-sm">
                                    <span class="font-medium text-heading">{{ $field['label'] }}</span>
                                    @isset($field['help'])
                                        <span class="block text-body">{{ $field['help'] }}</span>
                                    @endisset
                                </label>
                            </div>
                        @elseif ($field['type'] === 'select')
                            <div>
                                <label for="{{ $fieldId }}" class="{{ $labelClass }}">{{ $field['label'] }}</label>
                                <select id="{{ $fieldId }}" name="{{ $fieldName }}" @required($field['required'])
                                    class="{{ $errors->has($fieldError) ? $errorInputClass : $inputClass }}">
                                    <option value="">Pilih {{ mb_strtolower($field['label']) }}</option>
                                    @foreach ($field['options'] as $optionValue => $optionLabel)
                                        <option value="{{ $optionValue }}" @selected($oldValue === $optionValue)>{{ $optionLabel }}</option>
                                    @endforeach
                                </select>
                                @error($fieldError)
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                            </div>
                        @else
                            <div>
                                <label for="{{ $fieldId }}" class="{{ $labelClass }}">{{ $field['label'] }} <span class="font-normal text-body">(opsional)</span></label>
                                <div class="relative">
                                    <input type="number" id="{{ $fieldId }}" name="{{ $fieldName }}" value="{{ $oldValue }}" min="0" max="100000"
                                        class="{{ $errors->has($fieldError) ? $errorInputClass : $inputClass }} pe-16">
                                    @isset($field['suffix'])
                                        <span class="pointer-events-none absolute inset-y-0 inset-e-3 flex items-center text-sm text-body">{{ $field['suffix'] }}</span>
                                    @endisset
                                </div>
                                @error($fieldError)
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                    @endforeach

                    <div class="sm:col-span-2">
                        <label for="description" class="{{ $labelClass }}">Deskripsi pekerjaan</label>
                        <textarea id="description" name="description" rows="5" required
                            placeholder="Apa masalahnya, sejak kapan, apa yang sudah dicoba, dan hasil yang Anda harapkan."
                            class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="scheduled_date" class="{{ $labelClass }}">Tanggal yang diinginkan <span class="font-normal text-body">(opsional)</span></label>
                        <input type="date" id="scheduled_date" name="scheduled_date" value="{{ old('scheduled_date') }}" min="{{ now()->toDateString() }}"
                            class="{{ $errors->has('scheduled_date') ? $errorInputClass : $inputClass }}">
                        @error('scheduled_date')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="price_reference_id" class="{{ $labelClass }}">Acuan harga <span class="font-normal text-body">(opsional)</span></label>
                        <select id="price_reference_id" name="price_reference_id"
                            class="{{ $errors->has('price_reference_id') ? $errorInputClass : $inputClass }}">
                            <option value="">Belum tahu / tanya tukang</option>
                            @foreach ($priceReferences as $priceReference)
                                <option value="{{ $priceReference->id }}" @selected((string) old('price_reference_id') === (string) $priceReference->id)>
                                    {{ $priceReference->name }}: {{ rupiah($priceReference->min_price) }} – {{ rupiah($priceReference->max_price) }} {{ $priceReference->unitLabel() }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-body">Patokan untuk negosiasi. Harga akhir disepakati bersama tukang.</p>
                        @error('price_reference_id')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- 2. Foto --}}
            <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                <h2 class="mb-1 text-lg font-semibold text-heading">2. Foto Kondisi</h2>
                <p class="mb-5 text-sm text-body">
                    Wajib dua foto: bagian yang dikerjakan dari dekat, dan lingkungan sekitarnya dari jauh.
                    Foto sekitar membantu tukang menilai akses, risiko, dan alat yang perlu dibawa. JPG, PNG, atau WEBP, maksimal 4 MB.
                </p>

                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ([
                        'photo_object' => ['label' => 'Foto objek pekerjaan (wajib)', 'example' => $examplePhotos['object'], 'hint' => 'Contoh: bagian yang rusak atau ingin dikerjakan, difoto dari dekat dan terang.'],
                        'photo_surroundings' => ['label' => 'Foto lingkungan sekitar (wajib)', 'example' => $examplePhotos['surroundings'], 'hint' => 'Contoh: difoto dari jauh, terlihat bangunan, pohon, kabel, atau jalan di sekitarnya.'],
                    ] as $photoName => $photo)
                        <div class="flex flex-col gap-3">
                            <x-photo-upload :name="$photoName" :label="$photo['label']" />

                            <figure class="flex items-center gap-3 rounded-base border border-default bg-neutral-primary p-3">
                                <img src="{{ asset('images/'.$photo['example']) }}" alt="Contoh {{ mb_strtolower($photo['label']) }}" loading="lazy"
                                    class="h-20 w-28 shrink-0 rounded-sm object-cover">
                                <figcaption class="text-xs text-body">
                                    <span class="mb-0.5 block font-semibold text-heading"><i class="fa-solid fa-lightbulb me-1 text-fg-warning" aria-hidden="true"></i>Foto contoh</span>
                                    {{ $photo['hint'] }}
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 3. Lokasi --}}
            <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                <h2 class="mb-1 text-lg font-semibold text-heading">3. Lokasi Pekerjaan</h2>
                <p class="mb-5 text-sm text-body">Terisi dari profil Anda. Ubah jika pekerjaan berada di alamat lain.</p>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="address" class="{{ $labelClass }}">Alamat lengkap</label>
                        <textarea id="address" name="address" rows="2" required
                            class="{{ $errors->has('address') ? $errorInputClass : $inputClass }}">{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="district_id" class="{{ $labelClass }}">Kecamatan</label>
                        <select id="district_id" name="district_id" class="{{ $errors->has('district_id') ? $errorInputClass : $inputClass }}">
                            <option value="">Pilih kecamatan</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->id }}" @selected((string) old('district_id', $customer->district_id) === (string) $district->id)>{{ $district->name }}</option>
                            @endforeach
                        </select>
                        @error('district_id')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-end">
                        <label class="inline-flex cursor-pointer items-center gap-3 pb-2.5">
                            <input type="checkbox" data-order-for-others @checked($orderingForOthers)
                                class="size-4 rounded border-default-medium text-brand focus:ring-brand">
                            <span class="text-sm font-medium text-heading">Saya memesankan untuk orang lain</span>
                        </label>
                    </div>

                    <div data-contact-fields class="{{ $orderingForOthers ? '' : 'hidden' }} grid gap-5 sm:col-span-2 sm:grid-cols-2">
                        <div>
                            <label for="contact_name" class="{{ $labelClass }}">Nama penerima di lokasi</label>
                            <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name') }}"
                                class="{{ $errors->has('contact_name') ? $errorInputClass : $inputClass }}">
                            @error('contact_name')
                                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="contact_phone" class="{{ $labelClass }}">No. telepon penerima</label>
                            <input type="tel" id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" placeholder="08xxxxxxxxxx"
                                class="{{ $errors->has('contact_phone') ? $errorInputClass : $inputClass }}">
                            @error('contact_phone')
                                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <x-location-picker
                            :latitude="$customer->latitude"
                            :longitude="$customer->longitude"
                            :bounds="$serviceBounds"
                            label="Titik lokasi pekerjaan (khusus Pekanbaru)"
                            help="Klik lokasi pekerjaan di peta atau geser penanda. Memudahkan tukang menemukan alamat dan menghitung jarak." />
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('workers.show', $worker) }}"
                    class="inline-flex items-center justify-center rounded-base border border-default-medium bg-neutral-secondary-medium px-5 py-3 text-sm font-medium text-heading hover:bg-neutral-tertiary-medium">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-5 py-3 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // "Saya memesankan untuk orang lain": tampilkan isian penerima; kosongkan lagi saat dimatikan.
        (() => {
            const toggle = document.querySelector('[data-order-for-others]');
            const fields = document.querySelector('[data-contact-fields]');

            toggle.addEventListener('change', () => {
                fields.classList.toggle('hidden', !toggle.checked);

                if (!toggle.checked) {
                    fields.querySelectorAll('input').forEach((input) => { input.value = ''; });
                }
            });
        })();
    </script>
@endpush
