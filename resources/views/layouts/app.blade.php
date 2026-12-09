<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        html {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        html::-webkit-scrollbar {
            display: none;
        }
    </style>
    <title>
        @hasSection('title')
            @yield('title') -
        @endif{{ config('app.name', 'Menukang') }}
    </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false"
    class="flex min-h-screen flex-col font-open-sans bg-krem text-neutral-700 antialiased">
    @unless (View::hasSection('auth-page'))
        @include('partials.navbar')
    @endunless

    @hasSection('sidebar')
        @yield('sidebar')
    @endif

    <div
        class="flex flex-1 flex-col {{ View::hasSection('auth-page') ? '' : 'pt-16' }} {{ View::hasSection('sidebar') ? 'lg:ml-56' : '' }}">
        {{-- Halaman bisa mengganti class <main> lewat @section('main-class'), misalnya tanpa padding untuk section selebar layar. --}}
        <main class="@yield('main-class', 'flex-1 px-4 py-8 sm:px-6 sm:py-10 lg:px-8')">
            @include('partials.flash')
            @yield('content')
        </main>

        @unless (View::hasSection('auth-page') || View::hasSection('sidebar'))
            {{-- Halaman bisa memakai footer sendiri lewat @section('footer'). --}}
            @hasSection('footer')
                @yield('footer')
            @else
                @include('partials.footer')
            @endif
        @endunless
    </div>

    @stack('scripts')
</body>

</html>
