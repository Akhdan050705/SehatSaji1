<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah session 'admin_id' TIDAK ada
        if (!session()->has('admin_id')) {
            // Jika tidak ada, lempar kembali ke halaman login
            return redirect()->route('login');
        }

        // Jika session ada, lanjutkan ke halaman yang dituju
        return $next($request);
    }
}