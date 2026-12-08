@props([
    'name' => 'photo',
    'label' => 'Upload Foto',
    'accept' => 'image/png,image/jpeg,image/jpg,image/webp',
    'required' => false,
])

@php
    $id = 'photo-upload-' . \Illuminate\Support\Str::uuid();
@endphp

<div class="w-full">
    <label for="{{ $id }}" class="mb-2 block text-sm font-semibold text-hijau-gelap">
        {{ $label }}
    </label>

    <label for="{{ $id }}"
        tabindex="-1"
        class="flex min-h-52 w-full cursor-pointer flex-col items-center justify-center overflow-hidden border border-dashed border-brand/35 bg-white p-3 transition-colors hover:bg-brand/5"
        data-dropzone="{{ $id }}">
        <div id="{{ $id }}-preview" class="hidden w-full p-3">
            <img id="{{ $id }}-image" src="" alt="Preview foto"
                class="max-h-64 w-full object-contain">
            <p id="{{ $id }}-filename" class="mt-3 truncate text-center text-sm text-neutral-600">
            </p>
            <p class="mt-1 text-center text-xs text-brand">
                Klik untuk mengganti foto
            </p>
        </div>

        <div id="{{ $id }}-placeholder"
            class="flex min-h-40 w-full flex-col items-center justify-center gap-3 bg-brand/5 px-4 py-6 text-hijau-gelap">
            <div class="flex size-12 items-center justify-center">
                <i class="fa-solid fa-arrow-up-from-bracket text-2xl" aria-hidden="true"></i>
            </div>
            <p class="text-center text-sm font-semibold">Klik untuk memilih foto</p>
            <p class="text-center text-xs text-neutral-600">
                {{ strtoupper(str_replace(',', ', ', str_replace('image/', '', $accept))) }}
            </p>
        </div>

        <input id="{{ $id }}" type="file" name="{{ $name }}" accept="{{ $accept }}"
            class="sr-only" aria-describedby="{{ $id }}-error" @if ($required) required @endif>
    </label>

    <p id="{{ $id }}-error" data-file-error="{{ $name }}" role="alert" hidden
        class="mt-2 text-sm text-red-800">
        Foto ini wajib dipilih sebelum melanjutkan.
    </p>

    @error($name)
        <p data-file-server-error="{{ $name }}" class="mt-2 text-sm text-red-800">
            <i class="fa-solid fa-circle-exclamation mr-1"></i>
            {{ $message }}
        </p>
    @enderror

</div>

<script>
    (() => {
        const input = document.getElementById(@json($id));
        const dropzone = document.querySelector('[data-dropzone="{{ $id }}"]');
        const preview = document.getElementById(@json($id . '-preview'));
        const image = document.getElementById(@json($id . '-image'));
        const filename = document.getElementById(@json($id . '-filename'));
        const placeholder = document.getElementById(@json($id . '-placeholder'));

        if (!input || !dropzone) return;

        function showPreview(file) {
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                input.value = '';
                alert('File harus berupa gambar.');
                return;
            }

            const reader = new FileReader();

            reader.onload = function(event) {
                image.src = event.target.result;
                filename.textContent = file.name;

                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };

            reader.readAsDataURL(file);
        }

        input.addEventListener('change', function() {
            showPreview(this.files[0]);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, event => {
                event.preventDefault();
                dropzone.classList.add('ring-2', 'ring-brand');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, event => {
                event.preventDefault();
                dropzone.classList.remove('ring-2', 'ring-brand');
            });
        });

        dropzone.addEventListener('drop', event => {
            const files = event.dataTransfer.files;

            if (files.length) {
                input.files = files;
                input.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            }
        });
    })();
</script>
