<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PelangganAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('pelanggan_id')) {
            // Jika tidak ada session pelanggan, lempar ke halaman login user
            return redirect()->route('user.login');
        }
        return $next($request);
    }
}