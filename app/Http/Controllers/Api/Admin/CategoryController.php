<?php

namespace App\Http\Controllers\Api\Admin;

use App\Exceptions\CategoryHasProductsException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Http\Resources\AdminCategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    /**
     * Return a paginated list of all categories (including hidden) for Admin CMS.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->toString();
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $categories = $this->categoryService->getPaginatedList($search, $perPage);

        return ApiResponse::paginated(
            $categories,
            AdminCategoryResource::collection($categories->items())->resolve(),
            'Truy xuất danh sách danh mục quản trị thành công',
        );
    }

    /**
     * Store a newly created category.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->createCategory($request->validated());
        $category->loadCount('products');

        return ApiResponse::success(
            (new AdminCategoryResource($category))->resolve(),
            'Thêm danh mục thành công.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Return a single category with its product count.
     */
    public function show(Category $category): JsonResponse
    {
        $category->loadCount('products');

        return ApiResponse::success(
            (new AdminCategoryResource($category))->resolve(),
            'Truy xuất chi tiết danh mục thành công',
        );
    }

    /**
     * Update an existing category via PUT or PATCH.
     */
    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $updated = $this->categoryService->updateCategory($category, $request->validated());
        $updated->loadCount('products');

        return ApiResponse::success(
            (new AdminCategoryResource($updated))->resolve(),
            'Cập nhật danh mục thành công.',
        );
    }

    /**
     * Toggle the public visibility state of a category.
     */
    public function toggleVisibility(Category $category): JsonResponse
    {
        $updated = $this->categoryService->toggleVisibility($category);
        $updated->loadCount('products');

        return ApiResponse::success(
            (new AdminCategoryResource($updated))->resolve(),
            'Đã cập nhật trạng thái hiển thị danh mục.',
        );
    }

    /**
     * Delete a category when it has no dependent products (RESTRICT constraint).
     */
    public function destroy(Category $category): JsonResponse
    {
        try {
            $this->categoryService->deleteCategory($category);
        } catch (CategoryHasProductsException $exception) {
            return ApiResponse::error(
                $exception->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY,
                ['category' => [$exception->getMessage()]],
            );
        }

        return ApiResponse::success(null, 'Xóa danh mục thành công.');
    }
}
