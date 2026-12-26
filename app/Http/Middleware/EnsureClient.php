<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClient
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'client', 403);

        if (! $request->user()->email_verified_at) {
            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
