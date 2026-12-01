<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Middleware aliases
        |--------------------------------------------------------------------------
        */

        $middleware->alias([
            'permission' => PermissionMiddleware::class,
            'role' => RoleMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Cookies
        |--------------------------------------------------------------------------
        */

        $middleware->encryptCookies(
            except: [
                'appearance',
                'sidebar_state',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Web middleware
        |--------------------------------------------------------------------------
        */

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*')
                || $request->expectsJson(),
        );


        /*
        |--------------------------------------------------------------------------
        | Páginas de error con el diseño del sitio
        |--------------------------------------------------------------------------
        |
        | El 404 siempre usa la página propia. Los errores de servidor solo
        | fuera de modo debug, para no ocultar el detalle mientras se desarrolla.
        |
        */

        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();

            $usePage = $status === 404
                || (! app()->hasDebugModeEnabled() && in_array($status, [403, 500, 503], true));

            if (! $usePage || $request->expectsJson() || $request->is('api/*')) {
                return $response;
            }

            $title = $status === 404 ? 'Página no encontrada' : 'Algo salió mal';

            return Inertia::render('Error', [
                'status' => $status,
                'seo' => Seo::make([
                    'title' => $title,
                    'description' => 'La página que buscas no está disponible. Conoce los proyectos y servicios de construcción en madera de Grupo Gilant.',
                    'robots' => 'noindex, follow',
                ]),
            ])
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })
    ->create();
