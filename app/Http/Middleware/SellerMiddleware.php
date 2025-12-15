<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Admin bisa akses semua route seller
        if (Auth::user()->isAdmin()) {
            return $next($request);
        }

        // User harus seller
        if (!Auth::user()->isSeller()) {
            abort(403, 'Access denied. You need a seller account to access this page.');
        }

        return $next($request);
    }
}