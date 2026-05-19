<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SystemMaintenanceGuard
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        $user = auth()->user();
        $isSuperAdmin = $user?->role === 'super_admin';
        $isSettingsRoute = $request->is('admin/settings') ||
            $request->is('admin/settings/*');

        if (
            $isSuperAdmin &&
            $isSettingsRoute
        ) {
            return $next($request);
        }

        if (
            setting('maintenance_mode') &&
            ! $isSuperAdmin
        ) {
            abort(
                503,
                'FastNet is under maintenance'
            );
        }

        return $next($request);
    }
}
