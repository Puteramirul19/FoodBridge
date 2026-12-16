<?php

namespace App\Http\Middleware;

use App\Services\DemoService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Refuses actions that would spoil the shared demo or collect real details. */
class LockedInDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (DemoService::enabled()) {
            return back()->with('error', __('demo.locked'));
        }

        return $next($request);
    }
}
