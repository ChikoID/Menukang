@extends('layouts.app')

@section('title', ($offer ? 'Ubah' : 'Buat') . ' Penawaran: ' . $order->title)
@section('main-class', 'flex-1 bg-krem')
@include('partials.public-navbar-sections')

@section('footer')
    @include('partials.brand-footer')
@endsection

@php
    $inputClass = 'ui-input';
    $errorInputClass = 'ui-input ui-input-error';
    $labelClass = 'ui-label';

    // Baris awal: input lama (setelah validasi gagal), lalu rincian tersimpan, lalu satu baris kosong.
    $rows =
        old('items') ??
        ($offer?->items
            ->map(
                fn($item) => [
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                ],
            )
            ->all() ??
            []);
    $rows = $rows === [] ? [['description' => '', 'quantity' => 1, 'unit_price' => '']] : $rows;

    // Key baris dipertahankan supaya pesan error "items.{key}.{field}" tetap di baris yang benar.
    $offerRows = collect($rows)
        ->map(fn ($row, $key): array => [
            'key' => (int) $key,
            'description' => (string) ($row['description'] ?? ''),
            'quantity' => $row['quantity'] ?? 1,
            'unit_price' => $row['unit_price'] ?? '',
            'errors' => collect(['description', 'quantity', 'unit_price'])
                ->mapWithKeys(fn (string $field): array => [$field => $errors->first("items.$key.$field")])
                ->filter()
                ->all(),
        ])
        ->values()
        ->all();
@endphp

@section('content')
    <div class="order-page mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                <li><a href="{{ route('orders.show', $order) }}" class="transition hover:text-brand">Pesanan MNK-{{ str_pad((string) $order->id, 4, '0', STR_PAD_LEFT) }}</a></li>
                <li aria-hidden="true">/</li>
                <li class="text-hijau-gelap" aria-current="page">{{ $offer ? 'Ubah' : 'Buat' }} Penawaran</li>
            </ol>
        </nav>

        <header class="border border-brand/20 bg-white/50 p-5 sm:p-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">
                {{ $offer ? 'Perbarui rincian' : 'Tanggapan tukang' }} <span class="px-1 text-brand/40">/</span>
                {{ $order->worker->workerType->name }}
            </p>
            <h1 class="mt-2 font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">
                {{ $offer ? 'Sesuaikan penawaranmu.' : 'Susun penawaran pekerjaan.' }}
            </h1>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">
                Untuk <span class="font-semibold text-hijau-gelap">{{ $order->customer->name }}</span>:
                {{ $order->title }}. Setelah pelanggan menyetujui, penawaran ini terkunci dan tidak bisa diubah.
            </p>
            @if ($order->priceReference)
                <p class="mt-4 border-t border-brand/15 pt-4 text-sm leading-relaxed text-neutral-600">
                    <i class="fa-solid fa-tags me-1 text-brand" aria-hidden="true"></i>
                    Acuan harga pilihan pelanggan: <span class="font-semibold text-hijau-gelap">{{ $order->priceReference->name }}</span>,
                    {{ rupiah($order->priceReference->min_price) }} – {{ rupiah($order->priceReference->max_price) }}
                    {{ $order->priceReference->unitLabel() }}
                </p>
            @endif
        </header>

        @if ($errors->any())
            <div role="alert"
                class="flex items-start gap-3 border border-red-700/25 bg-red-500/5 p-4 text-sm text-red-800">
                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                <span class="font-semibold">Penawaran belum tersimpan. Periksa isian yang ditandai.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.offer.update', $order) }}" class="flex flex-col gap-6"
            x-data="offerBuilder(@js([
                'rows' => $offerRows,
                'maxRows' => \App\Http\Requests\SaveOfferRequest::MAX_ITEMS,
                'downPayment' => old('down_payment', $offer?->down_payment ?? 0),
            ]))">
            @csrf
            @method('PUT')

            <section class="border border-brand/20 bg-white/50">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-brand/15 p-5 sm:p-6">
                    <div>
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">01 / Rincian penawaran</p>
                        <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Rincian biaya pekerjaan</h2>
                        <p class="mt-1 text-sm leading-relaxed text-neutral-600">
                            Jasa, material, sewa alat, dan biaya lain. Maksimal
                            {{ \App\Http\Requests\SaveOfferRequest::MAX_ITEMS }} baris.
                        </p>
                    </div>
                    <button type="button" @click="addRow()" :disabled="! canAdd"
                        class="ui-btn ui-btn-outline">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah baris
                    </button>
                </div>

                @error('items')
                    <p class="px-5 pt-4 text-sm text-red-800">{{ $message }}</p>
                @enderror

                <div class="overflow-x-auto">
                    <table class="w-full min-w-160 text-left text-sm text-neutral-700">
                        <thead class="border-b border-brand/20 bg-brand/5 text-hijau-gelap">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold">Keterangan</th>
                                <th scope="col" class="w-24 px-4 py-3 font-semibold">Jumlah</th>
                                <th scope="col" class="w-44 px-4 py-3 font-semibold">Harga satuan</th>
                                <th scope="col" class="w-36 px-4 py-3 text-right font-semibold">Subtotal</th>
                                <th scope="col" class="w-12 px-4 py-3"><span class="sr-only">Hapus</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="row in rows" :key="row.key">
                                <tr data-row class="border-b border-brand/15 align-top">
                                    <td class="px-4 py-3">
                                        <input type="text" :name="`items[${row.key}][description]`" x-model="row.description"
                                            aria-label="Keterangan" placeholder="Contoh: Jasa pangkas pohon" maxlength="255"
                                            :class="row.errors.description ? @js($errorInputClass) : @js($inputClass)">
                                        <p x-show="row.errors.description" x-text="row.errors.description" class="mt-1 text-xs text-red-800"></p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number" :name="`items[${row.key}][quantity]`" x-model="row.quantity"
                                            aria-label="Jumlah" min="1" max="10000"
                                            :class="row.errors.quantity ? @js($errorInputClass) : @js($inputClass)">
                                        <p x-show="row.errors.quantity" x-text="row.errors.quantity" class="mt-1 text-xs text-red-800"></p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="relative">
                                            <span
                                                class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-neutral-500">Rp</span>
                                            <input type="number" :name="`items[${row.key}][unit_price]`" x-model="row.unit_price"
                                                aria-label="Harga satuan" min="0" step="500" placeholder="0"
                                                :class="(row.errors.unit_price ? @js($errorInputClass) : @js($inputClass)) + ' ps-10'">
                                        </div>
                                        <p x-show="row.errors.unit_price" x-text="row.errors.unit_price" class="mt-1 text-xs text-red-800"></p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-5 text-right font-semibold text-hijau-gelap"
                                        x-text="formatRupiah(subtotal(row))">Rp 0</td>
                                    <td class="px-4 py-3">
                                        <button type="button" @click="removeRow(row.key)" :disabled="rows.length === 1" title="Hapus baris"
                                            class="inline-flex size-10 items-center justify-center text-neutral-500 transition hover:bg-red-500/5 hover:text-red-800 focus:outline-none focus:ring-4 focus:ring-red-700/10 disabled:cursor-not-allowed disabled:opacity-40">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i><span class="sr-only">Hapus
                                                baris</span>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="bg-brand/5">
                                <th scope="row" colspan="3" class="px-4 py-4 text-right font-semibold text-hijau-gelap">
                                    Total biaya</th>
                                <td class="whitespace-nowrap px-4 py-4 text-right text-base font-bold text-hijau-gelap"
                                    x-text="formatRupiah(total)">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <section class="border border-brand/20 bg-white/50 p-5 sm:p-6">
                <div class="mb-5">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-brand">02 / Kesepakatan pekerjaan</p>
                    <h2 class="font-raleway text-xl font-bold text-hijau-gelap">Pembayaran &amp; pengerjaan</h2>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="down_payment" class="{{ $labelClass }}">Uang muka (DP)</label>
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-4 text-sm text-neutral-500">Rp</span>
                            <input type="number" id="down_payment" name="down_payment" min="0" step="500"
                                x-model="downPayment" :max="total"
                                class="{{ $errors->has('down_payment') ? $errorInputClass : $inputClass }} ps-10">
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-neutral-600">Sisa dibayar setelah selesai: <span x-text="formatRupiah(remaining)">Rp 0</span></p>
                        @error('down_payment')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="material_by" class="{{ $labelClass }}">Material ditanggung</label>
                        <select id="material_by" name="material_by"
                            class="{{ $errors->has('material_by') ? $errorInputClass : $inputClass }}">
                            <option value="">Belum ditentukan</option>
                            @foreach (\App\Models\Order::MATERIAL_BY as $materialValue => $materialLabel)
                                <option value="{{ $materialValue }}" @selected(old('material_by', $offer?->material_by) === $materialValue)>{{ $materialLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('material_by')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estimated_days" class="{{ $labelClass }}">Perkiraan lama pengerjaan</label>
                        <div class="relative">
                            <input type="number" id="estimated_days" name="estimated_days" min="1"
                                max="365" value="{{ old('estimated_days', $offer?->estimated_days) }}"
                                class="{{ $errors->has('estimated_days') ? $errorInputClass : $inputClass }} pe-12">
                            <span
                                class="pointer-events-none absolute inset-y-0 inset-e-4 flex items-center text-sm text-neutral-500">hari</span>
                        </div>
                        @error('estimated_days')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="notes" class="{{ $labelClass }}">Catatan untuk pelanggan <span
                                class="font-normal text-neutral-500">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" maxlength="2000"
                            placeholder="Contoh: harga belum termasuk biaya tak terduga jika ditemukan kerusakan tersembunyi."
                            class="{{ $errors->has('notes') ? $errorInputClass : $inputClass }}">{{ old('notes', $offer?->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-red-800">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 border-t border-brand/20 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('orders.show', $order) }}"
                    class="ui-btn ui-btn-outline">
                    Batal
                </a>
                <button type="submit"
                    class="ui-btn ui-btn-primary">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim Penawaran
                </button>
            </div>
        </form>
    </div>
@endsection
