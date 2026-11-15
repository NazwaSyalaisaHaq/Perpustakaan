<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Memeriksa apakah admin sudah login
        if (!$request->session()->has('admin')) {
            return redirect('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}