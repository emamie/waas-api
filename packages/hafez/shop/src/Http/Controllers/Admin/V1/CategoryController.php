<?php

namespace Hafez\Shop\Http\Controllers\Admin\V1;

use Hafez\Shop\Http\Controllers\Controller;
use Hafez\Shop\Classes\ApiResponseClass;
use Hafez\Shop\Repositories\Contracts\CategoryRepositoryInterface;
use Hafez\Shop\Http\Resources\CategoryResource;
use Hafez\Shop\Http\Requests\StoreCategoryRequest;
use Hafez\Shop\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository
    ) {}

    public function list(Request $request): JsonResponse
    {
        try {
            $categories = $this->categoryRepository->getAllCategories($request);
            return ApiResponseClass::sendResponse([
                'categories' => CategoryResource::collection($categories->items()),
                'pagination' => [
                    'current_page' => $categories->currentPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                    'last_page' => $categories->lastPage(),
                ],
            ]);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    public function single(string $id): JsonResponse
    {
        try {
            $category = $this->categoryRepository->getOrFailCategoryById($id);
            return ApiResponseClass::sendResponse(new CategoryResource($category));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryRepository->createCategory($request->validated());
            return ApiResponseClass::sendResponse(new CategoryResource($category));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    public function update(UpdateCategoryRequest $request, string $id): JsonResponse
    {
        try {
            $category = $this->categoryRepository->updateCategory($id, $request->validated());
            return ApiResponseClass::sendResponse(new CategoryResource($category));
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 500));
        }
    }

    public function delete(string $id): JsonResponse
    {
        try {
            $this->categoryRepository->deleteCategory($id);
            return ApiResponseClass::sendResponse([], '', 200);
        } catch (Exception $e) {
            return ApiResponseClass::throw($e, $e->getMessage(), (int)($e->getCode() ?: 404));
        }
    }
}
