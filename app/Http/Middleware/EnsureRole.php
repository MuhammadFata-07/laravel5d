<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi rute berdasarkan peran. Pemakaian di rute:
 *   ->middleware(['auth', EnsureRole::class . ':instructor'])
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()?->role !== $role) {
            abort(403, 'Halaman ini bukan untuk perananmu.');
        }

        return $next($request);
    }
}
