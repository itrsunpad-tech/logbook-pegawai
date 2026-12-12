<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotHiddenAccount
{
    /**
     * Akun teknis (is_hidden) tidak punya logbook pegawai.
     * Kalau mencoba membuka, diarahkan ke dashboard admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isHidden()) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}