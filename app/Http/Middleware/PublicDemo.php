<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PublicDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('demo.enabled')) {
            return $next($request);
        }

        abort_unless($request->isMethodSafe() && $request->routeIs(
            'home', 'events.index', 'events.show', 'mosques.index',
            'mosques.show', 'media.logo', 'media.poster'
        ), 404);

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
