<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): string
    {
        if (! $path) {
            return $fallback
                ? asset($fallback)
                : asset('assets/media/blog/post7.webp');
        }

        if (
            str_starts_with($path, 'http://') ||
            str_starts_with($path, 'https://') ||
            str_starts_with($path, '//')
        ) {
            return $path;
        }

        $disk = config('filesystems.media_disk', 'r2');

        try {
            return Storage::disk($disk)->url($path);
        } catch (\Throwable $e) {
            return asset($path);
        }
    }
}