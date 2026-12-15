<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $userRole = $user->role?->name;

        if ($user->status !== 'Active' || ! in_array($userRole, $roles, true)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
