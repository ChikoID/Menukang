@php($hasSidebar = View::hasSection('sidebar'))

<header x-data="{ menuOpen: false }" @keydown.escape="menuOpen = false"
    class="fixed inset-x-0 top-0 z-50 border-b border-brand/20 bg-krem {{ $hasSidebar ? 'lg:left-56' : '' }}">
    <div
        class="mx-auto flex h-16 w-full items-center justify-between px-4 sm:px-6 {{ $hasSidebar ? 'max-w-none' : 'max-w-7xl lg:px-8' }}">
        @if ($hasSidebar)
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" @click="sidebarOpen = ! sidebarOpen" aria-controls="app-sidebar"
                    aria-label="Buka navigasi" :aria-expanded="sidebarOpen"
                    class="inline-flex size-10 shrink-0 items-center justify-center text-brand hover:bg-brand/5 focus:outline-none focus:ring-2 focus:ring-brand lg:hidden">
                    <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                </button>
                <p class="truncate text-xs font-medium tracking-[0.08em] text-brand sm:text-sm">
                    {{ strtoupper(config('app.name', 'Menukang')) }}
                    <span class="px-1 text-brand/50">/</span>
                    {{ strtoupper(auth()->user()?->role ?? '') }}
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-3 sm:gap-6">
                <time datetime="{{ now()->toDateString() }}"
                    class="hidden text-sm text-brand sm:block">{{ now()->locale('id')->translatedFormat('j F Y') }}</time>
                @auth
                    @include('partials.profile-dropdown')
                @endauth
            </div>
        @else
            <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-2">
                <img src="/images/logo.png" alt="Logo Menukang" width="32" height="32"
                    class="size-8 object-contain" />
                <span class="whitespace-nowrap font-raleway text-xl font-extrabold tracking-tight text-hijau-gelap">
                    {{ strtolower(config('app.name', 'Menukang')) }}.
                </span>
            </a>

            @if (View::hasSection('navbar-menu') || View::hasSection('navbar-actions'))
                {{-- Mobile Toggle --}}
                <button type="button" @click="menuOpen = ! menuOpen" aria-controls="navbar-menu"
                    :aria-expanded="menuOpen"
                    class="inline-flex size-10 items-center justify-center text-brand hover:bg-brand/5 focus:outline-none focus:ring-2 focus:ring-brand md:hidden">
                    <span class="sr-only">Buka menu navigasi</span>
                    <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                </button>

                <div id="navbar-menu" :class="{ 'hidden': ! menuOpen }"
                    class="absolute left-0 top-full hidden w-full border-b border-brand/20 bg-krem px-4 pb-4 shadow-md sm:px-6 md:static md:flex md:w-auto md:flex-1 md:items-center md:justify-between md:border-0 md:bg-transparent md:px-0 md:pb-0 md:shadow-none">
                    @hasSection('navbar-menu')
                        <div class="md:flex md:flex-1 md:justify-center">
                            @yield('navbar-menu')
                        </div>
                    @endif

                    @hasSection('navbar-actions')
                        <div
                            class="mt-3 flex items-center justify-between gap-4 border-t border-brand/20 pt-3 md:mt-0 md:justify-end md:gap-5 md:border-0 md:pt-0">
                            @yield('navbar-actions')
                            @auth
                                @include('partials.profile-dropdown')
                            @endauth
                        </div>
                    @endif
                </div>
            @elseif (auth()->check())
                @include('partials.profile-dropdown')
            @endif
        @endif
    </div>
</header>
