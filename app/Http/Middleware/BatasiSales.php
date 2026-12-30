<?php

namespace App\Http\Middleware;

use App\Support\Sales;
use Closure;
use Illuminate\Http\Request;

// Akun sales hanya boleh membuka halaman di daftar ini
class BatasiSales
{
    public function handle(Request $request, Closure $next)
    {
        if (Sales::aktif() && ! $request->is('posksp/s', 'posksp/s/*', 'posksp/s-bukti/*', 'posksp/faktur/*', 'posksp/akun-saya')) {
            abort_unless($request->isMethod('GET'), 403);

            return redirect('/posksp/s');
        }

        return $next($request);
    }
}
