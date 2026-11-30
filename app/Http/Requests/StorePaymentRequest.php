<?php

namespace App\Http\Requests;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    /**
     * Only the customer, while something is still left to pay (OrderPolicy@recordPayment).
     */
    public function authorize(): bool
    {
        return $this->user()?->can('recordPayment', $this->order()) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Never more than what is left after confirmed and still-pending payments.
            'amount' => ['required', 'integer', 'min:1', 'max:'.$this->order()->payableAmount()],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'proof' => ['required_unless:method,cash', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.integer' => 'Nominal pembayaran harus berupa angka.',
            'amount.min' => 'Nominal pembayaran minimal Rp 1.',
            'amount.max' => 'Nominal melebihi sisa tagihan ('.rupiah($this->order()->payableAmount()).').',
            'method.required' => 'Pilih metode pembayaran.',
            'method.in' => 'Metode pembayaran tidak valid.',
            'proof.required_unless' => 'Bukti pembayaran wajib diunggah untuk transfer atau dompet digital.',
            'proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'proof.mimes' => 'Bukti pembayaran harus berformat JPG, JPEG, PNG, atau WEBP.',
            'proof.max' => 'Ukuran bukti pembayaran maksimal 4 MB.',
            'note.max' => 'Catatan maksimal 500 karakter.',
        ];
    }

    public function order(): Order
    {
        /** @var Order $order */
        $order = $this->route('order');

        return $order->loadMissing('payments');
    }
}
