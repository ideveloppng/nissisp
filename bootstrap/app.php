<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // REGISTER THE ALIAS HERE
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class, // Ensure signed is here too
        ]);

        $middleware->append(\App\Http\Middleware\PreventBackHistoryCache::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Laravel maps TokenMismatchException to a plain 419 HttpException
        // before renderable callbacks run, so match on the status code here.
        $exceptions->render(function (HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                return redirect()->route('login')
                    ->with('status', 'Your session expired. Please log in again.');
            }
        });
    })->create();
