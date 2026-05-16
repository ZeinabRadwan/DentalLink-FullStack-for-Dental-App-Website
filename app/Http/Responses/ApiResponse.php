<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractCursorPaginator;
use Illuminate\Pagination\AbstractPaginator;

/**
 * Standard API response format for DentalLink API.
 *
 * Success: { "success": true, "message": "...", "data": {...} }
 * Paginated: { "success": true, "message": "...", "data": [...], "meta": {...}, "links": {...} }
 * Error: { "success": false, "message": "...", "code": "...", "errors": {...} }
 */
final class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'Success', int $status = 200): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
        ];

        if ($data instanceof ResourceCollection || $data instanceof JsonResource) {
            return $data->response()->setStatusCode($status);
        }

        if ($data instanceof AbstractPaginator || $data instanceof AbstractCursorPaginator) {
            $payload['data'] = $data->items();
            $payload['meta'] = [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ];
            $payload['links'] = [
                'first' => $data->url(1),
                'last' => $data->url($data->lastPage()),
                'prev' => $data->previousPageUrl(),
                'next' => $data->nextPageUrl(),
            ];
            return response()->json($payload, $status);
        }

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    public static function error(
        string $message = 'Error',
        int $status = 400,
        ?string $code = null,
        mixed $errors = null
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
            'code' => $code ?? self::defaultCodeForStatus($status),
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    public static function defaultCodeForStatus(int $status): string
    {
        return match (true) {
            $status === 422 => config('api.error_codes.validation', 'VALIDATION_ERROR'),
            $status === 401 => config('api.error_codes.unauthorized', 'UNAUTHORIZED'),
            $status === 403 => config('api.error_codes.forbidden', 'FORBIDDEN'),
            $status === 404 => config('api.error_codes.not_found', 'NOT_FOUND'),
            $status === 429 => config('api.error_codes.too_many_requests', 'TOO_MANY_REQUESTS'),
            $status >= 500 => config('api.error_codes.server_error', 'SERVER_ERROR'),
            default => 'ERROR',
        };
    }
}
