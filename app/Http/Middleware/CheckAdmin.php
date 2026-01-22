<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,...$roles): Response
    {
       $user = $request->user();   
       if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
       if (!$user->roles()->whereIn('name', $roles)->exists()) {
            return response()->json(['message' => 'Forbidden: you do not have access'], 403);
        }
       return $next($request);
    }
}
