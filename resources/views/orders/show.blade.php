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
