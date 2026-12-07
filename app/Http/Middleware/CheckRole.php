<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role->value, $roles)) {
            if ($user && $user->isAdmin() && ! $request->expectsJson()) {
                return redirect()->route('dashboard');
            }

            abort(403);
        }

        return $next($request);
    }
}
