@php
    $inputClass = 'block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand';
    $errorInputClass = 'block w-full rounded-base border border-danger-subtle bg-danger-soft px-3 py-2.5 text-sm text-fg-danger-strong shadow-xs placeholder:text-fg-danger-strong focus:border-danger focus:ring-danger';
    $labelClass = 'mb-2.5 block text-sm font-medium text-heading';
@endphp

<div class="max-w-3xl rounded-base border border-default bg-neutral-primary-soft p-4 shadow-xs sm:p-6">
    <div class="grid gap-5">
        <div>
            <label for="title" class="{{ $labelClass }}">Judul Portofolio</label>
            <input type="text" id="title" name="title" value="{{ old('title', $portfolio?->title) }}"
                class="{{ $errors->has('title') ? $errorInputClass : $inputClass }}" maxlength="255"
                placeholder="Contoh: Renovasi rumah" required>
            @error('title')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="{{ $labelClass }}">Keterangan <span class="font-normal text-body">(opsional)</span></label>
            <textarea id="description" name="description" rows="4" maxlength="5000"
                class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}"
                placeholder="Ceritakan pekerjaan yang dilakukan">{{ old('description', $portfolio?->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
            @enderror
        </div>

        @if ($portfolio?->photo)
            @php
                $currentPhotoUrl = str_starts_with($portfolio->photo, 'demo/')
                    ? asset('images/' . $portfolio->photo)
                    : asset('storage/' . $portfolio->photo);
            @endphp
            <div class="flex flex-col gap-2">
                <span class="{{ $labelClass }}">Foto saat ini</span>
                <img src="{{ $currentPhotoUrl }}" alt="{{ $portfolio->title }}"
                    class="max-h-72 w-fit rounded-base border border-default object-contain">
            </div>
        @endif

        <div>
            <x-photo-upload name="photo" label="Foto Portofolio Baru" :required="$portfolio === null" />
            <p class="mt-2 text-xs text-body">
                Format JPG, PNG, atau WebP. Maksimum 5 MB.
                {{ $portfolio === null ? 'Foto wajib.' : 'Kosongkan jika tidak ingin mengganti foto.' }}
            </p>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-2 border-t border-default pt-4">
        <a href="{{ route('tukang.portfolios.index') }}"
            class="inline-flex items-center rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2.5 text-sm font-medium text-heading shadow-xs hover:bg-neutral-tertiary-medium">
            Batal
        </a>
        <button type="submit"
            class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2.5 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan
        </button>
    </div>
</div>
