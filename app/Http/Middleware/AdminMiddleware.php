<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // cek session is_admin
        if (!session('is_admin')) {
            return redirect('/admin/login')->with('error', 'Anda harus login sebagai admin.');
        }

        return $next($request);
    }
}
