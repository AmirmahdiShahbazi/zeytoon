<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProtectDemoMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('zeytoon.demo_mode')) {
            return $next($request);
        }

        if ($request->isMethodSafe()) {
            return $next($request);
        }

        // اجازه ورود، خروج و شبیه‌سازی فرم رزرو عمومی (که خودش بدون ذخیره در دیتابیس پاسخ می‌دهد)
        if ($request->routeIs('admin.login.attempt', 'admin.logout', 'reservation.store')) {
            return $next($request);
        }

        return back()->with(
            'error',
            'در نسخه دمو امکان افزودن، ویرایش یا حذف اطلاعات در پایگاه داده وجود ندارد.'
        );
    }
}