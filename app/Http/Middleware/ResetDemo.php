<?php

namespace App\Http\Middleware;

use App\Services\DemoService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResetDemo
{
    public function __construct(private DemoService $demo) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (DemoService::enabled()) {
            $this->demo->resetIfDue();
        }

        return $next($request);
    }
}
