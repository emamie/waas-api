<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AdminAuthService;
use App\Http\Responses\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthorizeAdmin {

    public function handle(Request $request, Closure $next): Response {

        try {

            $payload = AdminAuthService::get_payload();
            $request->attributes->set('waas_uuid', $payload['sub']);
            //We can get scope from $payload['scope']

        }catch (HttpException $e) {
            return ApiResponse::error(code: $e->getStatusCode(), message: [$e->getMessage()]);
        } catch (\Exception $e) {
            return ApiResponse::error(code: 401, message: [$e->getMessage()]);
        }

        //Token is Valid:
        return $next($request);
    }

}
