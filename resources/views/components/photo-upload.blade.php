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
    <label for="{{ $id }}" class="block mb-2 text-sm font-medium text-heading">
        {{ $label }}
    </label>

    <label for="{{ $id }}"
        class="flex flex-col items-center justify-center w-full min-h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium transition-colors overflow-hidden"
        data-dropzone="{{ $id }}">
        <div id="{{ $id }}-preview" class="hidden w-full p-3">
            <img id="{{ $id }}-image" src="" alt="Preview foto"
                class="w-full max-h-64 object-contain rounded-base">
            <p id="{{ $id }}-filename" class="mt-3 text-sm text-center text-body truncate">
            </p>
            <p class="mt-1 text-xs text-center text-fg-brand">
                Klik untuk mengganti foto
            </p>
        </div>

        <div id="{{ $id }}-placeholder"
            class="flex flex-col items-center justify-center text-body pt-5 pb-6 px-4">

            <div class="flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-brand-softer">
                <i class="fa-solid fa-cloud-arrow-up text-3xl text-brand"></i>
            </div>

            <p class="mb-2 text-sm text-center">
                <span class="font-semibold">Klik untuk upload</span>
                atau drag and drop
            </p>

            <p class="text-xs text-body text-center">
                {{ strtoupper(str_replace(',', ', ', str_replace('image/', '', $accept))) }}
            </p>
        </div>

        <input id="{{ $id }}" type="file" name="{{ $name }}" accept="{{ $accept }}"
            class="hidden" @if ($required) required @endif>
    </label>

    @error($name)
        <p class="mt-2 text-sm text-fg-danger-strong">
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
