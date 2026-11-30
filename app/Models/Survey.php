<?php

namespace App\Models;

use Database\Factories\SurveyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Survei lokasi oleh tukang untuk satu pesanan: biaya survei, temuan, dan saran teknis.
 * Penawaran (Offer) pesanan ini terkunci sampai semua saran teknisnya dicentang pelanggan.
 */
#[Fillable(['order_id', 'scheduled_at', 'surveyed_at', 'fee', 'fee_deducted', 'findings'])]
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
     * Whether any technical note still waits for the customer's tick (this locks the offer).
     */
    public function hasUnacknowledgedNotes(): bool
    {
        return $this->technicalNotes->contains(fn (TechnicalNote $note): bool => ! $note->isAcknowledged());
    }
}
