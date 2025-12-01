<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle($request, Closure $next)
    {
        // چک کردن گارد admin
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('LoginAdmin');
        }

        // مهم‌ترین بخش: مجبور کردن لاراول برای استفاده از گارد admin
        Auth::shouldUse('admin');

        return $next($request);
    }
}
