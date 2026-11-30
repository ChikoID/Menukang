<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProgressLogRequest extends FormRequest
{
    /**
     * Only the assigned worker, while the order is agreed or in progress (OrderPolicy@logProgress).
     */
    public function authorize(): bool
    {
        /** @var Order $order */
        $order = $this->route('order');

        return $this->user()?->can('logProgress', $order) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'progress_title' => ['required', 'string', 'max:255'],
            'progress_note' => ['nullable', 'string', 'max:2000'],
            'progress_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'progress_title.required' => 'Judul perkembangan wajib diisi.',
            'progress_title.max' => 'Judul perkembangan maksimal 255 karakter.',
            'progress_note.max' => 'Catatan maksimal 2000 karakter.',
            'progress_photo.image' => 'Foto harus berupa gambar.',
            'progress_photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'progress_photo.max' => 'Ukuran foto maksimal 4 MB.',
        ];
    }
}
