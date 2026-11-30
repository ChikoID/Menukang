<?php

namespace App\Enums;

/**
 * Status pesanan jasa tukang. Nilainya sama dengan kunci di <x-status-badge>,
 * jadi bisa langsung dipakai: <x-status-badge :status="$order->status" />.
 *
 * Alur normal: Draft → Pending → Approved → Agreed → Processing → Completed.
 * Rejected dan Cancelled adalah akhir alur di luar jalur normal.
 */
enum OrderStatus: string
{
    /** Pengajuan disimpan pelanggan, belum dikirim ke tukang. */
    case Draft = 'draft';

    /** Pengajuan terkirim, menunggu respons tukang. */
    case Pending = 'pending';

    /** Tukang menerima pengajuan; survei atau negosiasi biaya berjalan. */
    case Approved = 'approved';

    /** Ruang lingkup, biaya, DP, dan penanggung material sudah disepakati dan dicatat. */
    case Agreed = 'agreed';

    /** Pekerjaan sedang dikerjakan. */
    case Processing = 'processing';

    /** Pekerjaan selesai dan sudah diperiksa pelanggan. */
    case Completed = 'completed';

    /** Tukang menolak pengajuan (misalnya di luar jangkauan atau keahlian). */
    case Rejected = 'rejected';

    /** Dibatalkan sebelum pekerjaan dimulai. */
    case Cancelled = 'cancelled';

    /**
     * Label tampilan, sama dengan label di <x-status-badge>.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Pending => 'Menunggu',
            self::Approved => 'Disetujui',
            self::Agreed => 'Disepakati',
            self::Processing => 'Diproses',
            self::Completed => 'Selesai',
            self::Rejected => 'Ditolak',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /**
     * Status yang boleh dituju berikutnya dari status ini.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Draft => [self::Pending, self::Cancelled],
            self::Pending => [self::Approved, self::Rejected, self::Cancelled],
            self::Approved => [self::Agreed, self::Cancelled],
            self::Agreed => [self::Processing, self::Cancelled],
            self::Processing => [self::Completed],
            self::Completed, self::Rejected, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /**
     * Whether the order has reached the end of its flow and can no longer change.
     */
    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
