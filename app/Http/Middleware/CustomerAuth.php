<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->session()->get('customer_id')) {
            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
