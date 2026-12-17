<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RememberLastValidUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        /*
        |--------------------------------------------------------------------------
        | Simpan halaman valid terakhir
        |--------------------------------------------------------------------------
        | Sistem hanya menyimpan halaman GET yang berhasil dibuka.
        | Jadi halaman error, request POST, dan URL ngawur tidak ikut tersimpan.
        */

        if (
            $request->isMethod('GET') &&
            $request->route() &&
            method_exists($response, 'isSuccessful') &&
            $response->isSuccessful()
        ) {
            $routeName = $request->route()?->getName();

            $excludedRoutes = [
                'login',
                'password.request',
                'password.email',
                'password.reset',
                'password.store',
                'verification.notice',
                'verification.verify',
                'verification.send',
            ];

            if (! in_array($routeName, $excludedRoutes, true)) {
                session([
                    'masagi_last_valid_url' => $request->fullUrl(),
                ]);
            }
        }

        return $response;
    }
}