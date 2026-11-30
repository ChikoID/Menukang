<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Foto pada pesanan: kondisi objek, lingkungan sekitarnya, atau hasil pekerjaan.
 */
#[Fillable(['order_id', 'path', 'kind', 'caption'])]
class OrderPhoto extends Model
{
    /**
     * Jenis foto: kunci disimpan di database, nilai ditampilkan.
     *
     * @var array<string, string>
     */
    public const KINDS = [
        'object' => 'Objek pekerjaan',
        'surroundings' => 'Lingkungan sekitar',
        'result' => 'Hasil pekerjaan',
    ];

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Label jenis foto untuk ditampilkan.
     */
    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }
}
