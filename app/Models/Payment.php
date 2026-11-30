<?php

namespace App\Models;

use App\Exceptions\AgreementLockedException;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pembayaran pelanggan untuk satu pesanan (DP, cicilan, atau pelunasan), dengan bukti foto.
 * Baru dihitung "dibayar" setelah tukang mengonfirmasi uangnya diterima (confirmed_at).
 */
#[Fillable(['order_id', 'amount', 'method', 'proof_path', 'note', 'confirmed_at'])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * Metode pembayaran: kunci disimpan di database, nilai ditampilkan.
     *
     * @var array<string, string>
     */
    public const METHODS = [
        'cash' => 'Tunai',
        'transfer' => 'Transfer bank',
        'ewallet' => 'Dompet digital',
    ];

    protected static function booted(): void
    {
        // A confirmed payment is part of the record both parties rely on; it must not change.
        static::updating(function (Payment $payment): void {
            if ($payment->getOriginal('confirmed_at') !== null) {
                throw new AgreementLockedException('Pembayaran yang sudah dikonfirmasi tidak bisa diubah.');
            }
        });

        static::deleting(function (Payment $payment): void {
            if ($payment->getOriginal('confirmed_at') !== null) {
                throw new AgreementLockedException('Pembayaran yang sudah dikonfirmasi tidak bisa dihapus.');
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
            'confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isConfirmed(): bool
    {
        return $this->confirmed_at !== null;
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->method] ?? $this->method;
    }
}
