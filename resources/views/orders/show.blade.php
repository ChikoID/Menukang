@extends('layouts.app')

@section('title', 'Pesanan #'.$order->id)

@section('content')
    <div class="mx-auto flex max-w-5xl flex-col gap-6">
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

                        <x-price-summary :details="$offer->priceSummaryDetails()" :total="$offer->total()" :dp="$offer->down_payment" :paid="0" />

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
