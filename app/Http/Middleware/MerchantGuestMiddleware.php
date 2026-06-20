<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MerchantGuestMiddleware
{

    public function handle(Request $request, Closure $next)
    {
        if (Session::has('merchant')) {
            return redirect('/inventory/dashboard');
        }
        return $next($request);
    }
}
