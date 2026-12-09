@props(['status'])

@php
    // Menerima string ('pending') atau enum string, misalnya App\Enums\OrderStatus.
    $status = $status instanceof \BackedEnum ? (string) $status->value : (string) $status;

    // Warna mengikuti chip status desain baru (lihat orders/partials/customer-card).
    $statuses = [
        'active' => ['label' => 'Aktif', 'class' => 'bg-brand/10 text-hijau-gelap'],
        'published' => ['label' => 'Dipublikasikan', 'class' => 'bg-brand/10 text-hijau-gelap'],

        'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-100/70 text-emerald-900'],
        'approved' => ['label' => 'Disetujui', 'class' => 'bg-brand/10 text-hijau-gelap'],
        'agreed' => ['label' => 'Disepakati', 'class' => 'bg-brand/10 text-hijau-gelap'],

        'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-100/70 text-amber-900'],
        'processing' => ['label' => 'Diproses', 'class' => 'bg-sky-100/70 text-sky-900'],

        'rejected' => ['label' => 'Ditolak', 'class' => 'bg-red-100/70 text-red-900'],
        'inactive' => ['label' => 'Tidak Aktif', 'class' => 'bg-neutral-200 text-neutral-700'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-neutral-200 text-neutral-700'],

        'draft' => ['label' => 'Draft', 'class' => 'bg-neutral-200 text-neutral-700'],
    ];

    $currentStatus = $statuses[strtolower($status)] ?? [
        'label' => ucfirst($status),
        'class' => 'bg-neutral-200 text-neutral-700',
    ];
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center whitespace-nowrap px-2.5 py-1 text-xs font-semibold ' . $currentStatus['class'],
    ]) }}>
    {{ $currentStatus['label'] }}
</span>
