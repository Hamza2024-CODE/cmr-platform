<?php

namespace App\Http\Middleware;

use App\Services\AuditLogger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AuditRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Correlation Request ID
        if (! $request->headers->has('X-Request-ID')) {
            $requestId = (string) Str::uuid();
            $request->headers->set('X-Request-ID', $requestId);
        } else {
            $requestId = $request->header('X-Request-ID');
        }

        /** @var Response $response */
        $response = $next($request);

        // 2. Set Correlation ID on response
        $response->headers->set('X-Request-ID', $requestId);

        // 3. Log mutating HTTP actions automatically
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) && $response->isSuccessful()) {
            AuditLogger::log(
                action: 'http_' . strtolower($request->method()),
                entityType: 'http_request',
                entityId: null,
                oldValues: null,
                newValues: [
                    'path' => $request->path(),
                    'query' => $request->query(),
                    'status' => $response->getStatusCode(),
                ]
            );
        }

        return $response;
    }
}
