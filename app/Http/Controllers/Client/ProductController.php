<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
    ) {}

    /**
     * Display the paginated product catalog with category, price, search, and sort filters.
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);

        return view('client.products.index', [
            'products' => $this->productService->getCatalogProducts($filters, 12),
            'categories' => $this->categoryService->getVisibleCategories(),
            'currentCategory' => null,
            'filters' => $filters,
            'emptySearchError' => false,
        ]);
    }

    /**
     * Display products scoped to a specific visible category slug.
     */
    public function byCategory(Request $request, string $slug): View
    {
        $category = $this->categoryService->getVisibleCategoryBySlug($slug);

        if ($category === null) {
            abort(404);
        }

        $filters = $this->extractFilters($request);

        if (empty($filters['categories'])) {
            $filters['category_id'] = $category->id;
            $filters['categories'] = [$category->id];
        }

        return view('client.products.index', [
            'products' => $this->productService->getCatalogProducts($filters, 12),
            'categories' => $this->categoryService->getVisibleCategories(),
            'currentCategory' => $category,
            'filters' => $filters,
            'emptySearchError' => false,
        ]);
    }

    /**
     * Handle keyword search queries across product names and reference codes.
     */
    public function search(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $hasSearchParam = $request->has('search') || $request->has('keyword');
        $emptySearchError = $hasSearchParam && $filters['search'] === '';

        return view('client.products.index', [
            'products' => $this->productService->getCatalogProducts($filters, 12),
            'categories' => $this->categoryService->getVisibleCategories(),
            'currentCategory' => null,
            'filters' => $filters,
            'emptySearchError' => $emptySearchError,
        ]);
    }

    /**
     * Display the product detail page with gallery switcher and category-specific specifications.
     */
    public function show(string $slug): View
    {
        $product = $this->productService->getProductDetail($slug);
        $specifications = $this->productService->getOrderedSpecifications($product);
        $relatedProducts = $this->productService->getRelatedProducts($product, 4);

        $galleryUrls = collect([$product->thumbnailUrl()])
            ->merge($product->images->map(fn ($image): string => $image->imageUrl()))
            ->unique()
            ->values()
            ->all();

        return view('client.products.show', [
            'product' => $product,
            'specifications' => $specifications,
            'relatedProducts' => $relatedProducts,
            'galleryUrls' => $galleryUrls,
        ]);
    }

    /**
     * Extract and normalize supported query filter parameters from the HTTP request.
     *
     * @return array{
     *     categories: list<int>,
     *     search: string,
     *     min_price: string,
     *     max_price: string,
     *     featured: bool,
     *     sort: string
     * }
     */
    private function extractFilters(Request $request): array
    {
        $selectedCategories = collect((array) $request->input('categories', []))
            ->when(
                $request->filled('category_id'),
                fn ($collection) => $collection->push($request->input('category_id'))
            )
            ->map(fn (mixed $id): int => (int) $id)
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        $search = trim((string) $request->input('search', $request->input('keyword', '')));
        $sort = (string) $request->input('sort', 'newest');

        if (! in_array($sort, ['newest', 'price_asc', 'price_desc'], true)) {
            $sort = 'newest';
        }

        return [
            'categories' => $selectedCategories,
            'search' => $search,
            'min_price' => trim((string) $request->input('min_price', $request->input('price_from', ''))),
            'max_price' => trim((string) $request->input('max_price', $request->input('price_to', ''))),
            'featured' => $request->boolean('featured'),
            'sort' => $sort,
        ];
    }
}
