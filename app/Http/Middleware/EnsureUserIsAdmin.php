<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah pengguna sudah login dan memiliki role 'admin'
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            // Tolak akses jika bukan admin
            abort(403, 'Akses khusus Admin Operasional.');
        }

        // Izinkan lanjut ke halaman admin jika memang admin
        return $next($request);
    }
}
