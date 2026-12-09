{{--
    Kotak unggah foto dengan pratinjau dan seret-lepas (komponen Alpine `photoUpload`).
    Form lain bisa memicu event `photo-missing` pada input file untuk menampilkan pesan wajib diisi.
--}}
@props([
    'name' => 'photo',
    'label' => 'Upload Foto',
    'accept' => 'image/png,image/jpeg,image/jpg,image/webp',
    'required' => false,
])

@php
    $id = 'photo-upload-' . \Illuminate\Support\Str::uuid();
@endphp

<div class="w-full" x-data="photoUpload()" @photo-missing="showMissing()">
    <label for="{{ $id }}" class="mb-2 block text-sm font-semibold text-hijau-gelap">
        {{ $label }}
    </label>

    <label for="{{ $id }}" x-ref="dropzone" tabindex="-1"
        @dragenter.prevent="dragging = true" @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false" @drop.prevent="drop($event)"
        :class="{ 'ring-2 ring-brand': dragging }"
        class="flex min-h-52 w-full cursor-pointer flex-col items-center justify-center overflow-hidden border border-dashed border-brand/35 bg-transparent p-3 transition-colors hover:bg-brand/5">
        <div x-show="previewUrl" x-cloak class="w-full p-3">
            <img :src="previewUrl" alt="Preview foto" class="max-h-64 w-full object-contain">
            <p x-text="filename" class="mt-3 truncate text-center text-sm text-neutral-600"></p>
            <p class="mt-1 text-center text-xs text-brand">
                Klik untuk mengganti foto
            </p>
        </div>

        <div x-show="! previewUrl"
            class="flex min-h-40 w-full flex-col items-center justify-center gap-3 bg-brand/5 px-4 py-6 text-hijau-gelap">
            <div class="flex size-12 items-center justify-center">
                <i class="fa-solid fa-arrow-up-from-bracket text-2xl" aria-hidden="true"></i>
            </div>
            <p class="text-center text-sm font-semibold">Klik untuk memilih foto</p>
            <p class="text-center text-xs text-neutral-600">
                {{ strtoupper(str_replace(',', ', ', str_replace('image/', '', $accept))) }}
            </p>
        </div>

        <input id="{{ $id }}" x-ref="input" type="file" name="{{ $name }}" accept="{{ $accept }}"
            @change="pick($event.target.files[0])"
            class="sr-only" aria-describedby="{{ $id }}-error" @if ($required) required @endif>
    </label>

    <p id="{{ $id }}-error" role="alert" x-show="clientError" x-text="clientError" x-cloak
        class="mt-2 text-sm text-red-800"></p>

    @error($name)
        <p x-show="serverErrorVisible" class="mt-2 text-sm text-red-800">
            <i class="fa-solid fa-circle-exclamation mr-1" aria-hidden="true"></i>
            {{ $message }}
        </p>
    @enderror
</div>
