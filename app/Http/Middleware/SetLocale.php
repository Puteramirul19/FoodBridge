<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /** The account's choice, then this visit's choice, then the browser's. */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('foodbridge.locales'));
        $chosen = $request->user()?->locale ?? $request->session()->get('locale');

        app()->setLocale(in_array($chosen, $supported, true) ? $chosen : $request->getPreferredLanguage($supported));

        return $next($request);
    }
}
