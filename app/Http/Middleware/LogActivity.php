<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    /**
     * Mencatat aksi tulis (POST/PUT/PATCH/DELETE) ke audit log.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            // Lewati endpoint yang berisik
            if (! $request->is('logout', 'login')) {
                ActivityLog::create([
                    'user_id' => $request->user()->id,
                    'action' => strtolower($request->method()),
                    'description' => $request->path(),
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 255),
                ]);
            }
        }

        return $response;
    }
}
