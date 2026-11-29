@props([
    'details' => [],
    'total' => 0,
    'dp' => 0,
    'paid' => 0,
])

@php
    $remaining = max(0, $total - $paid);
@endphp

<div
    {{ $attributes->merge(['class' => 'relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default']) }}>
    <table class="w-full text-sm text-left rtl:text-right text-body">

        <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    Rincian Biaya
                </th>
                <th scope="col" class="px-6 py-3 font-medium text-right">
                    Jumlah
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse ($details as $detail)
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                    <th scope="row" class="px-6 py-4 font-medium text-heading">
                        {{ $detail['name'] }}
                    </th>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        {{ rupiah($detail['price']) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="px-6 py-6 text-center text-gray-500">
                        Belum ada rincian biaya.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot class="text-sm">
            <tr class="bg-neutral-secondary-medium border-b border-default">
                <th scope="row" class="px-6 py-3 font-semibold text-heading">
                    Total Biaya
                </th>
                <td class="px-6 py-3 text-right font-semibold text-heading whitespace-nowrap">
                    {{ rupiah($total) }}
                </td>
            </tr>

            <tr class="bg-neutral-primary-soft border-b border-default">
                <th scope="row" class="px-6 py-3 font-medium text-body">
                    DP (Uang Muka)
                </th>
                <td class="px-6 py-3 text-right whitespace-nowrap">
                    {{ rupiah($dp) }}
                </td>
            </tr>

            <tr class="bg-neutral-primary-soft border-b border-default">
                <th scope="row" class="px-6 py-3 font-medium text-body">
                    Total Dibayar
                </th>
                <td class="px-6 py-3 text-right font-medium text-fg-success-strong whitespace-nowrap">
                    {{ rupiah($paid) }}
                </td>
            </tr>

            <tr class="bg-neutral-secondary-medium">
                <th scope="row" class="px-6 py-4 font-bold text-heading">
                    Sisa Pembayaran
                </th>
                <td class="px-6 py-4 text-right font-bold text-fg-danger-strong whitespace-nowrap">
                    {{ rupiah($remaining) }}
                </td>
            </tr>
        </tfoot>

    </table>
</div>
