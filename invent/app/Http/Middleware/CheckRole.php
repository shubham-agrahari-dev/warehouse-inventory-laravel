<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $allowedRoles = array_map('trim', explode(',', $roles));

        if (! in_array($request->user()?->role, $allowedRoles, true)) {
            return response()->json([
                'error' => 'Unauthorized - insufficient role',
            ], 403);
        }

        return $next($request);
    }
}
