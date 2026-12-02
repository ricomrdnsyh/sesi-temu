<?php

use App\Http\Middleware\PastikanAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => PastikanAdmin::class,
        ]);

        $middleware->redirectGuestsTo(fn (): string => route('login'));

        $middleware->redirectUsersTo(function (Request $request): string {
            $pengguna = $request->user();

            if ($pengguna !== null && method_exists($pengguna, 'adalahAdmin') && $pengguna->adalahAdmin()) {
                return '/admin';
            }

            return '/dashboard';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
            'kata_sandi',
            'kata_sandi_confirmation',
            'kata_sandi_lama',
            'kata_sandi_baru',
            'kata_sandi_baru_confirmation',
            'sandi_saat_ini',
            'sandi_baru',
            'sandi_baru_confirmation',
        ]);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
