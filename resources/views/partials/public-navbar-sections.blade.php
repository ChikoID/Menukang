@section('navbar-menu')
    <ul class="flex flex-col gap-1 py-3 text-sm font-normal md:flex-row md:gap-8 md:py-0">
        <li>
            <a href="{{ route('home') }}"
                class="block px-3 py-2 text-neutral-700 transition hover:text-brand md:px-0 md:py-0">
                Beranda
            </a>
        </li>
        <li>
            <a href="{{ route('workers.index') }}"
                class="block px-3 py-2 font-semibold text-brand md:px-0 md:py-0">
                Cari Tukang
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#cara-kerja"
                class="block px-3 py-2 text-neutral-700 transition hover:text-brand md:px-0 md:py-0">
                Cara Kerja
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#tentang"
                class="block px-3 py-2 text-neutral-700 transition hover:text-brand md:px-0 md:py-0">
                Tentang Kami
            </a>
        </li>
    </ul>
@endsection

@section('navbar-actions')
    <span class="inline-flex items-center gap-2 whitespace-nowrap text-sm text-neutral-600">
        <i class="fa-solid fa-location-dot text-neutral-700" aria-hidden="true"></i>
        Pekanbaru
    </span>
    <span class="hidden h-5 w-px shrink-0 bg-neutral-300 md:block" aria-hidden="true"></span>

    @guest
        <a href="{{ route('login') }}"
            class="whitespace-nowrap px-1 py-2 text-sm font-bold text-neutral-800 transition hover:text-brand">
            Masuk
        </a>
        <a href="{{ route('register') }}"
            class="inline-flex items-center justify-center gap-3 whitespace-nowrap bg-brand px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-medium">
            Daftar
            <x-lucide-arrow-right class="h-4 w-4" />
        </a>
    @endguest
@endsection
