<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect('login');
        }

        // Check if the user's role is in the list of allowed roles
        // We pass roles like 'admin' or 'super_admin' from the route
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'UNAUTHORIZED: You do not have the required rank to access this area.');
        }

        return $next($request);
    }
}
