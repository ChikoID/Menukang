@php
    $inputClass = 'ui-input';
    $errorInputClass = 'ui-input ui-input-error';
    $labelClass = 'ui-label';
@endphp

<div class="max-w-3xl border border-brand/20 bg-white/50 p-5 sm:p-6">
    <div class="grid gap-5">
        <div>
            <label for="title" class="{{ $labelClass }}">Judul Portofolio</label>
            <input type="text" id="title" name="title" value="{{ old('title', $portfolio?->title) }}"
                class="{{ $errors->has('title') ? $errorInputClass : $inputClass }}" maxlength="255"
                placeholder="Contoh: Renovasi rumah" required>
            @error('title')
                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="{{ $labelClass }}">Keterangan <span class="font-normal text-neutral-600">(opsional)</span></label>
            <textarea id="description" name="description" rows="4" maxlength="5000"
                class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}"
                placeholder="Ceritakan pekerjaan yang dilakukan">{{ old('description', $portfolio?->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
            @enderror
        </div>

        @if ($portfolio?->photo)
            @php
                $currentPhotoUrl = photo_url($portfolio->photo);
            @endphp
            <div class="flex flex-col gap-2">
                <span class="{{ $labelClass }}">Foto saat ini</span>
                <img src="{{ $currentPhotoUrl }}" alt="{{ $portfolio->title }}"
                    class="max-h-72 w-fit border border-brand/20 object-contain">
            </div>
        @endif

        <div>
            <x-photo-upload name="photo" label="Foto Portofolio Baru" :required="$portfolio === null" />
            <p class="mt-2 text-xs text-neutral-600">
                Format JPG, PNG, atau WebP. Maksimum 5 MB.
                {{ $portfolio === null ? 'Foto wajib.' : 'Kosongkan jika tidak ingin mengganti foto.' }}
            </p>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-2 border-t border-brand/20 pt-4">
        <a href="{{ route('tukang.portfolios.index') }}"
            class="ui-btn ui-btn-outline">
            Batal
        </a>
        <button type="submit"
            class="ui-btn ui-btn-primary">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan karya
        </button>
    </div>
</div>
