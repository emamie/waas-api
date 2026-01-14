<?php

namespace App\Http\Responses;

use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiResponse {

    public static function success(array $data, ?int $code=200): JsonResponse {

        return response()->json([
            'status' => 'success',
            'code' => $code,
            'data' => [...$data],
        ], 200);
    }

    public static function success_paginated(array $data, LengthAwarePaginator $paginator, ?int $code=200): JsonResponse {

        return response()->json([
            'status' => 'success',
            'code' => $code,
            'data' => [...$data],
            ...get_pagination_info($paginator)
        ], 200);
    }

    public static function error(int $code, ?array $errors=null, ?string $message=null): JsonResponse {

        if ($code === 404 && is_null($errors)) {
            $errors = ['رکورد مورد نظر یافت نشد'];
            $message = $message ?: 'رکورد مورد نظر یافت نشد';
        }
        
        if (is_null($message)) {
            $message = 'خطایی رخ داده است';
        }
        
        if (is_null($errors)) {
            $errors = [$message];
        }

        return response()->json([
            'status' => 'error',
            'code' => $code,
            'message' => $message,
            'errors' => $errors,
        ], 200);
    }

    public static function noContent(): Response {

        return response()->noContent();
    }

}
