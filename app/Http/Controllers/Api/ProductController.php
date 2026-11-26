<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BatchProductsRequest;
use App\Http\Resources\ProductDetailResource;
use App\Http\Resources\ProductListResource;
use App\Services\ProductService;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * Return a paginated, filterable list of visible-category products.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'category_id',
            'category',
            'categories',
            'search',
            'keyword',
            'min_price',
            'price_from',
            'max_price',
            'price_to',
            'featured',
            'sort',
        ]);

        $perPage = min(max($request->integer('per_page', 12), 1), 24);
        $paginator = $this->productService->getCatalogProducts($filters, $perPage);

        return ApiResponse::paginated(
            $paginator,
            ProductListResource::collection($paginator->items())->resolve(),
            'Truy xuất danh sách sản phẩm thành công',
        );
    }

    /**
     * Return full details for a single product by slug, including gallery and specifications.
     */
    public function show(string $slug): JsonResponse
    {
        try {
            $product = $this->productService->getProductDetail($slug);
        } catch (ModelNotFoundException) {
            return ApiResponse::error(
                'Không tìm thấy sản phẩm yêu cầu',
                Response::HTTP_NOT_FOUND,
            );
        }

        return ApiResponse::success(
            (new ProductDetailResource($product))->resolve(),
            'Truy xuất chi tiết sản phẩm thành công',
        );
    }

    /**
     * Return details for a batch of product IDs stored in the client wishlist.
     */
    public function batch(BatchProductsRequest $request): JsonResponse
    {
        /** @var array<int, int|string> $ids */
        $ids = $request->validated('ids');
        $products = $this->productService->getBatchProducts($ids);

        return ApiResponse::success(
            ProductListResource::collection($products)->resolve(),
            'Truy xuất danh sách sản phẩm yêu thích thành công',
        );
    }
}
