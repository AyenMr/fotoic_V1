<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Semak sama ada sesi admin wujud
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login')->with('error', 'Sila log masuk terlebih dahulu untuk mengakses Panel Admin.');
        }

        return $next($request);
    }
}