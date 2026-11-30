<?php

namespace App\Models;

use Database\Factories\ProgressLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu titik di linimasa pesanan: catatan perkembangan dari tukang (kind = update, boleh dengan
 * foto), atau peristiwa otomatis seperti mulai dikerjakan dan selesai (kind = system).
 */
#[Fillable(['order_id', 'user_id', 'kind', 'title', 'note', 'photo_path'])]
class ProgressLog extends Model
{
    /** @use HasFactory<ProgressLogFactory> */
    use HasFactory;

    public const UPDATE = 'update';

    public const SYSTEM = 'system';

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record an automatic event (no author photo) on the order's timeline.
     */
    public static function recordSystem(Order $order, string $title, ?string $note = null, ?User $user = null): self
    {
        return static::create([
            'order_id' => $order->id,
            'user_id' => $user?->id,
            'kind' => self::SYSTEM,
            'title' => $title,
            'note' => $note,
        ]);
    }

    public function isSystem(): bool
    {
        return $this->kind === self::SYSTEM;
    }
}
