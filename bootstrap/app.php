<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Uses respond() because Statamic's 404s render themselves before render() callbacks run.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            // Skipping /golf itself prevents a redirect loop if that page is missing.
            $shouldRedirect = $response->getStatusCode() === 404
                && $request->isMethodSafe()
                && ! $request->expectsJson()
                && ! $request->is('golf', config('statamic.cp.route', 'cp').'/*');

            return $shouldRedirect ? redirect('/golf') : $response;
        });
    })->create();
