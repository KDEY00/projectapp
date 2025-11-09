<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('logged_in')) {
            return redirect()->route('login')->with('error', 'Please login first');
        }
        return $next($request);
    }
}
