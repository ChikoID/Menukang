{{--
    Form acuan harga bersama untuk halaman create dan edit.
    Variabel: $workerTypes, $priceReference (opsional, hanya saat edit).
--}}
@php
    $priceReference ??= null;

    $inputClass = 'block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand';
    $errorInputClass = 'block w-full rounded-base border border-danger-subtle bg-danger-soft px-3 py-2.5 text-sm text-fg-danger-strong shadow-xs placeholder:text-fg-danger-strong focus:border-danger focus:ring-danger';
    $labelClass = 'mb-2.5 block text-sm font-medium text-heading';
@endphp

<div class="max-w-3xl rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="worker_type_id" class="{{ $labelClass }}">Jenis Tukang</label>
            <select id="worker_type_id" name="worker_type_id"
                class="{{ $errors->has('worker_type_id') ? $errorInputClass : $inputClass }}" required>
                <option value="">Pilih jenis tukang</option>
                @foreach ($workerTypes as $workerType)
                    <option value="{{ $workerType->id }}"
                        @selected((string) old('worker_type_id', $priceReference?->worker_type_id) === (string) $workerType->id)>
                        {{ $workerType->name }}
                    </option>
                @endforeach
            </select>
            @error('worker_type_id')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="name" class="{{ $labelClass }}">Nama Pekerjaan</label>
            <input type="text" id="name" name="name" value="{{ old('name', $priceReference?->name) }}"
                class="{{ $errors->has('name') ? $errorInputClass : $inputClass }}" placeholder="Contoh: Potong rumput" required>
            @error('name')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="min_price" class="{{ $labelClass }}">Harga Minimum</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-body">Rp</span>
                <input type="number" id="min_price" name="min_price" min="0" step="1000"
                    value="{{ old('min_price', $priceReference?->min_price) }}"
                    class="{{ $errors->has('min_price') ? $errorInputClass : $inputClass }} ps-10" placeholder="50000" required>
            </div>
            @error('min_price')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="max_price" class="{{ $labelClass }}">Harga Maksimum</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-body">Rp</span>
                <input type="number" id="max_price" name="max_price" min="0" step="1000"
                    value="{{ old('max_price', $priceReference?->max_price) }}"
                    class="{{ $errors->has('max_price') ? $errorInputClass : $inputClass }} ps-10" placeholder="100000" required>
            </div>
            @error('max_price')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="unit" class="{{ $labelClass }}">Satuan Harga</label>
            <select id="unit" name="unit" class="{{ $errors->has('unit') ? $errorInputClass : $inputClass }}" required>
                <option value="">Pilih satuan</option>
                @foreach (\App\Models\PriceReference::UNITS as $unitValue => $unitLabel)
                    <option value="{{ $unitValue }}" @selected(old('unit', $priceReference?->unit) === $unitValue)>{{ $unitLabel }}</option>
                @endforeach
            </select>
            @error('unit')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col justify-end gap-3 pb-1">
            {{-- Hidden "0" first, so an unchecked box is still sent and old() keeps it unchecked. --}}
            <label class="inline-flex cursor-pointer items-center gap-3">
                <input type="hidden" name="includes_material" value="0">
                <input type="checkbox" name="includes_material" value="1" class="peer sr-only"
                    @checked(old('includes_material', $priceReference?->includes_material ?? false))>
                <span class="relative h-5 w-9 rounded-full bg-neutral-quaternary after:absolute after:start-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:transition-all peer-checked:bg-brand peer-checked:after:translate-x-full peer-focus:ring-4 peer-focus:ring-brand-medium rtl:peer-checked:after:-translate-x-full"></span>
                <span class="text-sm font-medium text-heading">Harga sudah termasuk material</span>
            </label>

            <label class="inline-flex cursor-pointer items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="peer sr-only"
                    @checked(old('is_active', $priceReference?->is_active ?? true))>
                <span class="relative h-5 w-9 rounded-full bg-neutral-quaternary after:absolute after:start-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:transition-all peer-checked:bg-brand peer-checked:after:translate-x-full peer-focus:ring-4 peer-focus:ring-brand-medium rtl:peer-checked:after:-translate-x-full"></span>
                <span class="text-sm font-medium text-heading">Tampilkan ke pengguna (aktif)</span>
            </label>
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="{{ $labelClass }}">Keterangan <span class="font-normal text-body">(opsional)</span></label>
            <textarea id="description" name="description" rows="4"
                placeholder="Contoh: harga belum termasuk biaya buang limbah pangkasan"
                class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}">{{ old('description', $priceReference?->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-2 border-t border-default pt-4">
        <a href="{{ route('admin.price-references.index') }}"
            class="inline-flex items-center rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium">
            Batal
        </a>
        <button type="submit"
            class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan
        </button>
    </div>
</div>
