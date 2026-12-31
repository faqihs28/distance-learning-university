<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            if ($request->expectsJson()) {
                abort(403, 'Akses admin diperlukan.');
            }

            return redirect()->route('login')->with('error', 'Silakan masuk sebagai admin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
