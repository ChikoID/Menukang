<header class="fixed top-0 z-50 w-full border-b border-neutral-400 bg-brand-softer">
    <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-2">
            <img
                src="/images/logo.png"
                alt="Logo Menukang"
                width="32"
                height="32"
                class="size-8 object-contain"
            />

            <span class="whitespace-nowrap font-raleway text-xl font-extrabold tracking-tight text-brand-strong">
                {{ strtolower(config('app.name', 'Menukang')) }}.
            </span>
        </a>

        @if (View::hasSection('navbar-menu') || View::hasSection('navbar-actions'))
            {{-- Mobile Toggle --}}
            <button
                type="button"
                data-collapse-toggle="navbar-menu"
                aria-controls="navbar-menu"
                aria-expanded="false"
                class="inline-flex items-center justify-center rounded-md p-2 text-neutral-700 hover:bg-neutral-200 focus:outline-none focus:ring-2 focus:ring-neutral-400 md:hidden"
            >
                <span class="sr-only">Buka menu navigasi</span>
                <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
            </button>

            {{-- Navigation --}}
            <div
                id="navbar-menu"
                class="absolute left-0 top-full hidden w-full border-b border-neutral-200 bg-neutral-100 px-4 pb-4 shadow-md sm:px-6 md:static md:flex md:w-auto md:flex-1 md:items-center md:justify-between md:border-0 md:bg-transparent md:px-0 md:pb-0 md:shadow-none"
            >
                @hasSection('navbar-menu')
                    <div class="md:flex md:flex-1 md:justify-center">
                        @yield('navbar-menu')
                    </div>
                @endif

                @hasSection('navbar-actions')
                    <div class="mt-3 flex items-center justify-between gap-4 border-t border-neutral-200 pt-3 md:mt-0 md:justify-end md:gap-5 md:border-0 md:pt-0">
                        @yield('navbar-actions')
                    </div>
                @endif
            </div>
        @endif

    </div>
</header>
