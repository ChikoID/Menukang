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

                {{-- Survei, saran teknis, dan penawaran. Penawaran terkunci sampai semua saran dicentang. --}}
                @if ($survey = $order->survey)
                    @php
                        $riskClasses = [
                            'info' => 'bg-brand-softer text-fg-brand-strong',
                            'warning' => 'bg-warning-soft text-fg-warning',
                            'danger' => 'bg-danger-soft text-fg-danger-strong',
                        ];
                        $notes = $survey->technicalNotes;
                        $canAccept = auth()->user()->can('acceptOffer', $order);
                        $acknowledgedCount = $notes->filter->isAcknowledged()->count();
                    @endphp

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
                                        <span class="block text-xs font-normal text-body">Dipotong dari biaya pekerjaan jika penawaran diterima</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        @if ($survey->findings)
                            <h3 class="mb-1 mt-5 text-sm font-medium text-body">Temuan di lokasi</h3>
                            <p class="whitespace-pre-line text-sm leading-relaxed text-heading">{{ $survey->findings }}</p>
                        @endif
                    </section>

                    @if ($survey->hasOffer())
                        <section class="rounded-base border {{ $canAccept ? 'border-brand' : 'border-default' }} bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                            <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h2 class="text-lg font-semibold text-heading">Penawaran dari {{ $order->worker->user->name }}</h2>
                                    <p class="mt-1 text-sm text-body">Baca dan centang semua saran teknis sebelum menerima penawaran.</p>
                                </div>
                                @if ($order->status === \App\Enums\OrderStatus::Approved)
                                    <span data-offer-lock-badge
                                        class="inline-flex items-center gap-1.5 rounded-sm px-2.5 py-1 text-xs font-medium {{ $survey->isOfferLocked() ? 'bg-warning-soft text-fg-warning' : 'bg-success-soft text-fg-success-strong' }}">
                                        <i class="fa-solid {{ $survey->isOfferLocked() ? 'fa-lock' : 'fa-lock-open' }}" aria-hidden="true"></i>
                                        <span>{{ $survey->isOfferLocked() ? 'Penawaran terkunci' : 'Siap diterima' }}</span>
                                    </span>
                                @endif
                            </div>

                            <dl class="mb-5 grid gap-4 rounded-base bg-neutral-secondary-soft p-4 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-body">Total biaya pekerjaan</dt>
                                    <dd class="text-2xl font-bold text-heading">{{ rupiah($survey->quoted_price) }}</dd>
                                    @if ($survey->fee > 0 && $survey->fee_deducted)
                                        <dd class="text-xs text-body">Biaya survei {{ rupiah($survey->fee) }} dipotong dari total ini</dd>
                                    @endif
                                </div>
                                <div>
                                    <dt class="text-body">Uang muka (DP)</dt>
                                    <dd class="text-lg font-semibold text-heading">{{ $survey->quoted_down_payment !== null ? rupiah($survey->quoted_down_payment) : 'Tanpa DP' }}</dd>
                                    @if ($survey->quoted_down_payment !== null)
                                        <dd class="text-xs text-body">Sisa {{ rupiah(max(0, $survey->quoted_price - $survey->quoted_down_payment)) }} dibayar setelah pekerjaan selesai</dd>
                                    @endif
                                </div>
                                <div>
                                    <dt class="text-body">Material ditanggung</dt>
                                    <dd class="font-medium text-heading">{{ $survey->materialByLabel() ?? 'Belum ditentukan' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-body">Perkiraan lama pengerjaan</dt>
                                    <dd class="font-medium text-heading">{{ $survey->estimated_days ? $survey->estimated_days.' hari' : 'Belum ditentukan' }}</dd>
                                </div>
                            </dl>

                            @if ($canAccept)
                                <form method="POST" action="{{ route('orders.offer.accept', $order) }}" data-offer-form class="flex flex-col gap-4">
                                    @csrf
                            @endif

                            <h3 class="text-sm font-semibold text-heading">
                                Saran teknis ({{ $notes->count() }})
                            </h3>

                            @if ($notes->isEmpty())
                                <p class="text-sm text-body">Tidak ada saran teknis dari tukang untuk pekerjaan ini.</p>
                            @else
                                <ul role="list" class="flex flex-col gap-3">
                                    @foreach ($notes as $note)
                                        <li class="rounded-base border border-default bg-neutral-primary p-4">
                                            <label class="flex items-start gap-3 {{ $canAccept && ! $note->isAcknowledged() ? 'cursor-pointer' : '' }}">
                                                @if ($canAccept && ! $note->isAcknowledged())
                                                    <input type="checkbox" name="acknowledged[]" value="{{ $note->id }}" data-offer-note
                                                        @checked(in_array((string) $note->id, (array) old('acknowledged', []), true))
                                                        class="mt-1 size-4 shrink-0 rounded border-default-medium text-brand focus:ring-brand">
                                                @else
                                                    <i class="fa-solid {{ $note->isAcknowledged() ? 'fa-square-check text-fg-success' : 'fa-square text-fg-disabled' }} mt-1 shrink-0" aria-hidden="true"></i>
                                                @endif
                                                <span class="min-w-0 flex-1">
                                                    <span class="flex flex-wrap items-center gap-2">
                                                        <span class="font-medium text-heading">{{ $note->title }}</span>
                                                        <span class="rounded-sm px-2 py-0.5 text-xs font-medium {{ $riskClasses[$note->risk_level] ?? 'bg-neutral-tertiary text-heading' }}">{{ $note->riskLabel() }}</span>
                                                    </span>
                                                    <span class="mt-1 block whitespace-pre-line text-sm text-body">{{ $note->body }}</span>
                                                    @if ($note->isAcknowledged())
                                                        <span class="mt-2 block text-xs text-fg-success-strong">Dicentang pelanggan pada {{ $note->acknowledged_at->format('d M Y, H:i') }}</span>
                                                    @elseif ($canAccept)
                                                        <span class="mt-2 block text-xs font-medium text-heading">Saya sudah membaca dan memahami saran ini.</span>
                                                    @else
                                                        <span class="mt-2 block text-xs text-body">Belum dicentang pelanggan.</span>
                                                    @endif
                                                </span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($canAccept)
                                    @error('acknowledged')
                                        <p class="text-sm text-fg-danger-strong">{{ $message }}</p>
                                    @enderror
                                    @error('acknowledged.*')
                                        <p class="text-sm text-fg-danger-strong">{{ $message }}</p>
                                    @enderror

                                    <div class="flex flex-col-reverse gap-3 border-t border-default pt-4 sm:flex-row sm:items-center sm:justify-between">
                                        <p class="text-sm text-body" data-offer-progress aria-live="polite">
                                            {{ $acknowledgedCount }}/{{ $notes->count() }} saran dicentang
                                        </p>
                                        <button type="submit" data-offer-accept @disabled($survey->isOfferLocked())
                                            class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium disabled:cursor-not-allowed disabled:bg-neutral-tertiary disabled:text-fg-disabled">
                                            <i class="fa-solid {{ $survey->isOfferLocked() ? 'fa-lock' : 'fa-handshake' }}" data-offer-accept-icon aria-hidden="true"></i>
                                            Terima Penawaran {{ rupiah($survey->quoted_price) }}
                                        </button>
                                    </div>
                                </form>
                            @elseif ($order->agreed_price !== null)
                                <p class="mt-4 flex items-center gap-2 border-t border-default pt-4 text-sm font-medium text-fg-success-strong">
                                    <i class="fa-solid fa-handshake" aria-hidden="true"></i> Penawaran sudah diterima: {{ rupiah($order->agreed_price) }}
                                </p>
                            @endif
                        </section>
                    @endif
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
        // Penawaran terkunci: tombol "Terima Penawaran" baru aktif setelah semua saran dicentang.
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
                progress.textContent = `${alreadyAcknowledged + checked}/${total} saran dicentang`;

                if (badge) {
                    badge.className = `inline-flex items-center gap-1.5 rounded-sm px-2.5 py-1 text-xs font-medium ${locked ? 'bg-warning-soft text-fg-warning' : 'bg-success-soft text-fg-success-strong'}`;
                    badge.querySelector('i').className = `fa-solid ${locked ? 'fa-lock' : 'fa-lock-open'}`;
                    badge.querySelector('span').textContent = locked ? 'Penawaran terkunci' : 'Siap diterima';
                }
            }

            boxes.forEach((box) => box.addEventListener('change', update));
            update();
        })();
    </script>
@endpush
