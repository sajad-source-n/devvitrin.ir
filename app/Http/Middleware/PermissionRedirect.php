<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PermissionRedirect
{
    public function handle($request, Closure $next, $permission)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login');
        }

        if (!Auth::guard('admin')->user()->can($permission)) {
            return redirect()->route('dashboard')->with('error', 'شما دسترسی لازم را ندارید.');
        }

        return $next($request);
    }

}
