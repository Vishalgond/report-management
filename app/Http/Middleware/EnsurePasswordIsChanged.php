<?php

namespace App\Http\Middleware;

use Closure;
use App\Filament\Pages\ChangePassword;

class EnsurePasswordIsChanged
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if (
            $request->routeIs('filament.admin.auth.logout') ||
            $request->routeIs('filament.admin.auth.email-verification.prompt') ||
            $request->routeIs('filament.admin.auth.email-verification.verify') ||
            $request->routeIs('filament.admin.auth.password.reset') ||
            $request->routeIs('filament.admin.auth.password.change')
        ) {
            return $next($request);
        }
        if (
            $user &&
            $user->must_change_password &&
            ! $request->routeIs(ChangePassword::getRouteName())
        ) {
            return redirect(ChangePassword::getUrl());
        }

        return $next($request);
    }
}
