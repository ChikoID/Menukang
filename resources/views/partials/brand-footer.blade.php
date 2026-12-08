<footer class="bg-krem text-hijau-gelap">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 border-b border-brand/20 pb-8 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr] lg:gap-12">
            <div>
                <a href="{{ route('home') }}" class="font-raleway text-xl font-extrabold tracking-tight">
                    {{ strtolower(config('app.name', 'Menukang')) }}.
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-neutral-600">
                    Menghubungkan keahlian lokal dengan kebutuhan nyata.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-bold">Jelajahi</h3>
                <ul class="mt-4 space-y-3 text-sm text-neutral-600">
                    <li><a href="{{ route('workers.index') }}" class="transition hover:text-brand">Cari Tukang</a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="transition hover:text-brand">
                            Jadi Mitra Tukang
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sm:col-span-2 lg:col-span-1">
                <h3 class="text-sm font-bold">Dibuat untuk Pekanbaru.</h3>
                <p class="mt-4 text-sm leading-relaxed text-neutral-600">Keahlian lokal, dampak yang berarti.</p>
                <p class="mt-3 text-xs text-neutral-500">Prototipe frontend &middot; Data simulasi sesi ini</p>
            </div>
        </div>

        <div class="flex flex-col gap-3 pt-5 text-xs text-neutral-600 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} Menukang. Tangan terampil, hidup lebih baik.</p>
            <p class="font-medium uppercase tracking-wide">Pekanbaru, Indonesia <span aria-hidden="true">↗</span></p>
        </div>
    </div>
</footer>
