<?php

namespace App\Models;

use Database\Factories\PriceReferenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Acuan harga pekerjaan per jenis tukang, sebagai patokan negosiasi pelanggan dan tukang.
 */
#[Fillable(['worker_type_id', 'name', 'unit', 'min_price', 'max_price', 'includes_material', 'description', 'is_active'])]
class PriceReference extends Model
{
    /** @use HasFactory<PriceReferenceFactory> */
    use HasFactory;

    /**
     * Satuan harga yang tersedia: kunci disimpan di database, nilai ditampilkan.
     *
     * @var array<string, string>
     */
    public const UNITS = [
        'm2' => 'per m²',
        'meter' => 'per meter',
        'hari' => 'per hari',
        'titik' => 'per titik',
        'pohon' => 'per pohon',
        'unit' => 'per unit',
        'borongan' => 'borongan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_price' => 'integer',
            'max_price' => 'integer',
            'includes_material' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<WorkerType, $this>
     */
    public function workerType(): BelongsTo
    {
        return $this->belongsTo(WorkerType::class);
    }

    /**
     * Label satuan untuk ditampilkan, misalnya "per m²".
     */
    public function unitLabel(): string
    {
        return self::UNITS[$this->unit] ?? $this->unit;
    }
}
