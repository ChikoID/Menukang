<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('photo_url')) {
    function photo_url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        if (str_starts_with($path, 'demo/')) {
            return asset('images/'.$path);
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('rupiah')) {
    function rupiah($n)
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }
}
