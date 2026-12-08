@extends('layouts.app')

@section('title', 'Pesanan #'.$order->id)
@section('main-class', 'flex-1 bg-krem')
@include('partials.public-navbar-sections')

@section('content')
    <div class="order-page mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <header class="flex flex-col gap-3 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:flex-row sm:items-start sm:justify-between sm:p-6">
            <div>
                <p class="text-sm text-body">Pesanan #{{ $order->id }} &middot; diajukan {{ $order->created_at?->format('d M Y, H:i') }}</p>
                <h1 class="mt-1 text-xl font-semibold text-heading sm:text-2xl">{{ $order->title }}</h1>
                <p class="mt-1 text-sm text-body">
                    Untuk <a href="{{ route('workers.show', $order->worker) }}" class="font-medium text-fg-brand hover:underline">{{ $order->worker->user->name }}</a>
                    &middot; {{ $order->worker->workerType->name }}
                </p>
            </div>
            <x-status-badge :status="$order->status" class="self-start" />
        </header>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="flex flex-col gap-6 lg:col-span-2">
                <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-4 text-lg font-semibold text-heading">Rincian Pekerjaan</h2>

                    @if ($detailRows !== [])
                        <dl class="mb-5 grid gap-4 text-sm sm:grid-cols-2">
                            @foreach ($detailRows as $row)
                                <div>
                                    <dt class="text-body">{{ $row['label'] }}</dt>
                                    <dd class="font-medium text-heading">{{ $row['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif

                    <h3 class="mb-1 text-sm font-medium text-body">Deskripsi</h3>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-heading">{{ $order->description }}</p>
                </section>

                <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-4 text-lg font-semibold text-heading">Foto Kondisi</h2>

                    @if ($order->photos->isEmpty())
                        <x-empty-state icon="fa-solid fa-images" title="Belum ada foto" message="Pesanan ini belum memiliki foto." />
                    @else
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($order->photos as $photo)
                                <figure class="overflow-hidden rounded-base border border-default bg-neutral-primary">
                                    <a href="{{ Storage::disk('public')->url($photo->path) }}" target="_blank" rel="noopener">
                                        <img src="{{ Storage::disk('public')->url($photo->path) }}" alt="{{ $photo->kindLabel() }}"
                                            class="aspect-4/3 w-full object-cover">
                                    </a>
                                    <figcaption class="p-3 text-sm font-medium text-heading">{{ $photo->kindLabel() }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Survei, saran teknis, dan penawaran. Persetujuan penawaran terkunci sampai semua saran dicentang. --}}
                @php
                    $survey = $order->survey;
                    $notes = $survey?->technicalNotes ?? collect();
                    $offer = $order->offer;
                    $canAccept = auth()->user()->can('acceptOffer', $order);
                    $canMakeOffer = auth()->user()->can('makeOffer', $order);
                    $acknowledgedCount = $notes->filter->isAcknowledged()->count();
                    $lockedByNotes = $order->offerLockedByNotes();
                @endphp

                @if ($survey)
                    <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                        <h2 class="mb-4 text-lg font-semibold text-heading">Hasil Survei</h2>

                        <dl class="grid gap-4 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="text-body">Jadwal survei</dt>
                                <dd class="font-medium text-heading">{{ $survey->scheduled_at?->format('d M Y, H:i') ?? 'Belum dijadwalkan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-body">Dilakukan</dt>
                                <dd class="font-medium text-heading">{{ $survey->surveyed_at?->format('d M Y, H:i') ?? 'Belum' }}</dd>
                            </div>
                            <div>
                                <dt class="text-body">Biaya survei</dt>
                                <dd class="font-medium text-heading">
                                    {{ $survey->fee > 0 ? rupiah($survey->fee) : 'Gratis' }}
                                    @if ($survey->fee > 0 && $survey->fee_deducted)
                                        <span class="block text-xs font-normal text-body">Dipotong dari biaya pekerjaan jika penawaran disetujui</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        @if ($survey->findings)
                            <h3 class="mb-1 mt-5 text-sm font-medium text-body">Temuan di lokasi</h3>
                            <p class="whitespace-pre-line text-sm leading-relaxed text-heading">{{ $survey->findings }}</p>
                        @endif

                        @if (! $offer && $notes->isNotEmpty())
                            <h3 class="mb-3 mt-5 text-sm font-semibold text-heading">Saran teknis ({{ $notes->count() }})</h3>
                            @include('orders.technical-notes', ['notes' => $notes, 'interactive' => false])
                        @endif
                    </section>
                @endif

                @if ($offer)
                    <section class="rounded-base border {{ $canAccept ? 'border-brand' : 'border-default' }} bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-semibold text-heading">Penawaran dari {{ $order->worker->user->name }}</h2>
                                <p class="mt-1 text-sm text-body">
                                    @if ($offer->isApproved())
                                        Disetujui pada {{ $offer->approved_at->format('d M Y, H:i') }}. Kesepakatan ini tidak bisa diubah.
                                    @else
                                        Diperbarui {{ $offer->updated_at?->format('d M Y, H:i') }}.
                                    @endif
                                </p>
                            </div>

                            @if ($offer->isApproved())
                                <span class="inline-flex items-center gap-1.5 rounded-sm bg-success-soft px-2.5 py-1 text-xs font-medium text-fg-success-strong">
                                    <i class="fa-solid fa-lock" aria-hidden="true"></i> Disepakati &middot; terkunci
                                </span>
                            @elseif ($order->status === \App\Enums\OrderStatus::Approved)
                                <span data-offer-lock-badge
                                    class="inline-flex items-center gap-1.5 rounded-sm px-2.5 py-1 text-xs font-medium {{ $lockedByNotes ? 'bg-warning-soft text-fg-warning' : 'bg-success-soft text-fg-success-strong' }}">
                                    <i class="fa-solid {{ $lockedByNotes ? 'fa-lock' : 'fa-lock-open' }}" aria-hidden="true"></i>
                                    <span>{{ $lockedByNotes ? 'Penawaran terkunci' : 'Siap disetujui' }}</span>
                                </span>
                            @endif
                        </div>

                        {{-- "Total Dibayar" hanya menghitung pembayaran yang sudah dikonfirmasi tukang. --}}
                        {{-- Rincian penawaran + perubahan yang disetujui; total = total kesepakatan terbaru. --}}
                        <x-price-summary :details="$order->priceSummaryDetails()" :total="$order->priceSummaryTotal()" :dp="$offer->down_payment" :paid="$order->paidAmount()" />

                        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-body">Material ditanggung</dt>
                                <dd class="font-medium text-heading">{{ $offer->materialByLabel() ?? 'Belum ditentukan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-body">Perkiraan lama pengerjaan</dt>
                                <dd class="font-medium text-heading">{{ $offer->estimated_days ? $offer->estimated_days.' hari' : 'Belum ditentukan' }}</dd>
                            </div>
                            @if ($survey && $survey->fee > 0 && $survey->fee_deducted)
                                <div class="sm:col-span-2">
                                    <dt class="text-body">Biaya survei</dt>
                                    <dd class="font-medium text-heading">{{ rupiah($survey->fee) }} dipotong dari total biaya</dd>
                                </div>
                            @endif
                            @if ($offer->notes)
                                <div class="sm:col-span-2">
                                    <dt class="text-body">Catatan tukang</dt>
                                    <dd class="whitespace-pre-line text-heading">{{ $offer->notes }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($canMakeOffer)
                            <div class="mt-4 flex justify-end border-t border-default pt-4">
                                <a href="{{ route('orders.offer.edit', $order) }}"
                                    class="inline-flex items-center gap-2 rounded-base border border-brand px-4 py-2.5 text-sm font-medium text-fg-brand hover:bg-brand-softer">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Ubah Penawaran
                                </a>
                            </div>
                        @endif

                        @if ($canAccept)
                            <form method="POST" action="{{ route('orders.offer.accept', $order) }}" data-offer-form class="mt-5 flex flex-col gap-4 border-t border-default pt-5">
                                @csrf

                                @if ($notes->isNotEmpty())
                                    <div>
                                        <h3 class="mb-1 text-sm font-semibold text-heading">Saran teknis ({{ $notes->count() }})</h3>
                                        <p class="mb-3 text-sm text-body">Baca dan centang semua saran sebelum menyetujui penawaran.</p>
                                        @include('orders.technical-notes', ['notes' => $notes, 'interactive' => true])
                                    </div>
                                @endif

                                @error('acknowledged')
                                    <p class="text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                                @error('acknowledged.*')
                                    <p class="text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror

                                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="text-sm text-body" data-offer-progress aria-live="polite">
                                        @if ($notes->isNotEmpty())
                                            {{ $acknowledgedCount }}/{{ $notes->count() }} saran dicentang
                                        @else
                                            Setelah disetujui, kesepakatan tidak bisa diubah.
                                        @endif
                                    </p>
                                    <button type="submit" data-offer-accept @disabled($lockedByNotes)
                                        class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium disabled:cursor-not-allowed disabled:bg-neutral-tertiary disabled:text-fg-disabled">
                                        <i class="fa-solid {{ $lockedByNotes ? 'fa-lock' : 'fa-handshake' }}" data-offer-accept-icon aria-hidden="true"></i>
                                        Setujui Penawaran {{ rupiah($offer->total()) }}
                                    </button>
                                </div>
                            </form>
                        @elseif ($notes->isNotEmpty())
                            <div class="mt-5 border-t border-default pt-5">
                                <h3 class="mb-3 text-sm font-semibold text-heading">Saran teknis ({{ $notes->count() }})</h3>
                                @include('orders.technical-notes', ['notes' => $notes, 'interactive' => false])
                            </div>
                        @endif
                    </section>
                @elseif ($canMakeOffer)
                    <section class="flex flex-col gap-3 rounded-base border border-brand bg-neutral-primary-soft p-5 shadow-xs sm:flex-row sm:items-center sm:justify-between sm:p-6">
                        <div>
                            <h2 class="text-lg font-semibold text-heading">Belum ada penawaran</h2>
                            <p class="mt-1 text-sm text-body">Susun rincian biaya untuk pesanan ini. Pelanggan akan melihatnya dan bisa langsung menyetujui.</p>
                        </div>
                        <a href="{{ route('orders.offer.edit', $order) }}"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                            <i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i> Buat Penawaran
                        </a>
                    </section>
                @endif

                {{-- Pembayaran & pengerjaan: setelah harga disepakati. Selesai hanya jika sisa = 0. --}}
                @if ($order->agreed_price !== null)
                    @php
                        $paidAmount = $order->paidAmount();
                        $pendingAmount = $order->pendingPaymentAmount();
                        $remainingAmount = $order->remainingAmount();
                        $payableAmount = $order->payableAmount();
                        $suggestedAmount = $paidAmount === 0 && $pendingAmount === 0 && $order->down_payment > 0
                            ? min($order->down_payment, $payableAmount)
                            : $payableAmount;
                        $canConfirm = auth()->user()->can('confirmPayment', $order);
                    @endphp

                    <section id="pembayaran" class="scroll-mt-20 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-semibold text-heading">Pembayaran &amp; Pengerjaan</h2>
                                <p class="mt-1 text-sm text-body">Pembayaran dihitung lunas setelah dikonfirmasi tukang.</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-sm px-2.5 py-1 text-xs font-medium {{ $remainingAmount === 0 ? 'bg-success-soft text-fg-success-strong' : 'bg-warning-soft text-fg-warning' }}">
                                <i class="fa-solid {{ $remainingAmount === 0 ? 'fa-circle-check' : 'fa-hourglass-half' }}" aria-hidden="true"></i>
                                {{ $remainingAmount === 0 ? 'Lunas' : 'Sisa '.rupiah($remainingAmount) }}
                            </span>
                        </div>

                        @if (! $offer)
                            {{-- Kesepakatan tanpa rincian penawaran: tetap tampilkan ringkasan. --}}
                            <x-price-summary :details="$order->priceSummaryDetails()" :total="$order->priceSummaryTotal()" :dp="(int) $order->down_payment" :paid="$paidAmount" class="mb-4" />
                        @endif

                        @if ($pendingAmount > 0)
                            <p class="mb-4 text-sm text-body">
                                <i class="fa-solid fa-clock me-1 text-fg-warning" aria-hidden="true"></i>
                                {{ rupiah($pendingAmount) }} menunggu konfirmasi tukang.
                            </p>
                        @endif

                        {{-- Riwayat pembayaran --}}
                        @if ($order->payments->isEmpty())
                            <p class="text-sm text-body">Belum ada pembayaran tercatat.</p>
                        @else
                            <ul role="list" class="flex flex-col gap-3">
                                @foreach ($order->payments as $payment)
                                    <li class="flex flex-col gap-3 rounded-base border border-default bg-neutral-primary p-4 sm:flex-row sm:items-center">
                                        @if ($payment->proof_path)
                                            <a href="{{ Storage::disk('public')->url($payment->proof_path) }}" target="_blank" rel="noopener" class="shrink-0">
                                                <img src="{{ Storage::disk('public')->url($payment->proof_path) }}" alt="Bukti pembayaran {{ rupiah($payment->amount) }}"
                                                    class="h-16 w-24 rounded-sm object-cover">
                                            </a>
                                        @endif
                                        <div class="min-w-0 flex-1 text-sm">
                                            <p class="font-semibold text-heading">{{ rupiah($payment->amount) }} &middot; <span class="font-normal text-body">{{ $payment->methodLabel() }}</span></p>
                                            <p class="text-xs text-body">Dicatat {{ $payment->created_at?->format('d M Y, H:i') }}</p>
                                            @if ($payment->note)
                                                <p class="mt-1 text-body">{{ $payment->note }}</p>
                                            @endif
                                        </div>
                                        @if ($payment->isConfirmed())
                                            <span class="inline-flex items-center gap-1.5 self-start rounded-sm bg-success-soft px-2.5 py-1 text-xs font-medium text-fg-success-strong sm:self-center">
                                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Dikonfirmasi {{ $payment->confirmed_at->format('d M Y') }}
                                            </span>
                                        @elseif ($canConfirm)
                                            <form method="POST" action="{{ route('orders.payments.confirm', [$order, $payment]) }}"
                                                onsubmit="return confirm(@js('Konfirmasi Anda sudah menerima '.rupiah($payment->amount).'? Setelah dikonfirmasi, pembayaran tidak bisa diubah.'))">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                                    <i class="fa-solid fa-check" aria-hidden="true"></i> Konfirmasi Diterima
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 self-start rounded-sm bg-warning-soft px-2.5 py-1 text-xs font-medium text-fg-warning sm:self-center">
                                                <i class="fa-solid fa-clock" aria-hidden="true"></i> Menunggu konfirmasi
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        {{-- Pelanggan mencatat pembayaran --}}
                        @can('recordPayment', $order)
                            <form method="POST" action="{{ route('orders.payments.store', $order) }}" enctype="multipart/form-data"
                                class="mt-5 flex flex-col gap-4 border-t border-default pt-5">
                                @csrf
                                <h3 class="text-sm font-semibold text-heading">Catat Pembayaran</h3>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="amount" class="mb-2.5 block text-sm font-medium text-heading">Nominal</label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-body">Rp</span>
                                            <input type="number" id="amount" name="amount" min="1" max="{{ $payableAmount }}" required
                                                value="{{ old('amount', $suggestedAmount) }}"
                                                class="block w-full rounded-base border {{ $errors->has('amount') ? 'border-danger-subtle bg-danger-soft' : 'border-default-medium bg-neutral-secondary-medium' }} px-3 py-2.5 ps-10 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">
                                        </div>
                                        <p class="mt-2 text-xs text-body">Maksimal {{ rupiah($payableAmount) }}{{ $paidAmount === 0 && $order->down_payment > 0 ? ' · DP yang disepakati '.rupiah($order->down_payment) : '' }}</p>
                                        @error('amount')
                                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="method" class="mb-2.5 block text-sm font-medium text-heading">Metode</label>
                                        <select id="method" name="method" required
                                            class="block w-full rounded-base border {{ $errors->has('method') ? 'border-danger-subtle bg-danger-soft' : 'border-default-medium bg-neutral-secondary-medium' }} px-3 py-2.5 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">
                                            @foreach (\App\Models\Payment::METHODS as $methodValue => $methodLabel)
                                                <option value="{{ $methodValue }}" @selected(old('method', 'transfer') === $methodValue)>{{ $methodLabel }}</option>
                                            @endforeach
                                        </select>
                                        @error('method')
                                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <x-photo-upload name="proof" label="Bukti pembayaran (wajib untuk transfer dan dompet digital)" />
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="note" class="mb-2.5 block text-sm font-medium text-heading">Catatan <span class="font-normal text-body">(opsional)</span></label>
                                        <input type="text" id="note" name="note" maxlength="500" value="{{ old('note') }}" placeholder="Contoh: DP via BRI a.n. Siti"
                                            class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                        <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i> Catat Pembayaran
                                    </button>
                                </div>
                            </form>
                        @endcan

                        {{-- Tukang: mulai kerjakan dan tandai selesai (hanya jika sisa = 0) --}}
                        @if ($order->isAssignedTo(auth()->user()) && in_array($order->status, [\App\Enums\OrderStatus::Agreed, \App\Enums\OrderStatus::Processing], true))
                            <div class="mt-5 flex flex-col gap-3 border-t border-default pt-5 sm:flex-row sm:items-center sm:justify-between">
                                @error('complete')
                                    <p class="text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror

                                @if ($order->status === \App\Enums\OrderStatus::Agreed)
                                    <p class="text-sm text-body">Kesepakatan sudah tercatat. Mulai pekerjaan saat Anda tiba di lokasi.</p>
                                    <form method="POST" action="{{ route('orders.start', $order) }}">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                            <i class="fa-solid fa-person-digging" aria-hidden="true"></i> Mulai Kerjakan
                                        </button>
                                    </form>
                                @else
                                    @php
                                        $hasPendingChange = $order->changeRequests->contains->isPending();
                                    @endphp
                                    <p class="text-sm text-body">
                                        @if ($hasPendingChange)
                                            Masih ada permintaan perubahan yang menunggu tanggapan pelanggan.
                                        @elseif ($remainingAmount === 0)
                                            Pembayaran sudah lunas. Tandai selesai setelah pelanggan memeriksa hasil pekerjaan.
                                        @else
                                            Pesanan bisa diselesaikan setelah sisa pembayaran {{ rupiah($remainingAmount) }} lunas dan dikonfirmasi.
                                        @endif
                                    </p>
                                    <form method="POST" action="{{ route('orders.complete', $order) }}">
                                        @csrf
                                        <button type="submit" @disabled($remainingAmount !== 0 || $hasPendingChange)
                                            class="inline-flex items-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium disabled:cursor-not-allowed disabled:bg-neutral-tertiary disabled:text-fg-disabled">
                                            <i class="fa-solid {{ $remainingAmount === 0 && ! $hasPendingChange ? 'fa-flag-checkered' : 'fa-lock' }}" aria-hidden="true"></i> Tandai Selesai
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </section>
                @endif

                {{-- Permintaan perubahan: disetujui = total kesepakatan bertambah --}}
                @php
                    $canRequestChange = auth()->user()->can('requestChange', $order);
                    $canRespondToChange = auth()->user()->can('respondToChange', $order);
                @endphp
                @if ($order->changeRequests->isNotEmpty() || $canRequestChange)
                    <section id="perubahan" class="scroll-mt-20 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                        <h2 class="mb-1 text-lg font-semibold text-heading">Permintaan Perubahan</h2>
                        <p class="mb-4 text-sm text-body">
                            Pekerjaan atau biaya tambahan yang ditemukan di lapangan. Jika disetujui pelanggan, total kesepakatan bertambah.
                        </p>

                        @error('change')
                            <p class="mb-3 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror

                        @if ($order->changeRequests->isNotEmpty())
                            <ul role="list" class="flex flex-col gap-3">
                                @foreach ($order->changeRequests as $changeRequest)
                                    <li class="flex flex-col gap-4 rounded-base border border-default bg-neutral-primary p-4 sm:flex-row">
                                        @if ($changeRequest->photo_path)
                                            <a href="{{ Storage::disk('public')->url($changeRequest->photo_path) }}" target="_blank" rel="noopener" class="shrink-0">
                                                <img src="{{ Storage::disk('public')->url($changeRequest->photo_path) }}" alt="Foto bukti: {{ $changeRequest->title }}"
                                                    class="h-24 w-full rounded-sm object-cover sm:w-32">
                                            </a>
                                        @endif
                                        <div class="min-w-0 flex-1 text-sm">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-semibold text-heading">{{ $changeRequest->title }}</span>
                                                <x-status-badge :status="$changeRequest->status" class="text-xs" />
                                            </div>
                                            <p class="mt-1 text-lg font-bold text-heading">+ {{ rupiah($changeRequest->amount) }}
                                                @if ($changeRequest->extra_days)
                                                    <span class="text-sm font-normal text-body">&middot; +{{ $changeRequest->extra_days }} hari</span>
                                                @endif
                                            </p>
                                            <p class="mt-1 whitespace-pre-line text-body">{{ $changeRequest->reason }}</p>
                                            <p class="mt-2 text-xs text-body">
                                                Diajukan {{ $changeRequest->created_at?->format('d M Y, H:i') }}
                                                @if ($changeRequest->responded_at)
                                                    &middot; ditanggapi {{ $changeRequest->responded_at->format('d M Y, H:i') }}
                                                @endif
                                            </p>

                                            @if ($changeRequest->isPending() && $canRespondToChange)
                                                <div class="mt-3 flex flex-wrap gap-2">
                                                    <form method="POST" action="{{ route('orders.change-requests.approve', [$order, $changeRequest]) }}"
                                                        onsubmit="return confirm(@js('Setujui biaya tambahan '.rupiah($changeRequest->amount).'? Total kesepakatan menjadi '.rupiah((int) $order->agreed_price + $changeRequest->amount).'.'))">
                                                        @csrf
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-2 rounded-base bg-brand px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                                            <i class="fa-solid fa-check" aria-hidden="true"></i> Setujui
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('orders.change-requests.reject', [$order, $changeRequest]) }}">
                                                        @csrf
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-2 rounded-base border border-default-medium bg-neutral-secondary-medium px-4 py-2 text-sm font-medium text-heading hover:bg-danger-soft hover:text-fg-danger">
                                                            <i class="fa-solid fa-xmark" aria-hidden="true"></i> Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($canRequestChange)
                            <form method="POST" action="{{ route('orders.change-requests.store', $order) }}" enctype="multipart/form-data"
                                class="mt-5 flex flex-col gap-4 border-t border-default pt-5">
                                @csrf
                                <h3 class="text-sm font-semibold text-heading">Ajukan Perubahan</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="change_title" class="mb-2.5 block text-sm font-medium text-heading">Judul</label>
                                        <input type="text" id="change_title" name="title" maxlength="255" required value="{{ old('title') }}"
                                            placeholder="Contoh: Kayu reng atap lapuk perlu diganti"
                                            class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">
                                        @error('title')
                                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="change_amount" class="mb-2.5 block text-sm font-medium text-heading">Biaya tambahan</label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-body">Rp</span>
                                            <input type="number" id="change_amount" name="amount" min="1" step="500" required value="{{ old('amount') }}"
                                                class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 ps-10 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">
                                        </div>
                                        @error('amount')
                                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="change_days" class="mb-2.5 block text-sm font-medium text-heading">Tambahan hari <span class="font-normal text-body">(opsional)</span></label>
                                        <input type="number" id="change_days" name="extra_days" min="1" max="365" value="{{ old('extra_days') }}"
                                            class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">
                                        @error('extra_days')
                                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="change_reason" class="mb-2.5 block text-sm font-medium text-heading">Alasan</label>
                                        <textarea id="change_reason" name="reason" rows="3" maxlength="2000" required
                                            placeholder="Jelaskan temuan di lapangan dan kenapa perlu dikerjakan."
                                            class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">{{ old('reason') }}</textarea>
                                        @error('reason')
                                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <x-photo-upload name="photo" label="Foto bukti temuan (wajib)" />
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim ke Pelanggan
                                    </button>
                                </div>
                            </form>
                        @endif
                    </section>
                @endif

                {{-- Linimasa (Timeline Flowbite): pengajuan, catatan tukang, dan peristiwa otomatis --}}
                <section id="linimasa" class="scroll-mt-20 rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-5 text-lg font-semibold text-heading">Linimasa Pekerjaan</h2>

                    <ol class="relative ms-3 border-s border-default">
                        <li class="mb-8 ms-6">
                            <span class="absolute -inset-s-3 flex size-6 items-center justify-center rounded-full bg-neutral-tertiary ring-8 ring-neutral-primary-soft">
                                <i class="fa-solid fa-paper-plane text-2xs text-heading" aria-hidden="true"></i>
                            </span>
                            <h3 class="mb-1 font-semibold text-heading">Pesanan diajukan</h3>
                            <time datetime="{{ $order->created_at?->toIso8601String() }}" class="mb-2 block text-sm leading-none text-body">
                                {{ $order->created_at?->format('d M Y, H:i') }} &middot; {{ $order->customer->name }}
                            </time>
                        </li>

                        @foreach ($order->progressLogs as $log)
                            <li class="{{ $loop->last ? '' : 'mb-8' }} ms-6">
                                <span class="absolute -inset-s-3 flex size-6 items-center justify-center rounded-full ring-8 ring-neutral-primary-soft {{ $log->isSystem() ? 'bg-neutral-tertiary' : 'bg-brand-softer' }}">
                                    <i class="fa-solid {{ $log->isSystem() ? 'fa-circle-info text-heading' : 'fa-helmet-safety text-fg-brand' }} text-2xs" aria-hidden="true"></i>
                                </span>
                                <h3 class="mb-1 flex flex-wrap items-center gap-2 font-semibold text-heading">
                                    {{ $log->title }}
                                    @if ($loop->last && $order->status !== \App\Enums\OrderStatus::Completed)
                                        <span class="rounded-sm bg-brand-softer px-2 py-0.5 text-xs font-medium text-fg-brand-strong">Terbaru</span>
                                    @endif
                                </h3>
                                <time datetime="{{ $log->created_at?->toIso8601String() }}" class="mb-2 block text-sm leading-none text-body">
                                    {{ $log->created_at?->format('d M Y, H:i') }}@if ($log->user) &middot; {{ $log->user->name }}@endif
                                </time>
                                @if ($log->note)
                                    <p class="whitespace-pre-line text-sm text-body">{{ $log->note }}</p>
                                @endif
                                @if ($log->photo_path)
                                    <a href="{{ Storage::disk('public')->url($log->photo_path) }}" target="_blank" rel="noopener" class="mt-3 inline-block">
                                        <img src="{{ Storage::disk('public')->url($log->photo_path) }}" alt="Foto: {{ $log->title }}"
                                            class="max-h-48 rounded-base border border-default object-cover">
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ol>

                    @can('logProgress', $order)
                        <form method="POST" action="{{ route('orders.progress.store', $order) }}" enctype="multipart/form-data"
                            class="mt-6 flex flex-col gap-4 border-t border-default pt-5">
                            @csrf
                            <h3 class="text-sm font-semibold text-heading">Tambah Perkembangan</h3>
                            <div>
                                <label for="progress_title" class="mb-2.5 block text-sm font-medium text-heading">Judul</label>
                                <input type="text" id="progress_title" name="progress_title" maxlength="255" required
                                    value="{{ old('progress_title') }}" placeholder="Contoh: Rangka atap selesai dipasang"
                                    class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">
                                @error('progress_title')
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="progress_note" class="mb-2.5 block text-sm font-medium text-heading">Catatan <span class="font-normal text-body">(opsional)</span></label>
                                <textarea id="progress_note" name="progress_note" rows="2" maxlength="2000"
                                    class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs focus:border-brand focus:ring-brand">{{ old('progress_note') }}</textarea>
                                @error('progress_note')
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                            </div>
                            <x-photo-upload name="progress_photo" label="Foto perkembangan (opsional)" />
                            <div class="flex justify-end">
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah ke Linimasa
                                </button>
                            </div>
                        </form>
                    @endcan
                </section>

                {{-- Ulasan: hanya untuk pesanan selesai, satu kali per pesanan --}}
                @if ($order->review)
                    <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                        <h2 class="mb-3 text-lg font-semibold text-heading">Ulasan Pelanggan</h2>
                        <x-rating-stars :rating="$order->review->rating" />
                        @if ($order->review->comment)
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-heading">{{ $order->review->comment }}</p>
                        @endif
                        <p class="mt-2 text-xs text-body">Diberikan {{ $order->review->created_at?->format('d M Y') }}</p>
                    </section>
                @elseif (auth()->user()->can('review', $order))
                    <section class="rounded-base border border-brand bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                        <h2 class="mb-1 text-lg font-semibold text-heading">Beri Ulasan</h2>
                        <p class="mb-4 text-sm text-body">
                            Pekerjaan sudah selesai. Bagaimana hasil kerja {{ $order->worker->user->name }}?
                            Ulasan hanya bisa diberikan satu kali dan akan tampil di profil tukang.
                        </p>

                        <form method="POST" action="{{ route('orders.review.store', $order) }}" class="flex flex-col gap-4">
                            @csrf

                            <fieldset>
                                <legend class="mb-2 text-sm font-medium text-heading">Penilaian</legend>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ([5 => 'Sangat baik', 4 => 'Baik', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Buruk'] as $stars => $starLabel)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $stars }}" class="peer sr-only" required
                                                @checked((int) old('rating') === $stars)>
                                            <span class="flex flex-col items-center gap-1 rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2 text-xs text-body peer-checked:border-brand peer-checked:bg-brand-softer peer-checked:text-heading peer-focus-visible:ring-4 peer-focus-visible:ring-brand-medium">
                                                <x-rating-stars :rating="$stars" class="pointer-events-none [&>span]:hidden" />
                                                {{ $starLabel }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('rating')
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                                @error('order_id')
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div>
                                <label for="comment" class="mb-2.5 block text-sm font-medium text-heading">Ceritakan pengalaman Anda <span class="font-normal text-body">(opsional)</span></label>
                                <textarea id="comment" name="comment" rows="4" maxlength="2000"
                                    placeholder="Misalnya ketepatan waktu, kerapian hasil, dan kejelasan komunikasi."
                                    class="block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                                    <i class="fa-solid fa-star" aria-hidden="true"></i> Kirim Ulasan
                                </button>
                            </div>
                        </form>
                    </section>
                @endif
            </div>

            <aside class="flex flex-col gap-6">
                <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-4 text-lg font-semibold text-heading">Lokasi</h2>
                    <dl class="flex flex-col gap-3 text-sm">
                        <div>
                            <dt class="text-body">Alamat</dt>
                            <dd class="whitespace-pre-line font-medium text-heading">{{ $order->address }}</dd>
                        </div>
                        @if ($order->district)
                            <div>
                                <dt class="text-body">Kecamatan</dt>
                                <dd class="font-medium text-heading">{{ $order->district->name }}</dd>
                            </div>
                        @endif
                        @if ($order->latitude !== null)
                            <div>
                                <dt class="text-body">Titik peta</dt>
                                <dd>
                                    <a href="https://www.openstreetmap.org/?mlat={{ $order->latitude }}&mlon={{ $order->longitude }}#map=17/{{ $order->latitude }}/{{ $order->longitude }}"
                                        target="_blank" rel="noopener" class="font-medium text-fg-brand hover:underline">
                                        {{ $order->latitude }}, {{ $order->longitude }} <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                                    </a>
                                </dd>
                            </div>
                        @endif
                        @if ($order->contact_name)
                            <div>
                                <dt class="text-body">Penerima di lokasi</dt>
                                <dd class="font-medium text-heading">{{ $order->contact_name }} &middot; {{ $order->contact_phone }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                    <h2 class="mb-4 text-lg font-semibold text-heading">Jadwal &amp; Biaya</h2>
                    <dl class="flex flex-col gap-3 text-sm">
                        <div>
                            <dt class="text-body">Tanggal yang diinginkan</dt>
                            <dd class="font-medium text-heading">{{ $order->scheduled_date?->translatedFormat('d F Y') ?? 'Belum ditentukan' }}</dd>
                        </div>
                        <div>
                            <dt class="text-body">Acuan harga</dt>
                            <dd class="font-medium text-heading">
                                @if ($order->priceReference)
                                    {{ $order->priceReference->name }}:
                                    {{ rupiah($order->priceReference->min_price) }} – {{ rupiah($order->priceReference->max_price) }}
                                    {{ $order->priceReference->unitLabel() }}
                                @else
                                    Belum dipilih
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-body">Harga disepakati</dt>
                            <dd class="font-medium text-heading">{{ $order->agreed_price !== null ? rupiah($order->agreed_price) : 'Belum disepakati' }}</dd>
                        </div>
                    </dl>
                </section>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Penawaran terkunci: tombol "Setujui Penawaran" baru aktif setelah semua saran dicentang.
        // Server (AcceptOfferRequest) memeriksa aturan yang sama.
        (() => {
            const form = document.querySelector('[data-offer-form]');

            if (!form) {
                return;
            }

            const boxes = [...form.querySelectorAll('[data-offer-note]')];
            const button = form.querySelector('[data-offer-accept]');
            const icon = form.querySelector('[data-offer-accept-icon]');
            const progress = form.querySelector('[data-offer-progress]');
            const badge = document.querySelector('[data-offer-lock-badge]');
            const alreadyAcknowledged = {{ $order->survey?->technicalNotes->filter->isAcknowledged()->count() ?? 0 }};
            const total = {{ $order->survey?->technicalNotes->count() ?? 0 }};

            function update() {
                const checked = boxes.filter((box) => box.checked).length;
                const locked = checked < boxes.length;

                button.disabled = locked;
                icon.className = `fa-solid ${locked ? 'fa-lock' : 'fa-handshake'}`;
                if (total > 0) {
                    progress.textContent = `${alreadyAcknowledged + checked}/${total} saran dicentang`;
                }

                if (badge) {
                    badge.className = `inline-flex items-center gap-1.5 rounded-sm px-2.5 py-1 text-xs font-medium ${locked ? 'bg-warning-soft text-fg-warning' : 'bg-success-soft text-fg-success-strong'}`;
                    badge.querySelector('i').className = `fa-solid ${locked ? 'fa-lock' : 'fa-lock-open'}`;
                    badge.querySelector('span').textContent = locked ? 'Penawaran terkunci' : 'Siap disetujui';
                }
            }

            boxes.forEach((box) => box.addEventListener('change', update));
            update();
        })();
    </script>
@endpush
