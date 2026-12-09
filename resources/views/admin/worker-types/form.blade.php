{{--
    Form jenis tukang bersama untuk halaman create dan edit.
    Variabel: $workerType (opsional, hanya saat edit).
--}}
@php
    $workerType ??= null;

    $inputClass = 'ui-input';
    $errorInputClass = 'ui-input ui-input-error';
    $labelClass = 'ui-label';
@endphp

<div class="max-w-2xl border border-brand/20 bg-white/50 p-5 sm:p-6">
    <div class="flex flex-col gap-5">
        <div>
            <label for="name" class="{{ $labelClass }}">Nama Jenis Tukang</label>
            <input type="text" id="name" name="name" value="{{ old('name', $workerType?->name) }}"
                class="{{ $errors->has('name') ? $errorInputClass : $inputClass }}" placeholder="Contoh: Tukang Listrik" required>
            @error('name')
                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="{{ $labelClass }}">Deskripsi <span class="font-normal text-neutral-600">(opsional)</span></label>
            <textarea id="description" name="description" rows="4" placeholder="Jelaskan jenis pekerjaan yang dilayani"
                class="{{ $errors->has('description') ? $errorInputClass : $inputClass }}">{{ old('description', $workerType?->description) }}</textarea>
            @error('description')
                <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-2 border-t border-brand/20 pt-4">
        <a href="{{ route('admin.worker-types.index') }}"
            class="ui-btn ui-btn-outline">
            Batal
        </a>
        <button type="submit"
            class="ui-btn ui-btn-primary">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan
        </button>
    </div>
</div>
