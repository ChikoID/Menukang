<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreChangeRequestRequest extends FormRequest
{
    /**
     * Only the assigned worker, while the order is agreed or in progress (OrderPolicy@requestChange).
     */
    public function authorize(): bool
    {
        /** @var Order $order */
        $order = $this->route('order');

        return $this->user()?->can('requestChange', $order) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'reason' => ['required', 'string', 'max:2000'],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'extra_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul perubahan wajib diisi.',
            'title.max' => 'Judul perubahan maksimal 255 karakter.',
            'reason.required' => 'Jelaskan alasan perubahan kepada pelanggan.',
            'reason.max' => 'Alasan maksimal 2000 karakter.',
            'amount.required' => 'Biaya tambahan wajib diisi.',
            'amount.integer' => 'Biaya tambahan harus berupa angka.',
            'amount.min' => 'Biaya tambahan minimal Rp 1.',
            'amount.max' => 'Biaya tambahan terlalu besar.',
            'extra_days.integer' => 'Tambahan hari harus berupa angka.',
            'extra_days.min' => 'Tambahan hari minimal 1.',
            'extra_days.max' => 'Tambahan hari maksimal 365.',
            'photo.required' => 'Foto bukti temuan wajib diunggah.',
            'photo.image' => 'Foto bukti harus berupa gambar.',
            'photo.mimes' => 'Foto bukti harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto bukti maksimal 4 MB.',
        ];
    }
}
