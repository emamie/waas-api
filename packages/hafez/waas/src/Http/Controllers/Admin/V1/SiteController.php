<?php

namespace Hafez\Waas\Http\Controllers\Admin\V1;

use Hafez\Waas\Http\Controllers\Controller;
use Hafez\Waas\Classes\ApiResponseClass;
use Hafez\Waas\Repositories\Contracts\SiteRepositoryInterface;
use Hafez\Waas\Http\Resources\SiteResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class SiteController extends Controller
{
    public function __construct(
        private readonly SiteRepositoryInterface $siteRepository
    ) {
        //
    }

    public function list(Request $request): JsonResponse
    {
        try {
            $sites = $this->siteRepository->getAllSites($request);
            return ApiResponseClass::sendResponse([
                'sites' => SiteResource::collection($sites->items()),
                'pagination' => [
                    'current_page' => $sites->currentPage(),
                    'per_page' => $sites->perPage(),
                    'total' => $sites->total(),
                    'last_page' => $sites->lastPage(),
                ],
            ]);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $site = $this->siteRepository->getOrFailSiteById($id);
            return ApiResponseClass::sendResponse(new SiteResource($site));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $site = $this->siteRepository->createSite($request->all());
            return ApiResponseClass::sendResponse(new SiteResource($site), '', 201);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $site = $this->siteRepository->updateSite($id, $request->all());
            return ApiResponseClass::sendResponse(new SiteResource($site));
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->siteRepository->deleteSite($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $exception) {
            return ApiResponseClass::throw($exception, $exception->getMessage(), (int)($exception->getCode() ?: 404));
        }
    }
}
