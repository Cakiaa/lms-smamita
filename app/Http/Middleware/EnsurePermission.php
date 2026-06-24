<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    // ->middleware('permission:users.create')
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();
        if (! $user || ! $user->is_active) {
            abort(403, 'Akun tidak aktif.');
        }
        foreach ($permissions as $permission) {
            if (! $user->hasPermission($permission)) {
                abort(403, "Izin '{$permission}' tidak dimiliki.");
            }
        }
        return $next($request);
    }
}
