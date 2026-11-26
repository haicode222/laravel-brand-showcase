<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * Display the CMS overview dashboard with summary metrics and recent products.
     */
    public function index(): View
    {
        $stats = $this->productService->getDashboardStats();

        return view('admin.dashboard', [
            'stats' => $stats,
        ]);
    }
}
