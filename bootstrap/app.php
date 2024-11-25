<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, Throwable $e) {
            if (!config('app.debug') && in_array($response->getStatusCode(), [500, 503, 404, 403, 419])) {
                $messages = [
                    404 => 'Page not found.',
                    419 => 'Page expired',
                    500 => 'Server error, please try again later.',
                    403 => strlen($e->getMessage()) > 0 ? $e->getMessage() : 'Forbidden',

                ];

                $data['code'] = (string) $response->getStatusCode();

                $data['message'] = $messages[$response->getStatusCode()] ?? $e->getMessage();
                return response()->view('pages.error-page', compact('data'));
            }

            return $response;
        });
    })->create();
