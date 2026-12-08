@php($profilePhotoUrl = photo_url(auth()->user()->photo))

<div class="relative">
    <button id="profile-menu-button" type="button" data-dropdown-toggle="profile-dropdown"
        data-dropdown-placement="bottom-end" aria-controls="profile-dropdown" aria-haspopup="true" aria-expanded="false"
        class="inline-flex items-center gap-2 text-left text-fg-brand p-1 hover:bg-[#e9e5d9] focus:outline-none focus:ring-0 focus:ring-brand">
        @if ($profilePhotoUrl)
            <img src="{{ $profilePhotoUrl }}" alt=""
                class="size-9 rounded-full border border-[#d1d5cd] object-cover">
        @else
            <span
                class="flex size-9 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">
                {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
            </span>
        @endif

        <span class="hidden min-w-0 sm:block">
            <span class="block max-w-36 truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
            <span class="block text-xs capitalize text-body">{{ auth()->user()->role }}</span>
        </span>
        <i class="fa-solid fa-chevron-down hidden text-xs sm:block" aria-hidden="true"></i>
        <span class="sr-only">Buka menu profil</span>
    </button>

    <div id="profile-dropdown"
        class="absolute inset-e-0 top-full z-50 mt-2 hidden w-64 divide-y divide-[#d1d5cd] border border-[#d1d5cd] bg-brand-softer shadow-lg">
        <div class="px-4 py-3">
            <p class="truncate text-sm font-semibold text-fg-brand">{{ auth()->user()->name }}</p>
            <p class="truncate text-sm text-body">{{ auth()->user()->email }}</p>
        </div>
        <ul class="py-1 text-sm text-fg-brand" aria-labelledby="profile-menu-button">
            <li>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#e9e5d9]">
                    <i class="fa-regular fa-user w-4 text-center" aria-hidden="true"></i>
                    Profil Saya
                </a>
            </li>
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[#e9e5d9]">
                    <i class="fa-solid fa-gauge-high w-4 text-center" aria-hidden="true"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 px-4 py-2.5 text-left hover:bg-[#e9e5d9]">
                        <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center" aria-hidden="true"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
