<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlugGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_generates_slug_from_vietnamese_text_and_resolves_collisions(): void
    {
        // Arrange
        $first = Category::factory()->create([
            'name' => 'Đồng hồ cơ khí',
            'slug' => 'dong-ho-co-khi',
        ]);
        Category::factory()->create([
            'name' => 'Đồng hồ cơ khí 2',
            'slug' => 'dong-ho-co-khi-2',
        ]);

        // Act
        $nextSlug = SlugGenerator::uniqueFor(Category::class, 'Đồng hồ cơ khí');
        $sameRecordSlug = SlugGenerator::uniqueFor(Category::class, 'Đồng hồ cơ khí', 'category', $first->id);
        $fallbackSlug = SlugGenerator::uniqueFor(Category::class, '!!!', 'category');

        // Assert
        $this->assertSame('dong-ho-co-khi-3', $nextSlug);
        $this->assertSame('dong-ho-co-khi', $sameRecordSlug);
        $this->assertSame('category', $fallbackSlug);
    }
}
