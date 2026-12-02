<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets a visitor's browser reuse public pages for 30 seconds (private cache — never shared between people).
 * This is what makes the hover-prefetch in app.js feel instant. Skipped for signed-in users, forms and anything with a flash message.
 */
class PublicPageCache
{
    private const SKIP = ['admin*', 'account*', 'book/thanks/*', 'login', 'register', 'forgot-password', 'reset-password/*', 'contact', 'auth/*', 'email/*', 'sitemap.xml', 'robots.txt'];

    public function handle(Request $request, Closure $next): Response
    {
        $flashed = $request->hasSession() && ($request->session()->has('success') || $request->session()->has('errors') || $request->session()->has('_old_input'));
        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() === 200 && ! $flashed && ! $request->user() && ! $request->is(self::SKIP) && ! $request->has('_partial')
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $response->headers->set('Cache-Control', 'private, max-age=30');
        }

        return $response;
    }
}
