<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;


class AuthSystem
{
    public function handle($request, Closure $next)
    {
        try {
            $key  = $request->header('x-api-key');
            Log::info([$key, config('app.api_key')]);
            if (empty($key) || empty(config('app.api_key')) || $key !== config('app.api_key')) {
                throw new HttpException(401,'Wrong api key');
             }

        } catch (Exception $e) {
            return $this->responseError(401, $e->getMessage());
        } catch (HttpException $e) {
            return $this->responseError($e->getStatusCode(), $e->getMessage());
        }
        
        // ادامه پردازش درخواست اگر توکن معتبر باشد
        return $next($request);
    }

    private function responseError($code, $message)
    {
        return response()->json([
            'status' => 'error',
            'error' => [
                'code' => $code,
                'message' => [$message],
            ],
        ], $code);
    }   
}
