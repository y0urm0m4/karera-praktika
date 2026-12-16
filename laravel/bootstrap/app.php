<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'checkRole' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            if ($response instanceof RedirectResponse && $exception instanceof ValidationException && $request->hasSession()) {
                $input = $request->session()->getOldInput();
                $errors = $exception->validator->errors();

                // Rejected array values cannot be rendered in scalar form controls.
                $safeInput = array_filter($input, static fn ($value, $field): bool => ! is_array($value)
                    || ! $errors->has((string) $field), ARRAY_FILTER_USE_BOTH);

                if ($safeInput !== $input) {
                    $response->withInput($safeInput);
                }
            }

            return $response;
        });
    })->create();
