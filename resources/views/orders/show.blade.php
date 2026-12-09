@extends('layouts.app')

@section('title', 'Pesanan MNK-'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT))
@section('main-class', 'flex-1 bg-krem')
@include('partials.public-navbar-sections')

@section('content')
    @php
        $orderCode = 'MNK-'.str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
        $isAssignedWorker = auth()->id() === $order->worker->user->id;
        $nextStep = match ($order->status) {
            \App\Enums\OrderStatus::Draft => 'Lengkapi pengajuan sebelum pekerjaan dikirim ke tukang.',
            \App\Enums\OrderStatus::Pending => $isAssignedWorker
                ? 'Tinjau kebutuhan pelanggan dan berikan respons atas pengajuan ini.'
                : 'Tukang akan meninjau kebutuhan dan menyiapkan penawaran.',
            \App\Enums\OrderStatus::Approved => $isAssignedWorker
                ? ($order->offer
                    ? 'Penawaran sudah dikirim. Tunggu pelanggan meninjau dan menyetujuinya.'
                    : 'Siapkan rincian biaya agar pelanggan dapat meninjau penawaran.')
                : ($order->offer
                    ? 'Tinjau rincian penawaran dan saran teknis sebelum menyetujuinya.'
                    : 'Tukang sedang meninjau kebutuhan dan menyiapkan penawaran.'),
            \App\Enums\OrderStatus::Agreed => $isAssignedWorker
                ? 'Mulai pekerjaan dan catat perkembangannya melalui linimasa.'
                : 'Catat pembayaran sesuai kesepakatan agar pekerjaan dapat dimulai.',
            \App\Enums\OrderStatus::Processing => $isAssignedWorker
                ? 'Perbarui linimasa pekerjaan dan konfirmasi pembayaran yang diterima.'
                : 'Pantau perkembangan pekerjaan dan pembayaran melalui halaman ini.',
            \App\Enums\OrderStatus::Completed => $order->review
                ? 'Pekerjaan sudah selesai. Terima kasih telah menggunakan Menukang.'
                : ($isAssignedWorker
                    ? 'Pekerjaan selesai. Pelanggan dapat memberikan ulasan di halaman ini.'
                    : 'Pekerjaan sudah selesai. Bagikan pengalaman Anda melalui ulasan.'),
            \App\Enums\OrderStatus::Rejected => 'Pengajuan ini ditolak. Hubungi tukang jika perlu klarifikasi.',
            \App\Enums\OrderStatus::Cancelled => 'Pengajuan ini telah dibatalkan.',
        };
        $priceTotal = $order->priceSummaryTotal();
        $confirmedAmount = $order->paidAmount();
        $pendingAmount = $order->pendingPaymentAmount();
        $remainingAmount = max(0, $priceTotal - $confirmedAmount);
        $downPayment = (int) ($order->offer?->down_payment ?? $order->down_payment ?? 0);
        $canConfirmPayment = auth()->user()->can('confirmPayment', $order);
    @endphp

    <div class="order-page mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <header class="flex flex-col gap-3 border border-brand/20 bg-white/50 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">{{ $orderCode }}</p>
                <h1 class="mt-1 font-raleway text-3xl font-extrabold leading-tight tracking-tight text-hijau-gelap sm:text-4xl">{{ $order->title }}</h1>
                <p class="mt-2 text-sm text-neutral-600">
                    Diajukan {{ $order->created_at?->format('d M Y, H:i') }} untuk
                    <a href="{{ route('workers.show', $order->worker) }}" class="font-semibold text-brand hover:underline">{{ $order->worker->user->name }}</a>
                    &middot; {{ $order->worker->workerType->name }}
                </p>
            </div>
            @if ($order->status === \App\Enums\OrderStatus::Pending)
                <span class="self-start border border-amber-700/25 bg-amber-100/70 px-3 py-2 text-sm font-semibold text-amber-900">
                    Menunggu respons
                </span>
            @else
                <x-status-badge :status="$order->status" class="self-start" />
            @endif
        </header>

        <section class="border border-brand bg-brand p-5 text-white sm:p-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-white/75">Langkah berikutnya</p>
            <h2 class="mt-2 font-raleway text-xl font-bold sm:text-2xl">Yang perlu dilakukan sekarang</h2>
            <p class="mt-2 text-sm leading-relaxed text-white/90">{{ $nextStep }}</p>
        </section>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="flex flex-col gap-6 lg:col-span-2">
                <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                    <div class="mb-5">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">01 / Informasi pekerjaan</p>
                        <h2 class="mt-2 font-raleway text-xl font-bold text-hijau-gelap">Rincian pekerjaan</h2>
                    </div>

                    <dl class="mb-5 grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-neutral-600">Pelanggan</dt>
                            <dd class="mt-1 font-semibold text-hijau-gelap">{{ $order->customer->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-neutral-600">Mitra tukang</dt>
                            <dd class="mt-1 font-semibold text-hijau-gelap">{{ $order->worker->user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-neutral-600">Lokasi</dt>
                            <dd class="mt-1 font-medium text-hijau-gelap">
                                {{ $order->address }}{{ $order->district ? ', '.$order->district->name : '' }}, Pekanbaru
                            </dd>
                            @if ($order->latitude !== null)
                                <dd class="mt-1">
                                    <a href="https://www.openstreetmap.org/?mlat={{ $order->latitude }}&mlon={{ $order->longitude }}#map=17/{{ $order->latitude }}/{{ $order->longitude }}"
                                        target="_blank" rel="noopener" class="text-xs font-semibold text-brand hover:underline">
                                        Lihat titik lokasi <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </a>
                                </dd>
                            @endif
                        </div>
                        <div>
                            <dt class="text-neutral-600">Material</dt>
                            <dd class="mt-1 font-medium text-hijau-gelap">
                                {{ $order->materialByLabel() ?? $order->offer?->materialByLabel() ?? 'Belum ditentukan' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-neutral-600">Jadwal yang diinginkan</dt>
                            <dd class="mt-1 font-medium text-hijau-gelap">{{ $order->scheduled_date?->translatedFormat('d F Y') ?? 'Belum ditentukan' }}</dd>
                        </div>
                        @if ($order->contact_name)
                            <div>
                                <dt class="text-neutral-600">Penerima di lokasi</dt>
                                <dd class="mt-1 font-medium text-hijau-gelap">{{ $order->contact_name }} &middot; {{ $order->contact_phone }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($detailRows !== [])
                        <dl class="mb-5 grid gap-4 border-t border-brand/15 pt-5 text-sm sm:grid-cols-2">
                            @foreach ($detailRows as $row)
                                <div>
                                    <dt class="text-neutral-600">{{ $row['label'] }}</dt>
                                    <dd class="mt-1 font-medium text-hijau-gelap">{{ $row['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif

                    <h3 class="mb-1 text-sm font-semibold text-hijau-gelap">Deskripsi</h3>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-neutral-700">{{ $order->description }}</p>

                    <div class="mt-5 border-t border-brand/15 pt-5">
                        <h3 class="mb-4 text-sm font-semibold text-hijau-gelap">Foto kondisi</h3>

                        @if ($order->photos->isEmpty())
                            <x-empty-state icon="fa-solid fa-images" title="Belum ada foto" message="Pesanan ini belum memiliki foto." />
                        @else
                            <div class="grid gap-4 sm:grid-cols-2">
                                @foreach ($order->photos as $photo)
                                    <figure class="overflow-hidden border border-brand/20 bg-white">
                                        <a href="{{ Storage::disk('public')->url($photo->path) }}" target="_blank" rel="noopener">
                                            <img src="{{ Storage::disk('public')->url($photo->path) }}" alt="{{ $photo->kindLabel() }}"
                                                class="aspect-4/3 w-full object-cover">
                                        </a>
                                        <figcaption class="p-3 text-sm font-medium text-hijau-gelap">{{ $photo->kindLabel() }}</figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        @endif
                    </div>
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
                    <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                        <h2 class="mb-4 font-raleway text-xl font-bold text-hijau-gelap">Hasil Survei</h2>

                        <dl class="grid gap-4 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="text-neutral-600">Jadwal survei</dt>
                                <dd class="font-medium text-hijau-gelap">{{ $survey->scheduled_at?->format('d M Y, H:i') ?? 'Belum dijadwalkan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-neutral-600">Dilakukan</dt>
                                <dd class="font-medium text-hijau-gelap">{{ $survey->surveyed_at?->format('d M Y, H:i') ?? 'Belum' }}</dd>
                            </div>
                            <div>
                                <dt class="text-neutral-600">Biaya survei</dt>
                                <dd class="font-medium text-hijau-gelap">
                                    {{ $survey->fee > 0 ? rupiah($survey->fee) : 'Gratis' }}
                                    @if ($survey->fee > 0 && $survey->fee_deducted)
                                        <span class="block text-xs font-normal text-neutral-600">Dipotong dari biaya pekerjaan jika penawaran disetujui</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        @if ($survey->findings)
                            <h3 class="mb-1 mt-5 text-sm font-medium text-neutral-600">Temuan di lokasi</h3>
                            <p class="whitespace-pre-line text-sm leading-relaxed text-hijau-gelap">{{ $survey->findings }}</p>
                        @endif

                        @if (! $offer && $notes->isNotEmpty())
                            <h3 class="mb-3 mt-5 text-sm font-semibold text-hijau-gelap">Saran teknis ({{ $notes->count() }})</h3>
                            @include('orders.technical-notes', ['notes' => $notes, 'interactive' => false])
                        @endif
                    </section>
                @endif

                @if ($offer)
                    <section class="border {{ $canAccept ? 'border-brand' : 'border-brand/20' }} bg-white/50 p-5 sm:p-6"
                        @if ($canAccept) x-data="offerAcceptance(@js(['acknowledged' => $acknowledgedCount, 'total' => $notes->count()]))" @endif>
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">02 / Rincian penawaran</p>
                                <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Penawaran dari {{ $order->worker->user->name }}</h2>
                                <p class="mt-1 text-sm text-neutral-600">
                                    @if ($offer->isApproved())
                                        Disetujui pada {{ $offer->approved_at->format('d M Y, H:i') }}. Kesepakatan ini tidak bisa diubah.
                                    @else
                                        Diperbarui {{ $offer->updated_at?->format('d M Y, H:i') }}.
                                    @endif
                                </p>
                            </div>

                            @if ($offer->isApproved())
                                <span class="inline-flex items-center gap-1.5 bg-emerald-100/70 px-2.5 py-1 text-xs font-medium text-emerald-900">
                                    <i class="fa-solid fa-lock" aria-hidden="true"></i> Disepakati &middot; terkunci
                                </span>
                            @elseif ($order->status === \App\Enums\OrderStatus::Approved)
                                <span @if ($canAccept) :class="locked ? 'bg-amber-100/70 text-amber-900' : 'bg-emerald-100/70 text-emerald-900'" @endif
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium {{ $lockedByNotes ? 'bg-amber-100/70 text-amber-900' : 'bg-emerald-100/70 text-emerald-900' }}">
                                    <i class="fa-solid {{ $lockedByNotes ? 'fa-lock' : 'fa-lock-open' }}"
                                        @if ($canAccept) :class="{ 'fa-lock': locked, 'fa-lock-open': ! locked }" @endif aria-hidden="true"></i>
                                    <span @if ($canAccept) x-text="locked ? 'Penawaran terkunci' : 'Siap disetujui'" @endif>{{ $lockedByNotes ? 'Penawaran terkunci' : 'Siap disetujui' }}</span>
                                </span>
                            @endif
                        </div>

                        {{-- "Total Dibayar" hanya menghitung pembayaran yang sudah dikonfirmasi tukang. --}}
                        {{-- Rincian penawaran + perubahan yang disetujui; total = total kesepakatan terbaru. --}}
                        <x-price-summary :details="$order->priceSummaryDetails()" :total="$order->priceSummaryTotal()" :dp="$offer->down_payment" :paid="$order->paidAmount()" />

                        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-neutral-600">Material ditanggung</dt>
                                <dd class="font-medium text-hijau-gelap">{{ $offer->materialByLabel() ?? 'Belum ditentukan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-neutral-600">Perkiraan lama pengerjaan</dt>
                                <dd class="font-medium text-hijau-gelap">{{ $offer->estimated_days ? $offer->estimated_days.' hari' : 'Belum ditentukan' }}</dd>
                            </div>
                            @if ($survey && $survey->fee > 0 && $survey->fee_deducted)
                                <div class="sm:col-span-2">
                                    <dt class="text-neutral-600">Biaya survei</dt>
                                    <dd class="font-medium text-hijau-gelap">{{ rupiah($survey->fee) }} dipotong dari total biaya</dd>
                                </div>
                            @endif
                            @if ($offer->notes)
                                <div class="sm:col-span-2">
                                    <dt class="text-neutral-600">Catatan tukang</dt>
                                    <dd class="whitespace-pre-line text-hijau-gelap">{{ $offer->notes }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($canMakeOffer)
                            <div class="mt-4 flex justify-end border-t border-brand/20 pt-4">
                                <a href="{{ route('orders.offer.edit', $order) }}"
                                    class="ui-btn ui-btn-outline">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Ubah Penawaran
                                </a>
                            </div>
                        @endif

                        @if ($canAccept)
                            <form method="POST" action="{{ route('orders.offer.accept', $order) }}" @change="recount()" class="mt-5 flex flex-col gap-4 border-t border-brand/20 pt-5">
                                @csrf

                                @if ($notes->isNotEmpty())
                                    <div>
                                        <h3 class="mb-1 text-sm font-semibold text-hijau-gelap">Saran teknis ({{ $notes->count() }})</h3>
                                        <p class="mb-3 text-sm text-neutral-600">Baca dan centang semua saran sebelum menyetujui penawaran.</p>
                                        @include('orders.technical-notes', ['notes' => $notes, 'interactive' => true])
                                    </div>
                                @endif

                                @error('acknowledged')
                                    <p class="text-sm text-red-800">{{ $message }}</p>
                                @enderror
                                @error('acknowledged.*')
                                    <p class="text-sm text-red-800">{{ $message }}</p>
                                @enderror

                                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="text-sm text-neutral-600" x-text="progressText" aria-live="polite">
                                        @if ($notes->isNotEmpty())
                                            {{ $acknowledgedCount }}/{{ $notes->count() }} saran dicentang
                                        @else
                                            Setelah disetujui, kesepakatan tidak bisa diubah.
                                        @endif
                                    </p>
                                    <button type="submit" :disabled="locked" @disabled($lockedByNotes)
                                        class="ui-btn ui-btn-primary">
                                        <i class="fa-solid {{ $lockedByNotes ? 'fa-lock' : 'fa-handshake' }}" :class="{ 'fa-lock': locked, 'fa-handshake': ! locked }" aria-hidden="true"></i>
                                        Setujui Penawaran {{ rupiah($offer->total()) }}
                                    </button>
                                </div>
                            </form>
                        @elseif ($notes->isNotEmpty())
                            <div class="mt-5 border-t border-brand/20 pt-5">
                                <h3 class="mb-3 text-sm font-semibold text-hijau-gelap">Saran teknis ({{ $notes->count() }})</h3>
                                @include('orders.technical-notes', ['notes' => $notes, 'interactive' => false])
                            </div>
                        @endif
                    </section>
                @elseif ($canMakeOffer || in_array($order->status, [\App\Enums\OrderStatus::Pending, \App\Enums\OrderStatus::Approved], true))
                    <section class="flex flex-col gap-3 border border-brand/30 bg-white/50 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">02 / Rincian penawaran</p>
                            <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Belum ada penawaran</h2>
                            <p class="mt-1 text-sm text-neutral-600">
                                @if ($canMakeOffer)
                                    Susun rincian biaya untuk pesanan ini. Pelanggan akan melihatnya dan bisa langsung menyetujui.
                                @elseif ($order->status === \App\Enums\OrderStatus::Pending)
                                    Belum ada penawaran. Menunggu tanggapan tukang.
                                @else
                                    Tukang sedang menyiapkan rincian penawaran.
                                @endif
                            </p>
                        </div>
                        @if ($canMakeOffer)
                            <a href="{{ route('orders.offer.edit', $order) }}"
                                class="ui-btn ui-btn-primary shrink-0">
                                <i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i> Buat penawaran
                            </a>
                        @endif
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
                    @endphp

                    <section id="pembayaran" class="scroll-mt-20 border border-brand/20 bg-white/50 p-5 sm:p-6">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Pembayaran &amp; Pengerjaan</h2>
                                <p class="mt-1 text-sm text-neutral-600">Pembayaran dihitung lunas setelah dikonfirmasi tukang.</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium {{ $remainingAmount === 0 ? 'bg-emerald-100/70 text-emerald-900' : 'bg-amber-100/70 text-amber-900' }}">
                                <i class="fa-solid {{ $remainingAmount === 0 ? 'fa-circle-check' : 'fa-hourglass-half' }}" aria-hidden="true"></i>
                                {{ $remainingAmount === 0 ? 'Lunas' : 'Sisa '.rupiah($remainingAmount) }}
                            </span>
                        </div>

                        @if ($pendingAmount > 0)
                            <p class="mb-4 text-sm text-neutral-600">
                                <i class="fa-solid fa-clock me-1 text-amber-900" aria-hidden="true"></i>
                                {{ rupiah($pendingAmount) }} menunggu konfirmasi tukang.
                            </p>
                        @endif

                        {{-- Pelanggan mencatat pembayaran --}}
                        @can('recordPayment', $order)
                            <form method="POST" action="{{ route('orders.payments.store', $order) }}" enctype="multipart/form-data"
                                class="mt-5 flex flex-col gap-4 border-t border-brand/20 pt-5">
                                @csrf
                                <h3 class="text-sm font-semibold text-hijau-gelap">Catat Pembayaran</h3>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="amount" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Nominal</label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-neutral-600">Rp</span>
                                            <input type="number" id="amount" name="amount" min="1" max="{{ $payableAmount }}" required
                                                value="{{ old('amount', $suggestedAmount) }}"
                                                class="ui-input {{ $errors->has('amount') ? 'ui-input-error' : '' }} ps-10">
                                        </div>
                                        <p class="mt-2 text-xs text-neutral-600">Maksimal {{ rupiah($payableAmount) }}{{ $paidAmount === 0 && $order->down_payment > 0 ? ' · DP yang disepakati '.rupiah($order->down_payment) : '' }}</p>
                                        @error('amount')
                                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="method" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Metode</label>
                                        <select id="method" name="method" required
                                            class="ui-input {{ $errors->has('method') ? 'ui-input-error' : '' }}">
                                            @foreach (\App\Models\Payment::METHODS as $methodValue => $methodLabel)
                                                <option value="{{ $methodValue }}" @selected(old('method', 'transfer') === $methodValue)>{{ $methodLabel }}</option>
                                            @endforeach
                                        </select>
                                        @error('method')
                                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <x-photo-upload name="proof" label="Bukti pembayaran (wajib untuk transfer dan dompet digital)" />
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="note" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Catatan <span class="font-normal text-neutral-600">(opsional)</span></label>
                                        <input type="text" id="note" name="note" maxlength="500" value="{{ old('note') }}" placeholder="Contoh: DP via BRI a.n. Siti"
                                            class="ui-input">
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="ui-btn ui-btn-primary">
                                        <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i> Catat Pembayaran
                                    </button>
                                </div>
                            </form>
                        @endcan

                        {{-- Tukang: mulai kerjakan dan tandai selesai (hanya jika sisa = 0) --}}
                        @if ($order->isAssignedTo(auth()->user()) && in_array($order->status, [\App\Enums\OrderStatus::Agreed, \App\Enums\OrderStatus::Processing], true))
                            <div class="mt-5 flex flex-col gap-3 border-t border-brand/20 pt-5 sm:flex-row sm:items-center sm:justify-between">
                                @error('complete')
                                    <p class="text-sm text-red-800">{{ $message }}</p>
                                @enderror

                                @if ($order->status === \App\Enums\OrderStatus::Agreed)
                                    <p class="text-sm text-neutral-600">Kesepakatan sudah tercatat. Mulai pekerjaan saat Anda tiba di lokasi.</p>
                                    <form method="POST" action="{{ route('orders.start', $order) }}">
                                        @csrf
                                        <button type="submit"
                                            class="ui-btn ui-btn-primary">
                                            <i class="fa-solid fa-person-digging" aria-hidden="true"></i> Mulai Kerjakan
                                        </button>
                                    </form>
                                @else
                                    @php
                                        $hasPendingChange = $order->changeRequests->contains->isPending();
                                    @endphp
                                    <p class="text-sm text-neutral-600">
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
                                            class="ui-btn ui-btn-primary">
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
                @if ($order->changeRequests->isNotEmpty() || $canRequestChange || $order->status !== \App\Enums\OrderStatus::Draft)
                    <section id="perubahan" class="order-2 scroll-mt-20 border border-brand/20 bg-white/50 p-5 sm:p-6">
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">04 / Pekerjaan tambahan</p>
                        <h2 class="mb-1 font-raleway text-xl font-bold text-hijau-gelap">Permintaan perubahan</h2>
                        <p class="mb-4 text-sm text-neutral-600">
                            Pekerjaan atau biaya tambahan yang ditemukan di lapangan. Jika disetujui pelanggan, total kesepakatan bertambah.
                        </p>

                        @error('change')
                            <p class="mb-3 text-sm text-red-800">{{ $message }}</p>
                        @enderror

                        @if ($order->changeRequests->isNotEmpty())
                            <ul role="list" class="flex flex-col gap-3">
                                @foreach ($order->changeRequests as $changeRequest)
                                    <li class="flex flex-col gap-4 border border-brand/20 bg-white/50 p-4 sm:flex-row">
                                        @if ($changeRequest->photo_path)
                                            <a href="{{ Storage::disk('public')->url($changeRequest->photo_path) }}" target="_blank" rel="noopener" class="shrink-0">
                                                <img src="{{ Storage::disk('public')->url($changeRequest->photo_path) }}" alt="Foto bukti: {{ $changeRequest->title }}"
                                                    class="h-24 w-full object-cover sm:w-32">
                                            </a>
                                        @endif
                                        <div class="min-w-0 flex-1 text-sm">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-semibold text-hijau-gelap">{{ $changeRequest->title }}</span>
                                                <x-status-badge :status="$changeRequest->status" class="text-xs" />
                                            </div>
                                            <p class="mt-1 text-lg font-bold text-hijau-gelap">+ {{ rupiah($changeRequest->amount) }}
                                                @if ($changeRequest->extra_days)
                                                    <span class="text-sm font-normal text-neutral-600">&middot; +{{ $changeRequest->extra_days }} hari</span>
                                                @endif
                                            </p>
                                            <p class="mt-1 whitespace-pre-line text-neutral-600">{{ $changeRequest->reason }}</p>
                                            <p class="mt-2 text-xs text-neutral-600">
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
                                                            class="ui-btn ui-btn-primary">
                                                            <i class="fa-solid fa-check" aria-hidden="true"></i> Setujui
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('orders.change-requests.reject', [$order, $changeRequest]) }}">
                                                        @csrf
                                                        <button type="submit"
                                                            class="ui-btn ui-btn-outline">
                                                            <i class="fa-solid fa-xmark" aria-hidden="true"></i> Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-sm text-neutral-600">Belum ada permintaan pekerjaan tambahan.</p>
                        @endif

                        @if ($canRequestChange)
                            <form method="POST" action="{{ route('orders.change-requests.store', $order) }}" enctype="multipart/form-data"
                                class="mt-5 flex flex-col gap-4 border-t border-brand/20 pt-5">
                                @csrf
                                <h3 class="text-sm font-semibold text-hijau-gelap">Ajukan Perubahan</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="change_title" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Judul</label>
                                        <input type="text" id="change_title" name="title" maxlength="255" required value="{{ old('title') }}"
                                            placeholder="Contoh: Kayu reng atap lapuk perlu diganti"
                                            class="ui-input">
                                        @error('title')
                                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="change_amount" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Biaya tambahan</label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-neutral-600">Rp</span>
                                            <input type="number" id="change_amount" name="amount" min="1" step="500" required value="{{ old('amount') }}"
                                                class="ui-input ps-10">
                                        </div>
                                        @error('amount')
                                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="change_days" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Tambahan hari <span class="font-normal text-neutral-600">(opsional)</span></label>
                                        <input type="number" id="change_days" name="extra_days" min="1" max="365" value="{{ old('extra_days') }}"
                                            class="ui-input">
                                        @error('extra_days')
                                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="change_reason" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Alasan</label>
                                        <textarea id="change_reason" name="reason" rows="3" maxlength="2000" required
                                            placeholder="Jelaskan temuan di lapangan dan kenapa perlu dikerjakan."
                                            class="ui-input">{{ old('reason') }}</textarea>
                                        @error('reason')
                                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <x-photo-upload name="photo" label="Foto bukti temuan (wajib)" />
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="ui-btn ui-btn-primary">
                                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim ke Pelanggan
                                    </button>
                                </div>
                            </form>
                        @endif
                    </section>
                @endif

                {{-- Linimasa (Timeline Flowbite): pengajuan, catatan tukang, dan peristiwa otomatis --}}
                <section id="linimasa" class="order-1 scroll-mt-20 border border-brand/20 bg-white/50 p-5 sm:p-6">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-hijau-gelap">03 / Progress pekerjaan</p>
                    <h2 class="mb-5 font-raleway text-xl font-bold text-hijau-gelap">Linimasa pekerjaan</h2>

                    <ol class="relative ms-3 border-s border-brand/20">
                        <li class="mb-8 ms-6">
                            <span class="absolute -inset-s-3 flex size-6 items-center justify-center rounded-full bg-brand/10 ring-8 ring-white">
                                <i class="fa-solid fa-paper-plane text-2xs text-hijau-gelap" aria-hidden="true"></i>
                            </span>
                            <h3 class="mb-1 font-semibold text-hijau-gelap">Pesanan diajukan</h3>
                            <time datetime="{{ $order->created_at?->toIso8601String() }}" class="mb-2 block text-sm leading-none text-neutral-600">
                                {{ $order->created_at?->format('d M Y, H:i') }} &middot; {{ $order->customer->name }}
                            </time>
                        </li>

                        @foreach ($order->progressLogs as $log)
                            <li class="{{ $loop->last ? '' : 'mb-8' }} ms-6">
                                <span class="absolute -inset-s-3 flex size-6 items-center justify-center rounded-full ring-8 ring-white {{ $log->isSystem() ? 'bg-brand/10' : 'bg-brand/10' }}">
                                    <i class="fa-solid {{ $log->isSystem() ? 'fa-circle-info text-hijau-gelap' : 'fa-helmet-safety text-brand' }} text-2xs" aria-hidden="true"></i>
                                </span>
                                <h3 class="mb-1 flex flex-wrap items-center gap-2 font-semibold text-hijau-gelap">
                                    {{ $log->title }}
                                    @if ($loop->last && $order->status !== \App\Enums\OrderStatus::Completed)
                                        <span class="bg-brand/10 px-2 py-0.5 text-xs font-medium text-hijau-gelap">Terbaru</span>
                                    @endif
                                </h3>
                                <time datetime="{{ $log->created_at?->toIso8601String() }}" class="mb-2 block text-sm leading-none text-neutral-600">
                                    {{ $log->created_at?->format('d M Y, H:i') }}@if ($log->user) &middot; {{ $log->user->name }}@endif
                                </time>
                                @if ($log->note)
                                    <p class="whitespace-pre-line text-sm text-neutral-600">{{ $log->note }}</p>
                                @endif
                                @if ($log->photo_path)
                                    <a href="{{ Storage::disk('public')->url($log->photo_path) }}" target="_blank" rel="noopener" class="mt-3 inline-block">
                                        <img src="{{ Storage::disk('public')->url($log->photo_path) }}" alt="Foto: {{ $log->title }}"
                                            class="max-h-48 border border-brand/20 object-cover">
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ol>

                    @can('logProgress', $order)
                        <form method="POST" action="{{ route('orders.progress.store', $order) }}" enctype="multipart/form-data"
                            class="mt-6 flex flex-col gap-4 border-t border-brand/20 pt-5">
                            @csrf
                            <h3 class="text-sm font-semibold text-hijau-gelap">Tambah Perkembangan</h3>
                            <div>
                                <label for="progress_title" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Judul</label>
                                <input type="text" id="progress_title" name="progress_title" maxlength="255" required
                                    value="{{ old('progress_title') }}" placeholder="Contoh: Rangka atap selesai dipasang"
                                    class="ui-input">
                                @error('progress_title')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="progress_note" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Catatan <span class="font-normal text-neutral-600">(opsional)</span></label>
                                <textarea id="progress_note" name="progress_note" rows="2" maxlength="2000"
                                    class="ui-input">{{ old('progress_note') }}</textarea>
                                @error('progress_note')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>
                            <x-photo-upload name="progress_photo" label="Foto perkembangan (opsional)" />
                            <div class="flex justify-end">
                                <button type="submit"
                                    class="ui-btn ui-btn-primary">
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah ke Linimasa
                                </button>
                            </div>
                        </form>
                    @endcan
                </section>

                {{-- Ulasan: hanya untuk pesanan selesai, satu kali per pesanan --}}
                @if ($order->review)
                    <section class="order-3 border border-brand/20 bg-white/50 p-5 sm:p-6">
                        <h2 class="mb-3 font-raleway text-xl font-bold text-hijau-gelap">Ulasan pelanggan</h2>
                        <x-rating-stars :rating="$order->review->rating" />
                        @if ($order->review->comment)
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-hijau-gelap">{{ $order->review->comment }}</p>
                        @endif
                        <p class="mt-2 text-xs text-neutral-600">Diberikan {{ $order->review->created_at?->format('d M Y') }}</p>
                    </section>
                @elseif (auth()->user()->can('review', $order))
                    <section class="order-3 border border-brand/30 bg-white/50 p-5 sm:p-6">
                        <h2 class="mb-1 font-raleway text-xl font-bold text-hijau-gelap">Beri ulasan</h2>
                        <p class="mb-4 text-sm text-neutral-600">
                            Pekerjaan sudah selesai. Bagaimana hasil kerja {{ $order->worker->user->name }}?
                            Ulasan hanya bisa diberikan satu kali dan akan tampil di profil tukang.
                        </p>

                        <form method="POST" action="{{ route('orders.review.store', $order) }}" class="flex flex-col gap-4">
                            @csrf

                            <fieldset>
                                <legend class="mb-2 text-sm font-medium text-hijau-gelap">Penilaian</legend>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ([5 => 'Sangat baik', 4 => 'Baik', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Buruk'] as $stars => $starLabel)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $stars }}" class="peer sr-only" required
                                                @checked((int) old('rating') === $stars)>
                                            <span class="flex flex-col items-center gap-1 border border-brand/25 bg-white px-3 py-2 text-xs text-neutral-600 peer-checked:border-brand peer-checked:bg-brand/10 peer-checked:font-semibold peer-checked:text-hijau-gelap peer-focus-visible:ring-4 peer-focus-visible:ring-brand/20">
                                                <x-rating-stars :rating="$stars" class="pointer-events-none [&>span]:hidden" />
                                                {{ $starLabel }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('rating')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                                @error('order_id')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div>
                                <label for="comment" class="mb-2.5 block text-sm font-medium text-hijau-gelap">Ceritakan pengalaman Anda <span class="font-normal text-neutral-600">(opsional)</span></label>
                                <textarea id="comment" name="comment" rows="4" maxlength="2000"
                                    placeholder="Misalnya ketepatan waktu, kerapian hasil, dan kejelasan komunikasi."
                                    class="ui-input">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="ui-btn ui-btn-primary">
                                    <i class="fa-solid fa-star" aria-hidden="true"></i> Kirim Ulasan
                                </button>
                            </div>
                        </form>
                    </section>
                @endif
            </div>

            <aside class="flex flex-col gap-6">
                <section class="border border-brand/20 bg-brand/5 p-5 sm:p-6">
                    <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Ringkasan biaya</h2>
                    <dl class="mt-5 flex flex-col gap-4 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-neutral-600">{{ $order->agreed_price !== null ? 'Total kesepakatan' : 'Harga penawaran' }}</dt>
                            <dd class="text-right font-semibold text-hijau-gelap">{{ rupiah($priceTotal) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-neutral-600">Terkonfirmasi</dt>
                            <dd class="text-right font-semibold text-hijau-gelap">{{ rupiah($confirmedAmount) }}</dd>
                        </div>
                        <div class="border-t border-brand/20 pt-4">
                            <dt class="text-neutral-600">Sisa belum terkonfirmasi</dt>
                            <dd class="mt-1 font-raleway text-2xl font-bold text-hijau-gelap">{{ rupiah($remainingAmount) }}</dd>
                        </div>
                    </dl>

                    @if ($pendingAmount > 0)
                        <p class="mt-4 border-t border-brand/20 pt-4 text-sm text-neutral-700">
                            {{ rupiah($pendingAmount) }} menunggu konfirmasi tukang.
                        </p>
                    @endif

                    <p class="mt-4 text-xs leading-relaxed text-neutral-600">
                        Uang muka yang disepakati: {{ rupiah($downPayment) }}. Pembayaran tercatat dihitung setelah dikonfirmasi.
                    </p>

                    @if ($order->priceReference)
                        <p class="mt-4 border-t border-brand/20 pt-4 text-xs leading-relaxed text-neutral-600">
                            Acuan {{ $order->priceReference->name }}:
                            {{ rupiah($order->priceReference->min_price) }}–{{ rupiah($order->priceReference->max_price) }}
                            {{ $order->priceReference->unitLabel() }}.
                        </p>
                    @endif
                </section>

                <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                    <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Riwayat pembayaran</h2>

                    @if ($order->payments->isEmpty())
                        <p class="mt-4 text-sm text-neutral-600">Belum ada pembayaran tercatat.</p>
                    @else
                        <ul role="list" class="mt-4 flex flex-col divide-y divide-brand/15">
                            @foreach ($order->payments as $payment)
                                <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0">
                                    <div class="flex items-start gap-3">
                                        @if ($payment->proof_path)
                                            <a href="{{ Storage::disk('public')->url($payment->proof_path) }}" target="_blank" rel="noopener" class="shrink-0">
                                                <img src="{{ Storage::disk('public')->url($payment->proof_path) }}" alt="Bukti pembayaran {{ rupiah($payment->amount) }}"
                                                    class="h-16 w-24 border border-brand/20 object-cover">
                                            </a>
                                        @endif
                                        <div class="min-w-0 flex-1 text-sm">
                                            <p class="font-semibold text-hijau-gelap">{{ rupiah($payment->amount) }}</p>
                                            <p class="mt-1 text-xs text-neutral-600">{{ $payment->methodLabel() }} &middot; {{ $payment->created_at?->format('d M Y, H:i') }}</p>
                                            @if ($payment->note)
                                                <p class="mt-2 text-sm text-neutral-700">{{ $payment->note }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($payment->isConfirmed())
                                        <span class="text-xs font-semibold text-brand">
                                            Dikonfirmasi {{ $payment->confirmed_at->format('d M Y') }}
                                        </span>
                                    @elseif ($canConfirmPayment)
                                        <form method="POST" action="{{ route('orders.payments.confirm', [$order, $payment]) }}"
                                            onsubmit="return confirm(@js('Konfirmasi Anda sudah menerima '.rupiah($payment->amount).'? Setelah dikonfirmasi, pembayaran tidak bisa diubah.'))">
                                            @csrf
                                            <button type="submit"
                                                class="ui-btn ui-btn-outline">
                                                <i class="fa-solid fa-check" aria-hidden="true"></i> Konfirmasi diterima
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-semibold text-amber-700">Menunggu konfirmasi</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <p class="mt-4 border-t border-brand/15 pt-4 text-xs leading-relaxed text-neutral-600">
                        Pembayaran menunggu konfirmasi tidak dihitung sebagai pembayaran terkonfirmasi. Pencatatan ini bukan payment gateway.
                    </p>
                </section>
            </aside>
        </div>
    </div>
@endsection
