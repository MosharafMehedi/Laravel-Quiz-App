<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->header('Accept-Language', 'bn');

        // Accept-Language: en-US,en;q=0.9 — take first 2 chars
        $locale = substr($locale, 0, 2);

        if (in_array($locale, ['bn', 'en'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}