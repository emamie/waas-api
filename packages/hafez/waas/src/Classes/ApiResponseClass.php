<?php

namespace Hafez\Waas\Classes;

use Illuminate\Http\JsonResponse;

class ApiResponseClass
{
    /**
     * Send a successful response
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     * @return JsonResponse
     */
    public static function sendResponse($data, string $message = '', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ], 200);
    }

    /**
     * Send an error response
     *
     * @param string $message
     * @param int $code
     * @param mixed $errors
     * @return JsonResponse
     */
    public static function sendError(string $message, int $code = 400, $errors = null): JsonResponse
    {
        $response = [
            'status' => 'error',
            'code' => $code,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        } else {
            $response['errors'] = [$message];
        }

        return response()->json($response, 200);
    }

    /**
     * Throw an exception and return error response
     *
     * @param \Exception $exception
     * @param string $message
     * @param int $code
     * @return JsonResponse
     */
    public static function throw(\Exception $exception, string $message = '', int $code = 500): JsonResponse
    {
        return self::sendError(
            $message ?: $exception->getMessage(),
            $code
        );
    }
}

