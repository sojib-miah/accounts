<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CheckUserPackage;
use App\Http\Middleware\CountUniqueVisitor;
use App\Http\Middleware\EnsureOwnsRecord;
use App\Http\Middleware\EnsureRoutePermission;
use App\Http\Middleware\HasRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // api: __DIR__ . '/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', [
            CountUniqueVisitor::class,
            SetLocale::class,
        ]);
        $middleware->alias([
            'auth' => Authenticate::class,
            'role' => RoleMiddleware::class,
            'hasrole' => HasRole::class,
            'owns' => EnsureOwnsRecord::class,
            'route.permission' => EnsureRoutePermission::class,
            'package' => CheckUserPackage::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // A record that others still refer to cannot be deleted (foreign key).
        $exceptions->render(function (QueryException $exception, Request $request) {
            if (! $request->isMethod('DELETE') || (string) $exception->getCode() !== '23000') {
                return null;
            }

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => __('messages.record_in_use')], 422)
                : back()->with('error', __('messages.record_in_use'));
        });
    })->create();
