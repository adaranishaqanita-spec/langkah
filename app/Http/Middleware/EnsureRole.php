<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            $home = $request->user()?->isAdmin() ? 'admin.dashboard' : 'dashboard';

            return redirect()->route($home)->with(
                'error',
                'Halaman tersebut hanya dapat diakses oleh akun '.$role.'. Keluar terlebih dahulu jika ingin masuk dengan akun lain.'
            );
        }

        return $next($request);
    }
}
