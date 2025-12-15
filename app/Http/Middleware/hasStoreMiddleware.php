<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HasStoreMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::user()->hasStore()) {
            return redirect()->route('seller.store.create')
                ->with('info', 'Please create your store first');
        }

        $store = Auth::user()->store;
        
        if ($store->status === 'suspended') {
            return redirect()->route('seller.dashboard')
                ->with('error', 'Your store has been suspended. Please contact admin.');
        }

        return $next($request);
    }
}