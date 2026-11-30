<?php

namespace App\Models;

use App\Exceptions\AgreementLockedException;
use Database\Factories\OfferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Penawaran harga tukang untuk satu pesanan, dengan rincian biaya (OfferItem).
 *
 * Setelah disetujui pelanggan (approved_at terisi), penawaran dan rinciannya terkunci:
 * setiap upaya mengubah atau menghapusnya melempar AgreementLockedException.
 */
#[Fillable(['order_id', 'down_payment', 'material_by', 'estimated_days', 'notes', 'approved_at'])]
class Offer extends Model
{
    /** @use HasFactory<OfferFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        // The approval itself (approved_at null -> filled) is allowed; anything after it is not.
        static::updating(function (Offer $offer): void {
            if ($offer->getOriginal('approved_at') !== null) {
                throw new AgreementLockedException;
            }
        });

        static::deleting(function (Offer $offer): void {
            if ($offer->getOriginal('approved_at') !== null) {
                throw new AgreementLockedException;
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'down_payment' => 'integer',
            'estimated_days' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return HasMany<OfferItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OfferItem::class)->orderBy('position')->orderBy('id');
    }

    public function isApproved(): bool
    {
        return $this->approved_at !== null;
    }

    /**
     * Sum of all item subtotals, in rupiah.
     */
    public function total(): int
    {
        return (int) $this->items->sum(fn (OfferItem $item): int => $item->subtotal());
    }

    /**
     * Rows for <x-price-summary>: one per item, quantity shown in the name when above one.
     *
     * @return list<array{name: string, price: int}>
     */
    public function priceSummaryDetails(): array
    {
        return $this->items
            ->map(fn (OfferItem $item): array => [
                'name' => $item->quantity > 1
                    ? $item->description.' ('.$item->quantity.' × '.rupiah($item->unit_price).')'
                    : $item->description,
                'price' => $item->subtotal(),
            ])
            ->values()
            ->all();
    }

    /**
     * Label penanggung material, memakai daftar yang sama dengan pesanan.
     */
    public function materialByLabel(): ?string
    {
        return $this->material_by === null ? null : (Order::MATERIAL_BY[$this->material_by] ?? $this->material_by);
    }
}
