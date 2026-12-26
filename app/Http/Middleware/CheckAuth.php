<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && in_array((int) Auth::user()->level, [1, 2, 3, 4], true) && (int) Auth::user()->status === 1) {
            return $next($request);
        }

        if (Auth::check() && (int) Auth::user()->status !== 1) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Session expired. Please log in again.',
                'redirect' => route('getLogin')
            ], 401);
        }

        return redirect()->route('getLogin');
    }
}
