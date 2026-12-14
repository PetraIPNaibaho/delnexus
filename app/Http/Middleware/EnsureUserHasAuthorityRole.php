<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasAuthorityRole
{
    /**
     * Ensure the authenticated user holds a verifier or authority officer role.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->hasAuthorityAccess()) {
            abort(403, 'Akses ditolak. Halaman ini khusus bagi Verifikator dan Petugas Otoritas JagaRuang.');
        }

        return $next($request);
    }
}
