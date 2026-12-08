@extends('layouts.app')

@section('title', ($offer ? 'Ubah' : 'Buat').' Penawaran: '.$order->title)
@section('main-class', 'flex-1 bg-krem')
@include('partials.public-navbar-sections')

@php
    $inputClass = 'block w-full rounded-base border border-default-medium bg-neutral-secondary-medium px-3 py-2.5 text-sm text-heading shadow-xs placeholder:text-body focus:border-brand focus:ring-brand';
    $errorInputClass = 'block w-full rounded-base border border-danger-subtle bg-danger-soft px-3 py-2.5 text-sm text-fg-danger-strong shadow-xs placeholder:text-fg-danger-strong focus:border-danger focus:ring-danger';
    $labelClass = 'mb-2.5 block text-sm font-medium text-heading';

    // Baris awal: input lama (setelah validasi gagal), lalu rincian tersimpan, lalu satu baris kosong.
    $rows = old('items')
        ?? $offer?->items->map(fn ($item) => ['description' => $item->description, 'quantity' => $item->quantity, 'unit_price' => $item->unit_price])->all()
        ?? [];
    $rows = $rows === [] ? [['description' => '', 'quantity' => 1, 'unit_price' => '']] : array_values($rows);
@endphp

@section('content')
    <div class="order-page mx-auto flex max-w-5xl flex-col gap-6 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center gap-1.5 text-sm font-medium text-body">
                <li><a href="{{ route('orders.show', $order) }}" class="hover:text-fg-brand">Pesanan #{{ $order->id }}</a></li>
                <li aria-hidden="true"><i class="fa-solid fa-chevron-right text-2xs"></i></li>
                <li class="text-heading" aria-current="page">{{ $offer ? 'Ubah' : 'Buat' }} Penawaran</li>
            </ol>
        </nav>

        <header class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs">
            <h1 class="text-xl font-semibold text-heading sm:text-2xl">{{ $offer ? 'Ubah' : 'Buat' }} Penawaran</h1>
            <p class="mt-1 text-sm text-body">
                Untuk <span class="font-medium text-heading">{{ $order->customer->name }}</span>: {{ $order->title }}.
                Setelah pelanggan menyetujui, penawaran ini terkunci dan tidak bisa diubah.
            </p>
            @if ($order->priceReference)
                <p class="mt-2 text-sm text-body">
                    <i class="fa-solid fa-tags me-1 text-fg-brand" aria-hidden="true"></i>
                    Acuan harga yang dipilih pelanggan: {{ $order->priceReference->name }},
                    {{ rupiah($order->priceReference->min_price) }} – {{ rupiah($order->priceReference->max_price) }} {{ $order->priceReference->unitLabel() }}
                </p>
            @endif
        </header>

        @if ($errors->any())
            <div role="alert" class="flex items-start gap-3 rounded-base border border-danger-subtle bg-danger-soft p-4 text-sm text-fg-danger-strong">
                <i class="fa-solid fa-circle-exclamation mt-0.5 shrink-0" aria-hidden="true"></i>
                <span class="font-medium">Penawaran belum tersimpan. Periksa isian yang ditandai.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('orders.offer.update', $order) }}" class="flex flex-col gap-6" data-offer-builder>
            @csrf
            @method('PUT')

            <section class="rounded-base border border-default bg-neutral-primary-soft shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-default p-5">
                    <div>
                        <h2 class="text-lg font-semibold text-heading">Rincian Biaya</h2>
                        <p class="text-sm text-body">Jasa, material, sewa alat, buang limbah, dan biaya lain. Maksimal {{ \App\Http\Requests\SaveOfferRequest::MAX_ITEMS }} baris.</p>
                    </div>
                    <button type="button" data-add-row
                        class="inline-flex items-center gap-2 rounded-base border border-brand px-4 py-2 text-sm font-medium text-fg-brand hover:bg-brand-softer focus:outline-none focus:ring-4 focus:ring-brand-medium">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah baris
                    </button>
                </div>

                @error('items')
                    <p class="px-5 pt-4 text-sm text-fg-danger-strong">{{ $message }}</p>
                @enderror

                <div class="overflow-x-auto">
                    <table class="w-full min-w-160 text-left text-sm text-body">
                        <thead class="border-b border-default bg-neutral-secondary-soft">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-medium">Keterangan</th>
                                <th scope="col" class="w-24 px-4 py-3 font-medium">Jumlah</th>
                                <th scope="col" class="w-44 px-4 py-3 font-medium">Harga satuan</th>
                                <th scope="col" class="w-36 px-4 py-3 text-right font-medium">Subtotal</th>
                                <th scope="col" class="w-12 px-4 py-3"><span class="sr-only">Hapus</span></th>
                            </tr>
                        </thead>
                        <tbody data-rows>
                            @foreach ($rows as $index => $row)
                                <tr data-row class="border-b border-default align-top">
                                    <td class="px-4 py-3">
                                        <input type="text" name="items[{{ $index }}][description]" value="{{ $row['description'] ?? '' }}" data-field="description"
                                            aria-label="Keterangan" placeholder="Contoh: Jasa pangkas pohon" maxlength="255"
                                            class="{{ $errors->has("items.$index.description") ? $errorInputClass : $inputClass }}">
                                        @error("items.$index.description")
                                            <p class="mt-1 text-xs text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number" name="items[{{ $index }}][quantity]" value="{{ $row['quantity'] ?? 1 }}" data-field="quantity"
                                            aria-label="Jumlah" min="1" max="10000"
                                            class="{{ $errors->has("items.$index.quantity") ? $errorInputClass : $inputClass }}">
                                        @error("items.$index.quantity")
                                            <p class="mt-1 text-xs text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-body">Rp</span>
                                            <input type="number" name="items[{{ $index }}][unit_price]" value="{{ $row['unit_price'] ?? '' }}" data-field="unit_price"
                                                aria-label="Harga satuan" min="0" step="500" placeholder="0"
                                                class="{{ $errors->has("items.$index.unit_price") ? $errorInputClass : $inputClass }} ps-10">
                                        </div>
                                        @error("items.$index.unit_price")
                                            <p class="mt-1 text-xs text-fg-danger-strong">{{ $message }}</p>
                                        @enderror
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-5 text-right font-medium text-heading" data-subtotal>Rp 0</td>
                                    <td class="px-4 py-3">
                                        <button type="button" data-remove-row title="Hapus baris"
                                            class="inline-flex size-9 items-center justify-center rounded-base text-body hover:bg-danger-soft hover:text-fg-danger">
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i><span class="sr-only">Hapus baris</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-neutral-secondary-soft">
                                <th scope="row" colspan="3" class="px-4 py-3 text-right font-semibold text-heading">Total biaya</th>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-base font-bold text-heading" data-total>Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Template baris baru; __INDEX__ diganti oleh JavaScript. --}}
                <template data-row-template>
                    <tr data-row class="border-b border-default align-top">
                        <td class="px-4 py-3">
                            <input type="text" name="items[__INDEX__][description]" data-field="description" aria-label="Keterangan"
                                placeholder="Contoh: Material semen 2 sak" maxlength="255" class="{{ $inputClass }}">
                        </td>
                        <td class="px-4 py-3">
                            <input type="number" name="items[__INDEX__][quantity]" value="1" data-field="quantity" aria-label="Jumlah" min="1" max="10000" class="{{ $inputClass }}">
                        </td>
                        <td class="px-4 py-3">
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-body">Rp</span>
                                <input type="number" name="items[__INDEX__][unit_price]" data-field="unit_price" aria-label="Harga satuan" min="0" step="500" placeholder="0" class="{{ $inputClass }} ps-10">
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-5 text-right font-medium text-heading" data-subtotal>Rp 0</td>
                        <td class="px-4 py-3">
                            <button type="button" data-remove-row title="Hapus baris"
                                class="inline-flex size-9 items-center justify-center rounded-base text-body hover:bg-danger-soft hover:text-fg-danger">
                                <i class="fa-solid fa-trash" aria-hidden="true"></i><span class="sr-only">Hapus baris</span>
                            </button>
                        </td>
                    </tr>
                </template>
            </section>

            <section class="rounded-base border border-default bg-neutral-primary-soft p-5 shadow-xs sm:p-6">
                <h2 class="mb-4 text-lg font-semibold text-heading">Pembayaran &amp; Pengerjaan</h2>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="down_payment" class="{{ $labelClass }}">Uang muka (DP)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-sm text-body">Rp</span>
                            <input type="number" id="down_payment" name="down_payment" min="0" step="500" data-down-payment
                                value="{{ old('down_payment', $offer?->down_payment ?? 0) }}"
                                class="{{ $errors->has('down_payment') ? $errorInputClass : $inputClass }} ps-10">
                        </div>
                        <p class="mt-2 text-xs text-body" data-remaining>Sisa dibayar setelah selesai: Rp 0</p>
                        @error('down_payment')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="material_by" class="{{ $labelClass }}">Material ditanggung</label>
                        <select id="material_by" name="material_by" class="{{ $errors->has('material_by') ? $errorInputClass : $inputClass }}">
                            <option value="">Belum ditentukan</option>
                            @foreach (\App\Models\Order::MATERIAL_BY as $materialValue => $materialLabel)
                                <option value="{{ $materialValue }}" @selected(old('material_by', $offer?->material_by) === $materialValue)>{{ $materialLabel }}</option>
                            @endforeach
                        </select>
                        @error('material_by')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estimated_days" class="{{ $labelClass }}">Perkiraan lama pengerjaan</label>
                        <div class="relative">
                            <input type="number" id="estimated_days" name="estimated_days" min="1" max="365"
                                value="{{ old('estimated_days', $offer?->estimated_days) }}"
                                class="{{ $errors->has('estimated_days') ? $errorInputClass : $inputClass }} pe-12">
                            <span class="pointer-events-none absolute inset-y-0 inset-e-3 flex items-center text-sm text-body">hari</span>
                        </div>
                        @error('estimated_days')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="notes" class="{{ $labelClass }}">Catatan untuk pelanggan <span class="font-normal text-body">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" maxlength="2000"
                            placeholder="Contoh: harga belum termasuk biaya tak terduga jika ditemukan kerusakan tersembunyi."
                            class="{{ $errors->has('notes') ? $errorInputClass : $inputClass }}">{{ old('notes', $offer?->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-fg-danger-strong">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('orders.show', $order) }}"
                    class="inline-flex items-center justify-center rounded-base border border-default-medium bg-neutral-secondary-medium px-5 py-3 text-sm font-medium text-heading hover:bg-neutral-tertiary-medium">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-base bg-brand px-5 py-3 text-sm font-semibold text-white shadow-xs hover:bg-brand-strong focus:outline-none focus:ring-4 focus:ring-brand-medium">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim Penawaran
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Baris rincian dinamis: tambah/hapus baris dan hitung subtotal, total, serta sisa setelah DP.
        (() => {
            const form = document.querySelector('[data-offer-builder]');
            const rowsBody = form.querySelector('[data-rows]');
            const template = form.querySelector('[data-row-template]');
            const addButton = form.querySelector('[data-add-row]');
            const totalCell = form.querySelector('[data-total]');
            const downPaymentInput = form.querySelector('[data-down-payment]');
            const remainingText = form.querySelector('[data-remaining]');
            const maxRows = {{ \App\Http\Requests\SaveOfferRequest::MAX_ITEMS }};
            const formatRupiah = (value) => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);

            // Index baru selalu lebih besar dari yang sudah ada, supaya nama input tidak bentrok.
            let nextIndex = rowsBody.querySelectorAll('[data-row]').length;

            function rowNumber(row, field) {
                const value = Number(row.querySelector(`[data-field="${field}"]`).value);
                return Number.isFinite(value) && value > 0 ? value : 0;
            }

            function recalculate() {
                const rows = [...rowsBody.querySelectorAll('[data-row]')];
                let total = 0;

                rows.forEach((row) => {
                    const subtotal = rowNumber(row, 'quantity') * rowNumber(row, 'unit_price');
                    row.querySelector('[data-subtotal]').textContent = formatRupiah(subtotal);
                    total += subtotal;
                });

                const downPayment = Math.max(0, Number(downPaymentInput.value) || 0);
                totalCell.textContent = formatRupiah(total);
                downPaymentInput.max = total;
                remainingText.textContent = `Sisa dibayar setelah selesai: ${formatRupiah(Math.max(0, total - downPayment))}`;

                addButton.disabled = rows.length >= maxRows;
                rows.forEach((row) => {
                    row.querySelector('[data-remove-row]').disabled = rows.length === 1;
                });
            }

            addButton.addEventListener('click', () => {
                if (rowsBody.querySelectorAll('[data-row]').length >= maxRows) {
                    return;
                }

                const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
                rowsBody.insertAdjacentHTML('beforeend', html);
                rowsBody.lastElementChild.querySelector('[data-field="description"]').focus();
                recalculate();
            });

            rowsBody.addEventListener('click', (event) => {
                const button = event.target.closest('[data-remove-row]');

                if (button && rowsBody.querySelectorAll('[data-row]').length > 1) {
                    button.closest('[data-row]').remove();
                    recalculate();
                }
            });

            form.addEventListener('input', recalculate);
            recalculate();
        })();
    </script>
@endpush
