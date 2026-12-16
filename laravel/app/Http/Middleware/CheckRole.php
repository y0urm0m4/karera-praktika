<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->can('manage-applications')) {
            return to_route('home');
        }

        return $next($request);
    }
}
