<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
    ) {}

    /**
     * Display a paginated, filterable list of products.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $categoryId = $request->integer('category_id') ?: null;
        $requestedSort = $request->string('sort')->trim()->toString();
        $sort = in_array($requestedSort, ['newest', 'price_asc', 'price_desc'], true)
            ? $requestedSort
            : 'newest';

        $products = $this->productService->getAdminProducts($search, $categoryId, 10, $sort);
        $categories = $this->categoryService->getAllCategories();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
            'sort' => $sort,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = $this->categoryService->getAllCategories();

        return view('admin.products.form', [
            'product' => null,
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created product with thumbnail, gallery images, and specifications.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $galleryFiles = $request->file('gallery_images', []);

        $this->productService->createProduct(
            $request->validated(),
            $request->file('thumbnail'),
            is_array($galleryFiles) ? $galleryFiles : [],
            $request->user()?->id,
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm mới thành công.');
    }

    /**
     * Show the form for editing an existing product.
     */
    public function edit(Product $product): View
    {
        $product->load(['category', 'images', 'specifications']);
        $categories = $this->categoryService->getAllCategories();

        return view('admin.products.form', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update an existing product, its thumbnail, gallery images, and specifications.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $galleryFiles = $request->file('gallery_images', []);

        $this->productService->updateProduct(
            $product,
            $request->validated(),
            $request->file('thumbnail'),
            is_array($galleryFiles) ? $galleryFiles : [],
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công.');
    }

    /**
     * Toggle whether a product is featured on the homepage.
     */
    public function toggleFeature(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $updated = $this->productService->toggleFeaturedStatus($product);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_featured' => $updated->is_featured,
                'message' => 'Đã cập nhật trạng thái hiển thị thành công.',
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Đã cập nhật trạng thái hiển thị thành công.');
    }

    /**
     * Delete a product and clean up its associated images and specifications.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->deleteProduct($product);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công.');
    }
}
