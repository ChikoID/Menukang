<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->user()?->getAuthIdentifier();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'district_id' => ['nullable', 'integer', Rule::exists('districts', 'id')],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Alamat email sudah digunakan.',
            'phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter.',
            'district_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'latitude.numeric' => 'Titik lokasi tidak valid. Pilih ulang di peta.',
            'latitude.between' => 'Titik lokasi tidak valid. Pilih ulang di peta.',
            'latitude.required_with' => 'Titik lokasi tidak lengkap. Pilih ulang di peta.',
            'longitude.numeric' => 'Titik lokasi tidak valid. Pilih ulang di peta.',
            'longitude.between' => 'Titik lokasi tidak valid. Pilih ulang di peta.',
            'longitude.required_with' => 'Titik lokasi tidak lengkap. Pilih ulang di peta.',
            'photo.image' => 'Foto profil harus berupa gambar.',
            'photo.mimes' => 'Foto profil harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ];
    }
}
