<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_kpi_statistics_and_five_most_recent_products(): void
    {
        $admin = User::factory()->create();
        $visibleCategory = Category::factory()->create(['is_visible' => true]);
        $hiddenCategory = Category::factory()->hidden()->create();

        Product::factory()->count(4)->featured()->create([
            'category_id' => $visibleCategory->id,
            'created_at' => now(),
        ]);

        Product::factory()->count(3)->create([
            'category_id' => $hiddenCategory->id,
            'created_at' => now()->subWeeks(2),
        ]);

        $latestProduct = Product::factory()->create([
            'category_id' => $visibleCategory->id,
            'name' => 'HVL99 Royal Tourbillon',
            'reference_code' => 'KS-RT999',
            'created_at' => now()->addMinute(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total_products'] === 8
                    && $stats['products_this_week'] === 5
                    && $stats['total_categories'] === 2
                    && $stats['hidden_categories'] === 1
                    && $stats['featured_products'] === 4
                    && $stats['recent_products']->count() === 5;
            })
            ->assertSee($latestProduct->name)
            ->assertSee('KS-RT999');
    }

    public function test_dashboard_escapes_xss_in_product_and_category_names(): void
    {
        $admin = User::factory()->create();
        $category = Category::factory()->create([
            'name' => '<script>alert("cat")</script>',
        ]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Watch <script>alert("xss")</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertDontSee('<script>alert("cat")</script>', false)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }
}
