<?php

namespace App\Http\Requests;

use App\Models\Order;
use App\Models\TechnicalNote;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Accepting the offer is locked until every technical note is ticked ("acknowledged").
 * The page disables the button until all boxes are checked; this request enforces the same rule.
 */
class AcceptOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('acceptOffer', $this->order()) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'acknowledged' => ['nullable', 'array'],
            'acknowledged.*' => [
                'integer',
                'distinct',
                Rule::in($this->technicalNotes()->modelKeys()),
            ],
        ];
    }

    /**
     * Every note not yet acknowledged must be ticked in this submit.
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

                $ticked = array_map('intval', (array) $this->input('acknowledged', []));
                $missing = $this->technicalNotes()
                    ->filter(fn ($note): bool => ! $note->isAcknowledged() && ! in_array($note->id, $ticked, true));

                if ($missing->isNotEmpty()) {
                    $validator->errors()->add(
                        'acknowledged',
                        'Penawaran masih terkunci. Centang semua saran teknis ('.$missing->count().' belum dicentang) sebelum menerima penawaran.',
                    );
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
            'acknowledged.array' => 'Daftar saran yang dicentang tidak valid.',
            'acknowledged.*.in' => 'Saran yang dicentang bukan milik pesanan ini.',
            'acknowledged.*.distinct' => 'Saran yang sama tidak boleh dicentang dua kali.',
        ];
    }

    public function order(): Order
    {
        /** @var Order $order */
        $order = $this->route('order');

        return $order->loadMissing(['offer.items', 'survey.technicalNotes']);
    }

    /**
     * Technical notes of the order's survey; empty when there was no survey.
     *
     * @return Collection<int, TechnicalNote>
     */
    public function technicalNotes(): Collection
    {
        return $this->order()->survey?->technicalNotes ?? new Collection;
    }
}
