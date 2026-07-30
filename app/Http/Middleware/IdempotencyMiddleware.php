<?php

namespace App\Http\Middleware;

use App\Models\IdempotencyKey;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $idempotencyKey = $request->header('Idempotency-Key');

        // Only enforce for mutating HTTP methods with Idempotency-Key header provided
        if (! $idempotencyKey || ! in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return $next($request);
        }

        $actorId = Auth::id() ?? 0;
        $keyHash = hash('sha256', $idempotencyKey);
        $routeHash = hash('sha256', $request->path());
        $requestHash = hash('sha256', json_encode($request->all(), JSON_THROW_ON_ERROR));

        // Check if idempotency key exists
        $existing = IdempotencyKey::where('actor_id', $actorId)
            ->where('key_hash', $keyHash)
            ->where('route_hash', $routeHash)
            ->first();

        if ($existing) {
            // Validate payload match
            if ($existing->request_hash !== $requestHash) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('تم استخدام مفتاح التكرار (Idempotency-Key) مع بيانات طلب مختلفة.'),
                ], 409);
            }

            // Return cached response if locked/completed
            if ($existing->response_payload_encrypted && $existing->response_status) {
                $decryptedPayload = json_decode(Crypt::decryptString($existing->response_payload_encrypted), true);
                return response()->json($decryptedPayload, $existing->response_status);
            }
        }

        // Create lock record
        $record = IdempotencyKey::create([
            'actor_id' => $actorId,
            'key_hash' => $keyHash,
            'route_hash' => $routeHash,
            'method' => $request->method(),
            'request_hash' => $requestHash,
            'locked_at' => now(),
            'expires_at' => now()->addHours((int) config('san3a.idempotency.ttl_hours', 24)),
        ]);

        /** @var Response $response */
        $response = $next($request);

        // Save response if successful JSON response
        if ($response instanceof JsonResponse && $response->isSuccessful()) {
            $payload = $response->getData(true);
            $record->update([
                'response_status' => $response->getStatusCode(),
                'response_payload_encrypted' => Crypt::encryptString(json_encode($payload)),
            ]);
        }

        return $response;
    }
}
