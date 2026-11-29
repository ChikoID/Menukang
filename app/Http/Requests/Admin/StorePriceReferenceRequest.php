<?php

namespace App\Http\Requests\Admin;

use App\Models\PriceReference;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StorePriceReferenceRequest extends FormRequest
{
    /**
     * Access is already restricted to admins by the `roles:admin` route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Unchecked checkboxes are not sent, so they are normalised to false here.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'includes_material' => $this->boolean('includes_material'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'worker_type_id' => ['required', 'integer', Rule::exists('worker_types', 'id')],
            'name' => ['required', 'string', 'max:255', $this->uniqueNameRule()],
            'unit' => ['required', 'string', Rule::in(array_keys(PriceReference::UNITS))],
            'min_price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'max_price' => ['required', 'integer', 'gte:min_price', 'max:1000000000'],
            'includes_material' => ['boolean'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * A job name may appear once per worker type.
     */
    protected function uniqueNameRule(): Unique
    {
        return Rule::unique('price_references', 'name')->where('worker_type_id', $this->integer('worker_type_id'));
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'worker_type_id.required' => 'Jenis tukang wajib dipilih.',
            'worker_type_id.exists' => 'Jenis tukang yang dipilih tidak valid.',
            'name.required' => 'Nama pekerjaan wajib diisi.',
            'name.max' => 'Nama pekerjaan tidak boleh lebih dari 255 karakter.',
            'name.unique' => 'Pekerjaan ini sudah punya acuan harga untuk jenis tukang yang sama.',
            'unit.required' => 'Satuan harga wajib dipilih.',
            'unit.in' => 'Satuan harga yang dipilih tidak valid.',
            'min_price.required' => 'Harga minimum wajib diisi.',
            'min_price.integer' => 'Harga minimum harus berupa angka.',
            'min_price.min' => 'Harga minimum tidak boleh kurang dari 0.',
            'min_price.max' => 'Harga minimum terlalu besar.',
            'max_price.required' => 'Harga maksimum wajib diisi.',
            'max_price.integer' => 'Harga maksimum harus berupa angka.',
            'max_price.gte' => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
            'max_price.max' => 'Harga maksimum terlalu besar.',
        ];
    }
}
