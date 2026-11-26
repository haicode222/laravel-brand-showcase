<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Resources\ProductDetailResource;
use App\Http\Resources\ProductListResource;
use App\Models\Product;
use App\Services\ProductService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * Return a paginated list of all products for Admin CMS.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->toString();
        $categoryId = $request->integer('category_id') ?: null;
        $requestedSort = $request->string('sort')->trim()->toString();
        $sort = in_array($requestedSort, ['newest', 'price_asc', 'price_desc'], true)
            ? $requestedSort
            : 'newest';
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $products = $this->productService->getAdminProducts($search, $categoryId, $perPage, $sort);

        return ApiResponse::paginated(
            $products,
            ProductListResource::collection($products->items())->resolve(),
            'Truy xuất danh sách sản phẩm quản trị thành công',
        );
    }

    /**
     * Store a newly created product with thumbnail, gallery images, and specifications.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $galleryFiles = $request->file('gallery_images', []);

        $product = $this->productService->createProduct(
            $request->validated(),
            $request->file('thumbnail'),
            is_array($galleryFiles) ? $galleryFiles : [],
            $request->user()?->id,
        );

        return ApiResponse::success(
            (new ProductDetailResource($product))->resolve(),
            'Thêm sản phẩm mới thành công.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Return full details of a product for Admin CMS editing.
     */
    public function show(Product $product): JsonResponse
    {
        $product->load(['category', 'images', 'specifications']);

        return ApiResponse::success(
            (new ProductDetailResource($product))->resolve(),
            'Truy xuất chi tiết sản phẩm thành công',
        );
    }

    /**
     * Update an existing product via PUT or PATCH.
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $galleryFiles = $request->file('gallery_images', []);

        $updated = $this->productService->updateProduct(
            $product,
            $request->validated(),
            $request->file('thumbnail'),
            is_array($galleryFiles) ? $galleryFiles : [],
        );

        return ApiResponse::success(
            (new ProductDetailResource($updated))->resolve(),
            'Cập nhật sản phẩm thành công.',
        );
    }

    /**
     * Toggle the featured homepage pinning flag of a product.
     */
    public function toggleFeature(Product $product): JsonResponse
    {
        $updated = $this->productService->toggleFeaturedStatus($product);
        $updated->load('category:id,name,slug');

        return ApiResponse::success(
            (new ProductListResource($updated))->resolve(),
            'Đã cập nhật trạng thái hiển thị thành công.',
        );
    }

    /**
     * Delete a product and remove its associated media files and specifications.
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->productService->deleteProduct($product);

        return ApiResponse::success(null, 'Xóa sản phẩm thành công.');
    }
}
