@extends('layouts.app')

@section('title', 'Pengguna')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@php
    /** @var array<string, string> $roleLabels */
    $roleLabels = ['admin' => 'Admin', 'tukang' => 'Tukang', 'pelanggan' => 'Pelanggan'];

    /** @var array<string, string> $roleBadgeClasses */
    $roleBadgeClasses = [
        'admin' => 'bg-brand/10 text-hijau-gelap',
        'tukang' => 'bg-emerald-100/70 text-emerald-900',
        'pelanggan' => 'bg-amber-100/70 text-amber-900',
    ];
@endphp

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="mb-2 flex" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-neutral-500">
                    <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand">Dashboard</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Pengguna</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Pengguna</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Kelola akun pelanggan, tukang, dan admin. Cari berdasarkan nama atau email, lalu saring per peran.</p>
        </div>

        <a href="{{ route('admin.users.create') }}"
            class="ui-btn ui-btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Pengguna
        </a>
    </div>

    <div class="relative overflow-hidden border border-brand/20 bg-white/50">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.users.index') }}"
            class="flex flex-col gap-3 border-b border-brand/20 p-4 md:flex-row md:items-center">
            <div class="relative w-full md:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 inset-s-0 flex items-center ps-3 text-neutral-600">
                    <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                </div>
                <label for="search" class="sr-only">Cari pengguna</label>
                <input type="search" id="search" name="search" value="{{ $search }}" placeholder="Cari nama atau email..."
                    class="ui-input ps-9 pe-3">
            </div>

            <label for="role" class="sr-only">Filter peran</label>
            <select id="role" name="role"
                class="ui-input md:w-48">
                <option value="">Semua peran</option>
                @foreach ($roleLabels as $roleValue => $roleLabel)
                    <option value="{{ $roleValue }}" @selected($role === $roleValue)>{{ $roleLabel }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="ui-btn ui-btn-outline">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i> Filter
                </button>
                @if ($search !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}"
                        class="inline-flex items-center px-4 py-2.5 text-sm font-medium text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-neutral-600 rtl:text-right">
                <thead class="border-b border-brand/20 bg-brand/5 text-sm text-hijau-gelap">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-semibold">Nama</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Peran</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Telepon</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Jenis Tukang</th>
                        <th scope="col" class="px-6 py-3 font-semibold">Terdaftar</th>
                        <th scope="col" class="px-6 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-brand/15 last:border-b-0 hover:bg-brand/5 transition">
                            <th scope="row" class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand/10 font-semibold text-hijau-gelap">
                                        {{ str($user->name)->substr(0, 1)->upper() }}
                                    </span>
                                    <div>
                                        <div class="font-medium text-hijau-gelap">{{ $user->name }}</div>
                                        <div class="font-normal text-neutral-600">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </th>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-xs font-medium {{ $roleBadgeClasses[$user->role] ?? 'bg-brand/10 text-hijau-gelap' }}">
                                    {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $user->phone ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $user->worker?->workerType?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.show', $user) }}" title="Detail"
                                        class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-hijau-gelap">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i><span class="sr-only">Detail</span>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" title="Edit"
                                        class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-brand/5 hover:text-brand">
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span class="sr-only">Edit</span>
                                    </a>
                                    @unless ($user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm(@js('Hapus pengguna '.$user->name.'?'))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                class="inline-flex size-8 items-center justify-center text-neutral-600 hover:bg-red-500/5 hover:text-red-800">
                                                <i class="fa-solid fa-trash" aria-hidden="true"></i><span class="sr-only">Hapus</span>
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white/60">
                            <td colspan="6" class="px-6 py-10 text-center">
                                <x-empty-state />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-brand/20 p-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
