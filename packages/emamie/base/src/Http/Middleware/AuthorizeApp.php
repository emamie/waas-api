<?php

namespace Emamie\Base\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Emamie\Base\Services\AppAuthService;
use App\Http\Responses\ApiResponse;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\UserRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthorizeApp {

    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository) {
        $this->userRepository = $userRepository;
    }

    public function handle(Request $request, Closure $next): Response {

        // Skip authentication if disabled for local development
        if (config('auth.disabled', false) && !app()->isProduction()) {
            // Set a default UUID for development
            $request->attributes->set('waas_uuid', '00000000-0000-0000-0000-000000000000');
            // Try to get a default user or set null
            $defaultUser = $this->userRepository->getUserById('00000000-0000-0000-0000-000000000000');
            if ($defaultUser) {
                $request->attributes->set('waas_user', $defaultUser);
            }
            return $next($request);
        }

        try {

            $payload = AppAuthService::get_payload();

            $request->attributes->set('waas_uuid', $payload['sub']);

            $user = $this->userRepository->getUserById($payload['sub']);

            // If user is not found, return an unauthorized response
            if (!$user) {
                return ApiResponse::error(code: 401, errors: ['User not found'], message: 'کاربر یافت نشد');
            }

            $request->attributes->set('waas_user', $user);

        }catch (HttpException $e) {
            return ApiResponse::error(code: $e->getStatusCode(), errors: [$e->getMessage()], message: $e->getMessage());
        } catch (\Exception $e) {
            return ApiResponse::error(code: 401, errors: [$e->getMessage()], message: 'خطا در احراز هویت');
        }

        //Token is Valid:
        return $next($request);
    }

}
