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
     * Changes proposed by the worker mid-job; approved ones raise agreed_price.
     *
     * @return HasMany<ChangeRequest, $this>
     */
    public function changeRequests(): HasMany
    {
        return $this->hasMany(ChangeRequest::class)->latest();
    }

    /**
     * Timeline entries, oldest first.
     *
     * @return HasMany<ProgressLog, $this>
     */
    public function progressLogs(): HasMany
    {
        return $this->hasMany(ProgressLog::class)->oldest()->orderBy('id');
    }

    /**
     * Rows for <x-price-summary>: the offer's items, then each approved change request.
     * Their sum equals agreed_price once the offer is approved.
     *
     * @return list<array{name: string, price: int}>
     */
    public function priceSummaryDetails(): array
    {
        $rows = $this->offer?->priceSummaryDetails() ?? [];

        foreach ($this->changeRequests->filter->isApproved()->sortBy('responded_at') as $changeRequest) {
            $rows[] = ['name' => 'Perubahan disetujui: '.$changeRequest->title, 'price' => $changeRequest->amount];
        }

        return $rows;
    }

    /**
     * Total shown in the price summary: the agreed price once agreed (it includes approved
     * changes), otherwise the offer's own total.
     */
    public function priceSummaryTotal(): int
    {
        return $this->agreed_price ?? $this->offer?->total() ?? 0;
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    /**
     * Rupiah paid and confirmed by the worker. Expects `payments` to be loaded or loads it.
     */
    public function paidAmount(): int
    {
        return (int) $this->payments->filter->isConfirmed()->sum('amount');
    }

    /**
     * Rupiah recorded by the customer but not yet confirmed by the worker.
     */
    public function pendingPaymentAmount(): int
    {
        return (int) $this->payments->reject->isConfirmed()->sum('amount');
    }

    /**
     * Agreed price minus confirmed payments. The order can only be completed when this is 0.
     */
    public function remainingAmount(): int
    {
        return max(0, (int) $this->agreed_price - $this->paidAmount());
    }

    /**
     * The most the customer can still record now: remaining minus payments awaiting confirmation.
     */
    public function payableAmount(): int
    {
        return max(0, $this->remainingAmount() - $this->pendingPaymentAmount());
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
     *
     * Uses the user's cached `worker` relation, so repeated policy checks on one page
     * cost a single query instead of one query per check.
     */
    public function isAssignedTo(User $user): bool
    {
        return $user->role === 'tukang'
            && $user->worker !== null
            && $user->worker->getKey() === (int) $this->worker_id;
    }

    /**
     * Label penanggung material untuk ditampilkan.
     */
    public function materialByLabel(): ?string
    {
        return $this->material_by === null ? null : (self::MATERIAL_BY[$this->material_by] ?? $this->material_by);
    }
}
