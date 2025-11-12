<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import facade Auth
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah pengguna sudah login (Auth::check())
        // 2. Cek apakah peran pengguna adalah 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Lanjutkan ke halaman yang diminta
        }

        // Jika tidak lolos cek (bukan admin atau belum login)
        
        // Opsional: Logout user non-admin jika mencoba akses
        // Auth::logout(); 

        // Redirect ke halaman utama dengan pesan error
        return redirect('/')->with('error', 'Akses Ditolak: Anda tidak memiliki izin Admin.');
    }
}