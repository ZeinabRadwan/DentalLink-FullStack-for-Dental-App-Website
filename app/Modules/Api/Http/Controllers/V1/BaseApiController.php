<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Base controller for all API (mobile) endpoints.
 * Uses Sanctum token auth and returns standardized JSON.
 */
abstract class BaseApiController extends Controller
{
    protected string $version = 'v1';

    /**
     * Standard success response. Wraps Resource/ResourceCollection with success and message.
     */
    protected function success(mixed $data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        if ($data instanceof JsonResource || $data instanceof ResourceCollection) {
            $response = $data->response()->setStatusCode($code);
            $payload = array_merge(
                ['success' => true, 'message' => $message],
                $response->getData(true)
            );
            $response->setData($payload);
            return $response;
        }

        return ApiResponse::success($data, $message, $code);
    }

    /**
     * Standard error response. Third arg: error code (string) or validation errors (array); fourth arg: errors when third is code.
     */
    protected function error(string $message = 'Error', int $code = 400, mixed $errorCodeOrErrors = null, mixed $errors = null): JsonResponse
    {
        if ($errors === null && is_array($errorCodeOrErrors)) {
            $errors = $errorCodeOrErrors;
            $errorCodeOrErrors = null;
        }
        $codeStr = is_string($errorCodeOrErrors) ? $errorCodeOrErrors : null;
        return ApiResponse::error($message, $code, $codeStr ?? ApiResponse::defaultCodeForStatus($code), $errors);
    }

    /**
     * Resolve per_page for pagination from request, clamped to config limits.
     */
    protected function perPage(Request $request): int
    {
        $default = config('api.pagination.default', 15);
        $max = config('api.pagination.max', 50);
        $perPage = (int) $request->input('per_page', $default);
        return min(max($perPage, 1), $max);
    }

    /**
     * Return cached result or compute and cache. Use for read-only list/detail endpoints.
     */
    protected function remember(string $key, int $ttl, callable $callback): mixed
    {
        if (! config('api.cache.enabled', true)) {
            return $callback();
        }
        $ttl = $ttl > 0 ? $ttl : config('api.cache.ttl', 300);
        return cache()->remember($key, $ttl, $callback);
    }
}
