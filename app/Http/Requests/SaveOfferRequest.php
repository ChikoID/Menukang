<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveOfferRequest extends FormRequest
{
    /** Maximum number of item rows in one offer. */
    public const MAX_ITEMS = 30;

    /**
     * Only the assigned worker, only while the offer is not approved (OrderPolicy@makeOffer).
     */
    public function authorize(): bool
    {
        return $this->user()?->can('makeOffer', $this->order()) === true;
    }

    /**
     * Rows left completely empty by the dynamic form are dropped before validation.
     */
    protected function prepareForValidation(): void
    {
        $items = collect((array) $this->input('items', []))
            ->filter(fn ($item): bool => is_array($item) && collect($item)->contains(fn ($value): bool => $value !== null && $value !== ''))
            ->values()
            ->all();

        $this->merge(['items' => $items]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:'.self::MAX_ITEMS],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit_price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'down_payment' => ['nullable', 'integer', 'min:0'],
            'material_by' => ['nullable', Rule::in(array_keys(Order::MATERIAL_BY))],
            'estimated_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * The down payment cannot exceed the total of the rows.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->integer('down_payment') > $this->total()) {
                    $validator->errors()->add('down_payment', 'DP tidak boleh lebih besar dari total biaya ('.rupiah($this->total()).').');
                }
            },
        ];
    }

    /**
     * Sum of quantity × unit price over the submitted rows.
     */
    public function total(): int
    {
        return (int) collect((array) $this->input('items', []))
            ->sum(fn (array $item): int => (int) ($item['quantity'] ?? 0) * (int) ($item['unit_price'] ?? 0));
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Tambahkan minimal satu baris rincian biaya.',
            'items.min' => 'Tambahkan minimal satu baris rincian biaya.',
            'items.max' => 'Rincian biaya maksimal '.self::MAX_ITEMS.' baris.',
            'items.*.description.required' => 'Keterangan baris wajib diisi.',
            'items.*.description.max' => 'Keterangan baris maksimal 255 karakter.',
            'items.*.quantity.required' => 'Jumlah wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'items.*.quantity.min' => 'Jumlah minimal 1.',
            'items.*.unit_price.required' => 'Harga satuan wajib diisi.',
            'items.*.unit_price.integer' => 'Harga satuan harus berupa angka.',
            'items.*.unit_price.min' => 'Harga satuan tidak boleh negatif.',
            'items.*.unit_price.max' => 'Harga satuan terlalu besar.',
            'down_payment.integer' => 'DP harus berupa angka.',
            'down_payment.min' => 'DP tidak boleh negatif.',
            'material_by.in' => 'Pilihan penanggung material tidak valid.',
            'estimated_days.integer' => 'Lama pengerjaan harus berupa angka.',
            'estimated_days.min' => 'Lama pengerjaan minimal 1 hari.',
            'estimated_days.max' => 'Lama pengerjaan maksimal 365 hari.',
            'notes.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }

    public function order(): Order
    {
        /** @var Order $order */
        $order = $this->route('order');

        return $order->loadMissing('offer');
    }
}
