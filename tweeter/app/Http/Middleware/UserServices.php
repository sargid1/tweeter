<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // Example: Block if the user is not an admin
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            
            // If it's an AJAX/API request, return JSON
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Otherwise, redirect back
            return redirect('/home')->with('error', 'Access denied.');
        }

        // Request passed! Forward it to the Controller
        return $next($request);
    }
}
