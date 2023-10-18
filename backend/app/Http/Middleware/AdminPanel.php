<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPanel
{
    public function handle(Request $request, \Closure $next)
    {
        if (Auth::guest()) {
            return redirect()->to(RouteServiceProvider::HOME);
        }

        return $next($request);
    }
}
