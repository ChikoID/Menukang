<?php

namespace App\Http\Requests\Admin;

use App\Models\PriceReference;
use Illuminate\Validation\Rules\Unique;

class UpdatePriceReferenceRequest extends StorePriceReferenceRequest
{
    /**
     * Same rules as creating, but the record being edited may keep its own name.
     */
    protected function uniqueNameRule(): Unique
    {
        /** @var PriceReference $priceReference */
        $priceReference = $this->route('price_reference');

        return parent::uniqueNameRule()->ignore($priceReference->id);
    }
}
