<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\AppAuthService;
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

        try {

            $payload = AppAuthService::get_payload();

            $request->attributes->set('waas_uuid', $payload['sub']);

            $user = $this->userRepository->getUserById($payload['sub']);

            // If user is not found, return an unauthorized response
            if (!$user) {
                return ApiResponse::error(code: 401, message: ['User not found']);
            }

            $request->attributes->set('waas_user', $user);

        }catch (HttpException $e) {
            return ApiResponse::error(code: $e->getStatusCode(), message: [$e->getMessage()]);
        } catch (\Exception $e) {
            return ApiResponse::error(code: 401, message: [$e->getMessage()]);
        }

        //Token is Valid:
        return $next($request);
    }

}
