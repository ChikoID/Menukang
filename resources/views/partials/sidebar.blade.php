@php
    /**
     * Menu sidebar per peran. Tambahkan item baru di sini; item yang route-nya belum ada akan disembunyikan.
     *
     * Ikon memakai class Font Awesome, contoh: 'fa-solid fa-users' (https://fontawesome.com/search).
     *
     * @var array<string, list<array{label: string, route: string, active: string, icon: string}>> $menusByRole
     */
    $menusByRole = [
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'fa-solid fa-chart-pie'],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'fa-solid fa-users'],
            ['label' => 'Jenis Tukang', 'route' => 'admin.worker-types.index', 'active' => 'admin.worker-types.*', 'icon' => 'fa-solid fa-toolbox'],
            ['label' => 'Acuan Harga', 'route' => 'admin.price-references.index', 'active' => 'admin.price-references.*', 'icon' => 'fa-solid fa-tags'],
            ['label' => 'Pesanan', 'route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'icon' => 'fa-solid fa-clipboard-list'],
        ],
        'tukang' => [
            ['label' => 'Dashboard', 'route' => 'tukang.dashboard', 'active' => 'tukang.dashboard', 'icon' => 'fa-solid fa-chart-pie'],
            ['label' => 'Portofolio', 'route' => 'tukang.portfolios.index', 'active' => 'tukang.portfolios.*', 'icon' => 'fa-solid fa-images'],
        ],
        'pelanggan' => [
            ['label' => 'Dashboard', 'route' => 'pelanggan.dashboard', 'active' => 'pelanggan.dashboard', 'icon' => 'fa-solid fa-chart-pie'],
        ],
    ];

    $sidebarMenu = collect($menusByRole[auth()->user()?->role] ?? [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'fa-solid fa-chart-pie'],
    ])->filter(fn (array $item): bool => Route::has($item['route']));
@endphp

<div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-hijau-gelap/40 lg:hidden" aria-hidden="true"></div>

<aside id="app-sidebar" aria-label="Sidebar" :class="{ '-translate-x-full': ! sidebarOpen }"
    class="fixed top-0 left-0 z-40 h-screen w-56 -translate-x-full border-e border-brand/20 bg-krem transition-transform lg:translate-x-0">
    <div class="flex h-full flex-col overflow-y-auto px-4 py-5">
        <p class="mb-6 px-3 text-xs font-bold tracking-[0.16em] text-brand">
            RUANG {{ strtoupper(auth()->user()?->role ?? 'MENU') }}
        </p>

        <ul class="flex flex-1 flex-col gap-1 font-medium">
            @foreach ($sidebarMenu as $item)
                @php($isActive = request()->routeIs($item['active']))
                <li>
                    <a href="{{ route($item['route']) }}" @if ($isActive) aria-current="page" @endif
                        class="group flex min-h-11 items-center gap-3 px-3 text-sm transition-colors {{ $isActive ? 'bg-brand text-white' : 'text-brand hover:bg-brand/5' }}">
                        <i class="{{ $item['icon'] }} w-4 shrink-0 text-center text-sm {{ $isActive ? 'text-white' : 'text-brand/70' }}"
                            aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 border-t border-brand/20 pt-3">
            @csrf
            <button type="submit"
                class="group flex min-h-11 w-full items-center gap-3 px-3 text-left text-sm text-brand transition-colors hover:bg-brand/5">
                <i class="fa-solid fa-arrow-right-from-bracket w-4 shrink-0 text-center text-sm text-brand/70"
                    aria-hidden="true"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
