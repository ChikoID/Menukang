@php($profilePhotoUrl = photo_url(auth()->user()->photo))

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
    <button id="profile-menu-button" type="button" @click="open = ! open"
        aria-controls="profile-dropdown" aria-haspopup="true" :aria-expanded="open"
        class="inline-flex items-center gap-2 text-left text-brand p-1 hover:bg-brand/5 focus:outline-none focus:ring-0 focus:ring-brand">
        @if ($profilePhotoUrl)
            <img src="{{ $profilePhotoUrl }}" alt=""
                class="size-9 rounded-full border border-brand/20 object-cover">
        @else
            <span
                class="flex size-9 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">
                {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
            </span>
        @endif

        <span class="hidden min-w-0 sm:block">
            <span class="block max-w-36 truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
            <span class="block text-xs capitalize text-neutral-600">{{ auth()->user()->role }}</span>
        </span>
        <i class="fa-solid fa-chevron-down hidden text-xs transition-transform sm:block" :class="{ 'rotate-180': open }"
            aria-hidden="true"></i>
        <span class="sr-only">Buka menu profil</span>
    </button>

    <div id="profile-dropdown" x-show="open" x-cloak x-transition.origin.top.right
        class="absolute inset-e-0 top-full z-50 mt-2 w-64 divide-y divide-brand/20 border border-brand/20 bg-krem shadow-lg">
        <div class="px-4 py-3">
            <p class="truncate text-sm font-semibold text-brand">{{ auth()->user()->name }}</p>
            <p class="truncate text-sm text-neutral-600">{{ auth()->user()->email }}</p>
        </div>
        <ul class="py-1 text-sm text-brand" aria-labelledby="profile-menu-button">
            <li>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-brand/5">
                    <i class="fa-regular fa-user w-4 text-center" aria-hidden="true"></i>
                    Profil Saya
                </a>
            </li>
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-brand/5">
                    <i class="fa-solid fa-gauge-high w-4 text-center" aria-hidden="true"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 px-4 py-2.5 text-left hover:bg-brand/5">
                        <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center" aria-hidden="true"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
