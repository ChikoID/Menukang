<?php

namespace App\Models;

use App\Exceptions\AgreementLockedException;
use Database\Factories\ChangeRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Permintaan perubahan dari tukang di tengah pekerjaan (misalnya kerusakan tersembunyi),
 * dengan foto bukti dan biaya tambahan. Jika pelanggan menyetujui, `amount` ditambahkan
 * ke total kesepakatan pesanan. Setelah ditanggapi, permintaan tidak bisa diubah.
 *
 * Status memakai kunci <x-status-badge>: pending, approved, rejected.
 */
#[Fillable(['order_id', 'title', 'reason', 'amount', 'extra_days', 'photo_path', 'status', 'responded_at'])]
class ChangeRequest extends Model
{
    /** @use HasFactory<ChangeRequestFactory> */
    use HasFactory;

    public const PENDING = 'pending';

    public const APPROVED = 'approved';

    public const REJECTED = 'rejected';

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => self::PENDING,
    ];

    protected static function booted(): void
    {
        static::updating(function (ChangeRequest $changeRequest): void {
            if ($changeRequest->getOriginal('status') !== self::PENDING) {
                throw new AgreementLockedException('Permintaan perubahan yang sudah ditanggapi tidak bisa diubah.');
            }
        });

        static::deleting(function (ChangeRequest $changeRequest): void {
            if ($changeRequest->getOriginal('status') !== self::PENDING) {
                throw new AgreementLockedException('Permintaan perubahan yang sudah ditanggapi tidak bisa dihapus.');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'extra_days' => 'integer',
            'responded_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::APPROVED;
    }
}
