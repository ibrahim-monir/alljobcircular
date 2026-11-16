<?php

namespace App\Http\Middleware;

use App\Models\AdminAuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditAdminMutation
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $user = $request->user();

        if ($user?->role === 'admin' && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            AdminAuditLog::create([
                'actor_id' => $user->id,
                'action' => substr(optional($request->route())->getName() ?? 'unknown', 0, 190),
                'method' => $request->method(),
                'status_code' => $response->getStatusCode(),
            ]);
        }

        return $response;
    }
}
