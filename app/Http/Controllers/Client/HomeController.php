<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
    ) {}

    /**
     * Display the brand showcase homepage with hero slider, featured products, and visible categories.
     */
    public function index(): View
    {
        $homeData = $this->productService->getHomePageData();
        $visibleCategories = $this->categoryService->getVisibleCategories();
        $categoryCovers = $this->categoryService->getCategoryCovers($visibleCategories);

        return view('client.home', [
            'featuredProducts' => $homeData['featured_products'],
            'latestProducts' => $homeData['latest_products'],
            'categories' => $visibleCategories,
            'categoryCovers' => $categoryCovers,
        ]);
    }

    /**
     * Display the HVL99 brand heritage and craftsmanship story page.
     */
    public function about(): View
    {
        $visibleCategories = $this->categoryService->getVisibleCategories();
        $categoryCovers = $this->categoryService->getCategoryCovers($visibleCategories);

        return view('client.about', [
            'categories' => $visibleCategories,
            'categoryCovers' => $categoryCovers,
        ]);
    }
}
