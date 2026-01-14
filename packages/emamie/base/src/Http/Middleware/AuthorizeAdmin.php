<?php

namespace Emamie\Base\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Emamie\Base\Services\AdminAuthService;
use App\Http\Responses\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthorizeAdmin {

    public function handle(Request $request, Closure $next): Response {

        // Skip authentication if disabled for local development
        if (config('auth.disabled', false) && !app()->isProduction()) {
            // Set a default UUID for development
            $request->attributes->set('waas_uuid', '00000000-0000-0000-0000-000000000000');
            return $next($request);
        }

        try {

            $payload = AdminAuthService::get_payload();
            $request->attributes->set('waas_uuid', $payload['sub']);
            //We can get scope from $payload['scope']

        }catch (HttpException $e) {
            return ApiResponse::error(code: $e->getStatusCode(), errors: [$e->getMessage()], message: $e->getMessage());
        } catch (\Exception $e) {
            return ApiResponse::error(code: 401, errors: [$e->getMessage()], message: 'خطا در احراز هویت');
        }

        //Token is Valid:
        return $next($request);
    }

}
