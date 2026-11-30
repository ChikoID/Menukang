<?php

namespace App\Models;

use App\Exceptions\AgreementLockedException;
use Database\Factories\OfferItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu baris rincian biaya pada penawaran (jasa, material, sewa alat, buang limbah, dll).
 * Tidak bisa ditambah, diubah, atau dihapus setelah penawarannya disetujui.
 */
#[Fillable(['offer_id', 'description', 'quantity', 'unit_price', 'position'])]
class OfferItem extends Model
{
    /** @use HasFactory<OfferItemFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        $guard = function (OfferItem $item): void {
            // Read the offer fresh from the database, so a stale loaded relation cannot bypass the lock.
            if (Offer::query()->whereKey($item->offer_id)->whereNotNull('approved_at')->exists()) {
                throw new AgreementLockedException;
            }
        };

        static::creating($guard);
        static::updating($guard);
        static::deleting($guard);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'position' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Offer, $this>
     */
    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function subtotal(): int
    {
        return $this->quantity * $this->unit_price;
    }
}
