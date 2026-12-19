<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\ProtectDemoMode;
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
        $middleware->web(append: [
            HandleInertiaRequests::class,
            ProtectDemoMode::class,
        ]);

        // هدایت کاربران احراز هویت نشده به صفحه ورود مدیریت
        $middleware->redirectGuestsTo(fn (Request $request) => route('admin.login'));

        // هدایت مدیر لاگین‌شده به داشبورد در صورت مراجعه به صفحه ورود
        $middleware->redirectUsersTo(fn (Request $request) => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();