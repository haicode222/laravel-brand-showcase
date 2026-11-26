<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    /**
     * Return all visible categories with product counts.
     */
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getVisibleCategories();

        return ApiResponse::success(
            CategoryResource::collection($categories)->resolve(),
            'Truy xuất danh sách danh mục thành công',
        );
    }

    /**
     * Return details for a single visible category by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $category = $this->categoryService->getVisibleCategoryBySlug($slug);

        if ($category === null) {
            return ApiResponse::error(
                'Không tìm thấy danh mục yêu cầu',
                Response::HTTP_NOT_FOUND,
            );
        }

        return ApiResponse::success(
            (new CategoryResource($category))->resolve(),
            'Truy xuất chi tiết danh mục thành công',
        );
    }
}
