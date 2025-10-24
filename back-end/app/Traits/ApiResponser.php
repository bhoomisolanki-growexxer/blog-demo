<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

trait ApiResponser
{
    /**
     * Standardized success response.
     *
     * @param mixed $data The main data payload.
     * @param string $message A descriptive success message.
     * @param int $code The HTTP status code.
     * @return JsonResponse
     */
    protected function success($data = null, $message = 'Success', $code = Response::HTTP_OK)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Standardized error response.
     *
     * @param string $message A descriptive error message.
     * @param int $code The HTTP status code.
     * @param mixed $errors Detailed error information (e.g., validation errors).
     * @return JsonResponse
     */
    protected function error(string $message = 'An error occurred', int $code = Response::HTTP_BAD_REQUEST, mixed $errors = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }
}