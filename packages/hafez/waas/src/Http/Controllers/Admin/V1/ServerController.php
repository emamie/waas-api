<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\ServerRepositoryInterface;
use Hafez\Waas\Http\Resources\ServerResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class ServerController extends Controller
{
    public function __construct(
        private readonly ServerRepositoryInterface $serverRepository
    ) {
        //
    }

    public function list(Request $request): JsonResponse
    {
        try {
            $servers = $this->serverRepository->getAllServers($request);
            return ApiResponseClass::sendResponse([
                'servers' => ServerResource::collection($servers->items()),
                'pagination' => [
                    'current_page' => $servers->currentPage(),
                    'per_page' => $servers->perPage(),
                    'total' => $servers->total(),
                    'last_page' => $servers->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $server = $this->serverRepository->getOrFailServerById($id);
            return ApiResponseClass::sendResponse(new ServerResource($server));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $server = $this->serverRepository->createServer($request->all());
            return ApiResponseClass::sendResponse(new ServerResource($server), '', 201);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $server = $this->serverRepository->updateServer($id, $request->all());
            return ApiResponseClass::sendResponse(new ServerResource($server));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->serverRepository->deleteServer($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
