<?php

namespace App\Support;

class MediaUrl
{
    /**
     * Convert a stored media path into a public URL.
     *
     * Stored files resolve to a root-relative "/storage/..." path so they work
     * same-origin behind the frontend proxy (no mixed-content on HTTPS).
     * External absolute URLs and Next.js public paths are kept as-is.
     */
    public static function toUrl(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }

        if (preg_match('#^https?://[^/]+(/storage/.+)$#i', $path, $matches) === 1) {
            return $matches[1];
        }

        if (preg_match('#^https?://#i', $path) === 1) {
            return $path;
        }

        if (str_starts_with($path, '/') && ! str_starts_with($path, '//')) {
            return $path;
        }

        return '/storage/'.$path;
    }
}
