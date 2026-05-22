<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return redirect()->route('admin.login');
            }

            return redirect()->route('home');
        }

        $role = $user->role ?? null;
        if (!in_array($role, $roles, true)) {
            if ($request->is('admin') || $request->is('admin/*')) {
                Log::warning('Unauthorized admin route access attempt.', [
                    'user_id' => $user->id,
                    'role' => $role,
                    'path' => $request->path(),
                    'ip' => $request->ip(),
                ]);
            }

            abort(403, 'Forbidden.');
        }

        return $next($request);
    }
}
