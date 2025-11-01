<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user) {
            // Not logged in
            abort(403, 'Unauthorized');
        }

        // Check if user's role is in allowed roles
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized');
        }
       
        return $next($request);
    }
}
