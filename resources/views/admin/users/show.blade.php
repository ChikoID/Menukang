@extends('layouts.app')

@section('title', $user->name)

@section('sidebar')
    @include('partials.sidebar')
@endsection

@php
    $roleLabels = ['admin' => 'Admin', 'tukang' => 'Tukang', 'pelanggan' => 'Pelanggan'];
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
                    <li><a href="{{ route('admin.users.index') }}" class="hover:text-brand">Pengguna</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-hijau-gelap" aria-current="page">Detail</li>
                </ol>
            </nav>
            <h1 class="font-raleway text-3xl font-extrabold tracking-tight text-hijau-gelap sm:text-4xl">Detail Pengguna</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-neutral-600 sm:text-base">Rincian akun, kontak, dan profil layanan pengguna ini.</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}"
                class="ui-btn ui-btn-primary">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
            </a>
            @unless ($user->is(auth()->user()))
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                    onsubmit="return confirm(@js('Hapus pengguna '.$user->name.'?'))">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="ui-btn ui-btn-danger">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus
                    </button>
                </form>
            @endunless
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-3">
        {{-- Profile card --}}
        <div class="border border-brand/20 bg-white/50 p-5 sm:p-6">
            <div class="flex flex-col items-center text-center">
                <span class="mb-4 flex size-20 items-center justify-center rounded-full bg-brand/10 text-3xl font-semibold text-brand">
                    {{ str($user->name)->substr(0, 1)->upper() }}
                </span>
                <h2 class="font-raleway text-xl font-bold text-hijau-gelap">{{ $user->name }}</h2>
                <p class="mb-3 text-neutral-600">{{ $user->email }}</p>
                <span class="px-2.5 py-0.5 text-xs font-medium {{ $roleBadgeClasses[$user->role] ?? 'bg-brand/10 text-hijau-gelap' }}">
                    {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                </span>
            </div>
        </div>

        {{-- Contact info --}}
        <div class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-2">
            <h2 class="mb-4 font-raleway text-xl font-bold text-hijau-gelap">Informasi Akun</h2>
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-phone w-4" aria-hidden="true"></i> No. Telepon</dt>
                    <dd class="font-medium text-hijau-gelap">{{ $user->phone ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-calendar w-4" aria-hidden="true"></i> Terdaftar</dt>
                    <dd class="font-medium text-hijau-gelap">{{ $user->created_at?->format('d M Y, H:i') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="mb-1 flex items-center gap-2 text-neutral-600"><i class="fa-solid fa-location-dot w-4" aria-hidden="true"></i> Alamat</dt>
                    <dd class="font-medium text-hijau-gelap">{{ $user->address ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Worker profile --}}
        @if ($user->worker)
            <div class="border border-brand/20 bg-white/50 p-5 sm:p-6 xl:col-span-3">
                <h2 class="font-raleway mb-4 flex items-center gap-2 text-xl font-bold text-hijau-gelap">
                    <i class="fa-solid fa-helmet-safety text-emerald-800" aria-hidden="true"></i> Profil Tukang
                </h2>
                <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="mb-1 text-neutral-600">Jenis Tukang</dt>
                        <dd class="font-medium text-hijau-gelap">{{ $user->worker->workerType?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="mb-1 text-neutral-600">Kecamatan Layanan</dt>
                        <dd class="font-medium text-hijau-gelap">{{ $user->worker->districts->pluck('name')->join(', ') ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="mb-1 text-neutral-600">Pengalaman</dt>
                        <dd class="font-medium text-hijau-gelap">{{ $user->worker->experience_years ?? 0 }} tahun</dd>
                    </div>
                    <div>
                        <dt class="mb-1 text-neutral-600">Status</dt>
                        <dd>
                            @if ($user->worker->status === 'active')
                                <span class="bg-emerald-100/70 px-2 py-0.5 text-xs font-medium text-emerald-900">Aktif</span>
                            @else
                                <span class="bg-brand/10 px-2 py-0.5 text-xs font-medium text-hijau-gelap">Tidak aktif</span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <dt class="mb-1 text-neutral-600">Deskripsi</dt>
                        <dd class="font-medium text-hijau-gelap">{{ $user->worker->description ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <dt class="mb-1 text-neutral-600">Verifikasi</dt>
                        <dd class="flex flex-wrap items-center gap-3">
                            @if ($user->worker->verified_at)
                                <span class="bg-emerald-100/70 px-2 py-0.5 text-xs font-medium text-emerald-900">
                                    Disetujui {{ $user->worker->verified_at->format('d M Y, H:i') }}
                                </span>
                            @else
                                <span class="bg-amber-100/70 px-2 py-0.5 text-xs font-medium text-amber-900">
                                    Menunggu persetujuan
                                </span>
                                <form method="POST" action="{{ route('admin.workers.verify', $user->worker) }}">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
                                        <i class="fa-solid fa-check" aria-hidden="true"></i> Setujui
                                    </button>
                                </form>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        @endif
    </div>
@endsection
