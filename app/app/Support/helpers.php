<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    /** setting('contact.email', 'default') — values are edited in Admin → Site settings. */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('setting_url')) {
    /** URL of an uploaded setting file (logo, hero image…), or null. */
    function setting_url(string $key): ?string
    {
        $path = Setting::get($key);
        if (is_array($path)) {
            $path = reset($path);
        }

        return $path ? Storage::disk('public')->url($path) : null;
    }
}

if (! function_exists('jsonld')) {
    /** JSON-LD for <script type="application/ld+json">. Adds @context so views never write "@context" (Blade treats it as a directive). */
    function jsonld(array $data): string
    {
        return json_encode(['@context' => 'https://schema.org'] + $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }
}
