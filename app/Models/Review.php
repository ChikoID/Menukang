<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ulasan pelanggan untuk satu pesanan yang sudah selesai (maksimal satu per pesanan).
 */
#[Fillable(['order_id', 'worker_id', 'customer_id', 'rating', 'comment'])]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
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
     * @return BelongsTo<Worker, $this>
     */
    public function worker(): BelongsTo
    {
        return $this->belongsTo(Worker::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Reviewer name shown publicly: first name plus the initial of the last word ("Siti R.").
     */
    public function reviewerDisplayName(): string
    {
        $words = preg_split('/\s+/', trim($this->customer?->name ?? 'Pelanggan')) ?: ['Pelanggan'];

        if (count($words) === 1) {
            return $words[0];
        }

        return $words[0].' '.mb_strtoupper(mb_substr(end($words), 0, 1)).'.';
    }
}
