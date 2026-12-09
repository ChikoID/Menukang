@props([
    'details' => [],
    'total' => 0,
    'dp' => 0,
    'paid' => 0,
])

@php
    $remaining = max(0, $total - $paid);
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-x-auto border border-brand/20 bg-white/50']) }}>
    <table class="w-full text-left text-sm text-neutral-700 rtl:text-right">
        <thead class="border-b border-brand/20 bg-brand/5 text-hijau-gelap">
            <tr>
                <th scope="col" class="px-5 py-3 font-semibold">Rincian Biaya</th>
                <th scope="col" class="px-5 py-3 text-right font-semibold">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($details as $detail)
                <tr class="border-b border-brand/15">
                    <th scope="row" class="px-5 py-3.5 font-medium text-hijau-gelap">{{ $detail['name'] }}</th>
                    <td class="whitespace-nowrap px-5 py-3.5 text-right">{{ rupiah($detail['price']) }}</td>
                </tr>
            @empty
                <tr class="border-b border-brand/15">
                    <td colspan="2" class="px-5 py-6 text-center text-neutral-500">Belum ada rincian biaya.</td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr class="border-b border-brand/15 bg-brand/5">
                <th scope="row" class="px-5 py-3 font-semibold text-hijau-gelap">Total Biaya</th>
                <td class="whitespace-nowrap px-5 py-3 text-right font-bold text-hijau-gelap">{{ rupiah($total) }}</td>
            </tr>
            <tr class="border-b border-brand/15">
                <th scope="row" class="px-5 py-3 font-medium text-neutral-600">DP (Uang Muka)</th>
                <td class="whitespace-nowrap px-5 py-3 text-right">{{ rupiah($dp) }}</td>
            </tr>
            <tr class="border-b border-brand/15">
                <th scope="row" class="px-5 py-3 font-medium text-neutral-600">Total Dibayar</th>
                <td class="whitespace-nowrap px-5 py-3 text-right font-semibold text-emerald-800">{{ rupiah($paid) }}</td>
            </tr>
            <tr class="bg-brand/5">
                <th scope="row" class="px-5 py-4 font-bold text-hijau-gelap">Sisa Pembayaran</th>
                <td class="whitespace-nowrap px-5 py-4 text-right font-bold {{ $remaining > 0 ? 'text-red-800' : 'text-emerald-800' }}">{{ rupiah($remaining) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
