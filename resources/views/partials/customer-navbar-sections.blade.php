@section('navbar-menu')
    @php
        // Menu aktif hanya untuk halaman yang memang ada di navbar (bukan, misalnya, halaman profil).
        $currentRoute = match (true) {
            request()->routeIs('pelanggan.dashboard') => 'home',
            request()->routeIs('pelanggan.orders.*') => 'orders',
            request()->routeIs('workers.*') => 'workers',
            default => null,
        };
    @endphp

    <ul class="flex flex-col gap-1 py-3 text-sm font-normal md:flex-row md:gap-8 md:py-0">
        <li>
            <a href="{{ route('pelanggan.dashboard') }}"
                @if ($currentRoute === 'home') aria-current="page" @endif
                class="block px-3 py-2 transition hover:text-brand md:px-0 md:py-0 {{ $currentRoute === 'home' ? 'font-semibold text-brand' : 'text-neutral-700' }}">
                Beranda
            </a>
        </li>
        <li>
            <a href="{{ route('pelanggan.orders.index') }}"
                @if ($currentRoute === 'orders') aria-current="page" @endif
                class="block px-3 py-2 transition hover:text-brand md:px-0 md:py-0 {{ $currentRoute === 'orders' ? 'font-semibold text-brand' : 'text-neutral-700' }}">
                Pesanan saya
            </a>
        </li>
        <li>
            <a href="{{ route('workers.index') }}"
                @if ($currentRoute === 'workers') aria-current="page" @endif
                class="block px-3 py-2 transition hover:text-brand md:px-0 md:py-0 {{ $currentRoute === 'workers' ? 'font-semibold text-brand' : 'text-neutral-700' }}">
                Cari tukang
            </a>
        </li>
    </ul>
@endsection

@section('navbar-actions')
    <span class="inline-flex items-center gap-2 whitespace-nowrap text-sm text-neutral-600">
        <i class="fa-solid fa-location-dot text-neutral-700" aria-hidden="true"></i>
        Pekanbaru
    </span>
@endsection
