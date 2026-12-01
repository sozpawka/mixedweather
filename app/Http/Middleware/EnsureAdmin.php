<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role?->name !== 'admin') {
            return redirect('/')->with('alert', 'У вас нет доступа к административной панели.');
        }

        return $next($request);
    }
}
