<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
  public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah ada user yang sedang login
        // 2. Cek apakah role user tersebut adalah 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Lolos, silakan masuk ke halaman admin
        }

        // Jika bukan admin, gagalkan akses dan beri pesan peringatan
        return redirect()->route('login')->with('error', 'Akses ditolak! Anda bukan Administrator.');
    }
}
