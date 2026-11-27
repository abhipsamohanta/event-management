<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOrganizer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || (!$request->user()->isOrganizer() && !$request->user()->isAdmin())) {
            return redirect()->route('home')
                ->with('error', 'Access restricted to event organizers and administrators.');
        }

        return $next($request);
    }
}
