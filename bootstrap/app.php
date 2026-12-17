<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RememberLastValidUrl;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$defaultSafeUrl = function (): string {
    if (! auth()->check()) {
        return route('tracking.index');
    }

    if (auth()->user()->hasRole('teknisi')) {
        return route('technician.service-orders.index');
    }

    return route('dashboard');
};

$safeRedirectUrl = function (Request $request) use ($defaultSafeUrl): string {
    $lastValidUrl = session('masagi_last_valid_url');
    $currentUrl = $request->fullUrl();
    $currentHost = $request->getSchemeAndHttpHost();

    /*
    |--------------------------------------------------------------------------
    | Redirect ke halaman valid terakhir
    |--------------------------------------------------------------------------
    | Jika user mengubah URL secara asal, sistem akan mengembalikan user
    | ke halaman terakhir yang berhasil dibuka.
    */

    if (
        is_string($lastValidUrl) &&
        $lastValidUrl !== $currentUrl &&
        Str::startsWith($lastValidUrl, $currentHost)
    ) {
        return $lastValidUrl;
    }

    return $defaultSafeUrl();
};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /*
        |--------------------------------------------------------------------------
        | Web Middleware
        |--------------------------------------------------------------------------
        | RememberLastValidUrl menyimpan halaman valid terakhir agar user
        | dapat diarahkan kembali jika URL diubah secara asal.
        */

        $middleware->web(append: [
            RememberLastValidUrl::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Middleware Alias
        |--------------------------------------------------------------------------
        | active = memastikan akun user masih aktif.
        | role   = membatasi akses berdasarkan role user.
        */

        $middleware->alias([
            'active' => EnsureUserIsActive::class,
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) use ($safeRedirectUrl): void {
        /*
        |--------------------------------------------------------------------------
        | Custom Error Handling
        |--------------------------------------------------------------------------
        | 404: URL salah/ngawur diarahkan ke halaman valid terakhir.
        | 403: Akses role salah diarahkan ke halaman valid terakhir.
        */

        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($safeRedirectUrl) {
            if ($request->expectsJson()) {
                return null;
            }

            return redirect()->to($safeRedirectUrl($request));
        });

        $exceptions->render(function (HttpException $e, Request $request) use ($safeRedirectUrl) {
            if ($request->expectsJson()) {
                return null;
            }

            if ($e->getStatusCode() === 403) {
                return redirect()->to($safeRedirectUrl($request));
            }

            return null;
        });
    })
    ->create();