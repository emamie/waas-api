<?php

namespace App\Http\Responses;

use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ApiResponse {

    public static function success(array $data, ?int $code=200): JsonResponse {

        return response()->json([
            'status' => 'success',
            'data' => [...$data],
        ], $code);
    }

    public static function success_paginated(array $data, LengthAwarePaginator $paginator, ?int $code=200): JsonResponse {

        return response()->json([
            'status' => 'success',
            'data' => [...$data],
            ...get_pagination_info($paginator)
        ], $code);
    }

    public static function error(int $code, ?array $message=null): JsonResponse {

        if ($code===404 && is_null($message)) $message = ['رکورد مورد نظر یافت نشد'];
        // if ($code===500 && is_null($message)) $message = ['متاسفانه در انجام فرایند مورد نظر مشکل ناشناخته‌ای بوجود آمد و علمیات ناموفق بود.'];

        return response()->json([
            'status' => 'error',
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ], $code);
    }

    public static function noContent(): Response {

        return response()->noContent();
    }

}
