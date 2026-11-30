<?php

namespace App\Http\Requests;

use App\Models\District;
use App\Models\Order;
use App\Models\Worker;
use App\Support\OrderDetailFields;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    /**
     * Customers only (OrderPolicy@create), and only to an active worker.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Order::class) === true
            && $this->worker()->status === 'active';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $worker = $this->worker();

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'address' => ['required', 'string', 'max:1000'],
            'district_id' => ['nullable', 'integer', Rule::exists('districts', 'id')],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20', 'required_with:contact_name'],
            'scheduled_date' => ['nullable', 'date', 'after_or_equal:today'],
            'price_reference_id' => [
                'nullable',
                'integer',
                Rule::exists('price_references', 'id')
                    ->where('worker_type_id', $worker->worker_type_id)
                    ->where('is_active', true),
            ],
            'photo_object' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'photo_surroundings' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            ...OrderDetailFields::rules($worker->workerType),
        ];
    }

    /**
     * The job location must be inside the area Menukang serves (Pekanbaru).
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['latitude', 'longitude']) || ! $this->filled('latitude')) {
                    return;
                }

                $insidePekanbaru = District::boundsContain(
                    District::serviceBounds(),
                    (float) $this->input('latitude'),
                    (float) $this->input('longitude'),
                );

                if (! $insidePekanbaru) {
                    $validator->errors()->add('latitude', 'Titik lokasi pekerjaan harus berada di wilayah Pekanbaru.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pekerjaan wajib diisi.',
            'title.max' => 'Judul pekerjaan tidak boleh lebih dari 255 karakter.',
            'description.required' => 'Jelaskan pekerjaan yang dibutuhkan.',
            'description.max' => 'Deskripsi tidak boleh lebih dari 5000 karakter.',
            'address.required' => 'Alamat lokasi pekerjaan wajib diisi.',
            'district_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'latitude.*' => 'Titik lokasi tidak valid. Pilih ulang di peta.',
            'longitude.*' => 'Titik lokasi tidak valid. Pilih ulang di peta.',
            'contact_phone.required_with' => 'Nomor telepon penerima wajib diisi jika memesankan untuk orang lain.',
            'contact_phone.max' => 'Nomor telepon tidak boleh lebih dari 20 karakter.',
            'scheduled_date.date' => 'Tanggal pengerjaan tidak valid.',
            'scheduled_date.after_or_equal' => 'Tanggal pengerjaan tidak boleh sebelum hari ini.',
            'price_reference_id.exists' => 'Acuan harga yang dipilih tidak tersedia untuk tukang ini.',
            'photo_object.required' => 'Foto objek pekerjaan wajib diunggah.',
            'photo_object.image' => 'Foto objek harus berupa gambar.',
            'photo_object.mimes' => 'Foto objek harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo_object.max' => 'Ukuran foto objek maksimal 4 MB.',
            'photo_surroundings.required' => 'Foto lingkungan sekitar wajib diunggah.',
            'photo_surroundings.image' => 'Foto lingkungan sekitar harus berupa gambar.',
            'photo_surroundings.mimes' => 'Foto lingkungan sekitar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo_surroundings.max' => 'Ukuran foto lingkungan sekitar maksimal 4 MB.',
            'details.job_type.required' => 'Pilih jenis pekerjaan.',
            'details.job_type.in' => 'Jenis pekerjaan yang dipilih tidak valid.',
            'details.*.integer' => 'Isian ini harus berupa angka.',
            'details.*.min' => 'Isian ini tidak boleh kurang dari 0.',
            'details.*.max' => 'Isian ini terlalu besar.',
        ];
    }

    public function worker(): Worker
    {
        /** @var Worker $worker */
        $worker = $this->route('worker');

        return $worker->loadMissing('workerType');
    }
}
