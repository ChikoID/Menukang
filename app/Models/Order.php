<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Pesanan jasa dari pelanggan ke satu tukang, berisi kesepakatan tertulis
 * (ruang lingkup, biaya, DP, penanggung material) yang bisa dirujuk kedua pihak.
 */
#[Fillable([
    'customer_id', 'worker_id', 'price_reference_id',
    'title', 'description', 'details',
    'address', 'district_id', 'latitude', 'longitude', 'contact_name', 'contact_phone',
    'scheduled_date', 'agreed_price', 'down_payment', 'material_by',
    'status', 'cancellation_reason',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Siapa yang menanggung material: kunci disimpan di database, nilai ditampilkan.
     *
     * @var array<string, string>
     */
    public const MATERIAL_BY = [
        'customer' => 'Pelanggan',
        'worker' => 'Tukang',
        'shared' => 'Ditanggung bersama',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'details' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'scheduled_date' => 'date',
            'agreed_price' => 'integer',
            'down_payment' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * @return BelongsTo<Worker, $this>
     */
    public function worker(): BelongsTo
    {
        return $this->belongsTo(Worker::class);
    }

    /**
     * @return BelongsTo<PriceReference, $this>
     */
    public function priceReference(): BelongsTo
    {
        return $this->belongsTo(PriceReference::class);
    }

    /**
     * @return BelongsTo<District, $this>
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    /**
     * @return HasMany<OrderPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(OrderPhoto::class);
    }

    /**
     * Site survey by the worker, with technical advice and the price offer.
     *
     * @return HasOne<Survey, $this>
     */
    public function survey(): HasOne
    {
        return $this->hasOne(Survey::class);
    }

    /**
     * The worker's itemised price offer; locked once the customer approves it.
     *
     * @return HasOne<Offer, $this>
     */
    public function offer(): HasOne
    {
        return $this->hasOne(Offer::class);
    }

    /**
     * Whether a survey note still waits for the customer's tick, which locks the offer.
     */
    public function offerLockedByNotes(): bool
    {
        return $this->survey?->hasUnacknowledgedNotes() === true;
    }

    /**
     * @return HasOne<Review, $this>
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Whether the user placed this order.
     */
    public function isPlacedBy(User $user): bool
    {
        return $this->customer_id === $user->id;
    }

    /**
     * Whether the order was sent to this user's worker profile.
     */
    public function isAssignedTo(User $user): bool
    {
        return $user->role === 'tukang'
            && $user->worker()->whereKey($this->worker_id)->exists();
    }

    /**
     * Label penanggung material untuk ditampilkan.
     */
    public function materialByLabel(): ?string
    {
        return $this->material_by === null ? null : (self::MATERIAL_BY[$this->material_by] ?? $this->material_by);
    }
}
