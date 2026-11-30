<?php

namespace App\Models;

use Database\Factories\SurveyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Survei lokasi oleh tukang untuk satu pesanan: biaya survei, temuan, saran teknis,
 * dan penawaran harga. Penawaran terkunci sampai semua saran teknis dicentang pelanggan.
 */
#[Fillable([
    'order_id', 'scheduled_at', 'surveyed_at', 'fee', 'fee_deducted', 'findings',
    'quoted_price', 'quoted_down_payment', 'material_by', 'estimated_days',
])]
class Survey extends Model
{
    /** @use HasFactory<SurveyFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'surveyed_at' => 'datetime',
            'fee' => 'integer',
            'fee_deducted' => 'boolean',
            'quoted_price' => 'integer',
            'quoted_down_payment' => 'integer',
            'estimated_days' => 'integer',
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
     * @return HasMany<TechnicalNote, $this>
     */
    public function technicalNotes(): HasMany
    {
        return $this->hasMany(TechnicalNote::class);
    }

    /**
     * Whether the worker has made a price offer.
     */
    public function hasOffer(): bool
    {
        return $this->quoted_price !== null;
    }

    /**
     * The offer stays locked while any technical note is not yet acknowledged by the customer.
     */
    public function isOfferLocked(): bool
    {
        return $this->technicalNotes->contains(fn (TechnicalNote $note): bool => ! $note->isAcknowledged());
    }

    /**
     * Label penanggung material, memakai daftar yang sama dengan pesanan.
     */
    public function materialByLabel(): ?string
    {
        return $this->material_by === null ? null : (Order::MATERIAL_BY[$this->material_by] ?? $this->material_by);
    }
}
