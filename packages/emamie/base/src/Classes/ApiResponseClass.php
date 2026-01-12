<?php

namespace Emamie\Base\Classes;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApiResponseClass
{
    /**
     * Rollback transaction and throw exception
     */
    public static function rollback($e, $message = "Something went wrong! Process not completed")
    {
        DB::rollBack();
        self::throw($e, $message);
    }

    /**
     * Throw HTTP response exception
     */
    public static function throw($e, $message = "Something went wrong! Process not completed", $code = 500)
    {
        Log::info($e);
        $response = [
            'status' => 'error',
            'error' => [
                'code' => $code,
                'message' => [$message],
            ],
        ];

        // Create HttpResponseException with only the response
        // Don't pass the previous exception to avoid type issues with exception codes
        throw new HttpResponseException(response()->json($response, 200));
    }

    /**
     * Send success response
     */
    public static function sendResponse($result, $message = '', $code = 200)
    {
        $response = [
            'status' => 'success',
            'data' => $result
        ];
        if (!empty($message)) {
            $response['message'] = $message;
        }
        return response()->json($response, 200);
    }
}
