<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    /**
     * Only the customer of a completed order (OrderPolicy@review).
     */
    public function authorize(): bool
    {
        return $this->user()?->can('review', $this->order()) === true;
    }

    /**
     * The order comes from the route, never from the form, so `unique:reviews,order_id`
     * always checks the order being reviewed.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['order_id' => $this->order()->id]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'unique:reviews,order_id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_id.unique' => 'Pesanan ini sudah diulas. Ulasan hanya bisa diberikan satu kali.',
            'rating.required' => 'Pilih jumlah bintang.',
            'rating.integer' => 'Penilaian tidak valid.',
            'rating.between' => 'Penilaian harus antara 1 sampai 5 bintang.',
            'comment.max' => 'Ulasan tidak boleh lebih dari 2000 karakter.',
        ];
    }

    public function order(): Order
    {
        /** @var Order $order */
        $order = $this->route('order');

        return $order;
    }
}
