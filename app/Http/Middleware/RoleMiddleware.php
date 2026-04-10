<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles)
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Convert "admin|instructor" into array
        $rolesArray = explode('|', $roles);

        // Get user role name
        $userRole = $request->user()->role->name;

        // Check if user's role exists in allowed roles
        if (!in_array($userRole, $rolesArray)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}