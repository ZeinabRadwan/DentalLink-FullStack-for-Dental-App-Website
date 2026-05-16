<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Apply API rate limiting from config. Uses 'api' limiter for guest and 'api-auth' for authenticated.
 */
class ThrottleApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->user()
            ? 'api-auth:' . $request->user()->id
            : 'api:' . $request->ip();

        $limit = $request->user()
            ? config('api.throttle.auth', 120)
            : config('api.throttle.guest', 60);

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
                'code' => config('api.error_codes.too_many_requests', 'TOO_MANY_REQUESTS'),
                'retry_after' => RateLimiter::availableIn($key),
            ], 429);
        }

        RateLimiter::hit($key, 60); // 1 minute decay

        $response = $next($request);

        return $this->addRateLimitHeaders($response, $key, $limit);
    }

    protected function addRateLimitHeaders(Response $response, string $key, int $limit): Response
    {
        $response->headers->set('X-RateLimit-Limit', $limit);
        $response->headers->set('X-RateLimit-Remaining', (string) max(0, $limit - RateLimiter::attempts($key)));

        return $response;
    }
}
