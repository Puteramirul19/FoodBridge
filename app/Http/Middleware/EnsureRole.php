<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()->role->value !== $role) {
            return redirect()->route('dashboard')->with('error', __('messages.wrong_account'));
        }

        return $next($request);
    }
}
