<?php

namespace App\Models;

use Database\Factories\TechnicalNoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Saran teknis tukang dari hasil survei (misalnya pohon besar terlalu dekat bangunan).
 * Pelanggan wajib mencentangnya (acknowledged_at) sebelum bisa menerima penawaran.
 */
#[Fillable(['survey_id', 'title', 'body', 'risk_level', 'acknowledged_at'])]
class TechnicalNote extends Model
{
    /** @use HasFactory<TechnicalNoteFactory> */
    use HasFactory;

    /**
     * Tingkat risiko: kunci disimpan di database, nilai ditampilkan.
     *
     * @var array<string, string>
     */
    public const RISK_LEVELS = [
        'info' => 'Informasi',
        'warning' => 'Perlu perhatian',
        'danger' => 'Berisiko',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'acknowledged_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Survey, $this>
     */
    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function isAcknowledged(): bool
    {
        return $this->acknowledged_at !== null;
    }

    public function riskLabel(): string
    {
        return self::RISK_LEVELS[$this->risk_level] ?? $this->risk_level;
    }
}
