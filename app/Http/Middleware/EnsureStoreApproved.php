<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureStoreApproved
{
    public function handle(Request $request, Closure $next)
    {
        $store = $request->user()?->store;

        if (! $store || $store->status !== 'approved') {
            return redirect()->route('seller.dashboard');
        }

        return $next($request);
    }
}
