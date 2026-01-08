<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $this->extractApiKey($request);

        if (empty($apiKey)) {
            return response()->json(['message' => 'API key is required.'], 401);
        }

        $keyRecord = ApiKey::query()
            ->where('api_key', $apiKey)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();

        if (!$keyRecord) {
            return response()->json(['message' => 'API key is invalid or expired.'], 401);
        }

        $keyRecord->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('api_key', $keyRecord);

        return $next($request);
    }

    private function extractApiKey(Request $request): ?string
    {
        $headerKey = $request->header('X-API-KEY');
        if (!empty($headerKey)) {
            return $headerKey;
        }

        $authHeader = $request->header('Authorization');
        if (is_string($authHeader) && str_starts_with($authHeader, 'Bearer ')) {
            return trim(substr($authHeader, 7));
        }

        return $request->query('api_key');
    }
}
