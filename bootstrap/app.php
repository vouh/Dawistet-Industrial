<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Support\FriendlyError;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
        $middleware->alias([
            'password.changed' => \App\Http\Middleware\EnsurePasswordChanged::class,
            'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'not_suspended' => \App\Http\Middleware\EnsureNotSuspended::class,
            'admin.fresh' => \App\Http\Middleware\EnsureAdminSessionFresh::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Database unreachable: a friendly 503 instead of a raw 500. Still logged.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (config('app.debug') || ! FriendlyError::isDatabaseDown($e)) {
                return null;
            }

            return $request->expectsJson()
                ? response()->json(FriendlyError::for(503, 'database'), 503)
                : response()->view('errors.5xx', ['status' => 503, 'reason' => 'database'], 503);
        });

        // Background requests get the same plain wording as the error pages.
        // 422 is left alone: validation messages belong next to the form fields.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();
            if (config('app.debug') || ! $request->expectsJson() || $status < 400 || $status === 422 || FriendlyError::isDatabaseDown($e)) {
                return $response;
            }

            $keep = array_filter($response->headers->all(), fn ($name) => $name === 'retry-after' || str_starts_with($name, 'x-ratelimit'), ARRAY_FILTER_USE_KEY);

            return response()->json(FriendlyError::for($status), $status, $keep);
        });
    })->create();
