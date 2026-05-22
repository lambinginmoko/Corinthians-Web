<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

// app/Http/Middleware/AdminMiddleware.php
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // This 'auth' middleware will ensure Auth::check() is true before we even get here
        // If 'auth' middleware isn't present in the route group, add it.
        if (Auth::check() && ((Auth::user()->is_admin ?? false) || ((Auth::user()->role ?? null) === 'admin'))) {
            return $next($request);
        }

        // If for some reason they are logged in but not an admin (e.g., manually changed DB)
        // or if they tried to bypass 'auth' middleware, redirect to admin login
        // Make sure 'admin.login' is defined in routes/web.php as we did.
        abort(403, 'Admins only.');
    }
}