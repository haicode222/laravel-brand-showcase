<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\CategoryHasProductsException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    /**
     * Display a paginated, searchable list of categories.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $categories = $this->categoryService->getPaginatedList($search);

        return view('admin.categories.index', [
            'categories' => $categories,
            'search' => $search,
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        $this->categoryService->createCategory($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Thêm danh mục thành công.');
    }

    /**
     * Update an existing category.
     */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->categoryService->updateCategory($category, $request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Cập nhật danh mục thành công.');
    }

    /**
     * Toggle the public visibility status of a category.
     */
    public function toggleVisibility(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        $updated = $this->categoryService->toggleVisibility($category);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_visible' => $updated->is_visible,
                'message' => 'Đã cập nhật trạng thái hiển thị danh mục.',
            ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Đã cập nhật trạng thái hiển thị danh mục.');
    }

    /**
     * Delete a category when it has no dependent products.
     */
    public function destroy(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        try {
            $this->categoryService->deleteCategory($category);
        } catch (CategoryHasProductsException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                    'products_count' => $exception->productsCount,
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            return redirect()
                ->route('admin.categories.index')
                ->with('error', $exception->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Xóa danh mục thành công.',
            ]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Xóa danh mục thành công.');
    }
}
