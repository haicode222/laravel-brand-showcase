<?php

namespace App\Services;

use App\Exceptions\CategoryHasProductsException;
use App\Models\Category;
use App\Models\Product;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    /**
     * Retrieve a paginated list of categories with product counts for the admin table.
     *
     * @return LengthAwarePaginator<int, Category>
     */
    public function getPaginatedList(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return Category::query()
            ->withCount('products')
            ->search($search)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Retrieve all categories ordered by name for product selection and templates.
     *
     * @return Collection<int, Category>
     */
    public function getAllCategories(): Collection
    {
        return Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'is_visible', 'spec_templates']);
    }

    /**
     * Retrieve visible categories with their product counts for guest navigation and filtering.
     *
     * @return Collection<int, Category>
     */
    public function getVisibleCategories(): Collection
    {
        return Category::query()
            ->visible()
            ->withCount('products')
            ->orderBy('id')
            ->get();
    }

    /**
     * Find a single visible category by its URL slug.
     */
    public function getVisibleCategoryBySlug(string $slug): ?Category
    {
        return Category::query()
            ->visible()
            ->withCount('products')
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Resolve one representative thumbnail URL per category in a single query.
     *
     * @param  Collection<int, Category>  $categories
     * @return array<int, string>
     */
    public function getCategoryCovers(Collection $categories): array
    {
        $categoryIds = $categories->pluck('id')->all();

        if ($categoryIds === []) {
            return [];
        }

        $products = Product::query()
            ->whereIn('category_id', $categoryIds)
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get(['id', 'category_id', 'thumbnail'])
            ->unique('category_id')
            ->keyBy('category_id');

        $covers = [];

        foreach ($categories as $category) {
            $product = $products->get($category->id);
            $covers[$category->id] = $product !== null
                ? $product->thumbnailUrl()
                : '/image/seed/watch-aurora.svg';
        }

        return $covers;
    }

    /**
     * Create a new category with normalized slug and specification template keys.
     *
     * @param  array{name: string, slug?: ?string, description?: ?string, is_visible?: bool, spec_templates?: array<int, string>|string|null}  $data
     */
    public function createCategory(array $data): Category
    {
        $slugSource = trim((string) ($data['slug'] ?? '')) !== ''
            ? (string) $data['slug']
            : $data['name'];

        return Category::create([
            'name' => trim($data['name']),
            'slug' => SlugGenerator::uniqueFor(Category::class, $slugSource, 'category'),
            'description' => $this->normalizeDescription($data['description'] ?? null),
            'is_visible' => (bool) ($data['is_visible'] ?? true),
            'spec_templates' => $this->normalizeSpecTemplates($data['spec_templates'] ?? null),
        ]);
    }

    /**
     * Update an existing category's attributes and specification template keys.
     *
     * @param  array{name?: string, slug?: ?string, description?: ?string, is_visible?: bool, spec_templates?: array<int, string>|string|null}  $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        $name = array_key_exists('name', $data) ? trim((string) $data['name']) : $category->name;
        $hasCustomSlug = array_key_exists('slug', $data) && trim((string) $data['slug']) !== '';

        if ($hasCustomSlug) {
            $slugSource = (string) $data['slug'];
        } elseif (array_key_exists('name', $data)) {
            $slugSource = $name;
        } else {
            $slugSource = $category->slug;
        }

        $category->update([
            'name' => $name,
            'slug' => SlugGenerator::uniqueFor(Category::class, $slugSource, 'category', $category->id),
            'description' => array_key_exists('description', $data)
                ? $this->normalizeDescription($data['description'])
                : $category->description,
            'is_visible' => array_key_exists('is_visible', $data)
                ? (bool) $data['is_visible']
                : $category->is_visible,
            'spec_templates' => array_key_exists('spec_templates', $data)
                ? $this->normalizeSpecTemplates($data['spec_templates'])
                : ($category->spec_templates ?? []),
        ]);

        return $category->refresh();
    }

    /**
     * Flip the visibility flag of a category.
     */
    public function toggleVisibility(Category $category): Category
    {
        $category->forceFill([
            'is_visible' => ! $category->is_visible,
        ])->save();

        return $category->refresh();
    }

    /**
     * Delete a category if it has no associated products (RESTRICT guard).
     *
     * @throws CategoryHasProductsException
     */
    public function deleteCategory(Category $category): bool
    {
        $productsCount = $category->products()->count();

        if ($productsCount > 0) {
            throw new CategoryHasProductsException($category, $productsCount);
        }

        return (bool) $category->delete();
    }

    private function normalizeDescription(?string $description): ?string
    {
        $trimmed = trim((string) $description);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * Normalize specification template entries from either an array or comma/newline-delimited string.
     *
     * @param  array<int, string>|string|null  $templates
     * @return list<string>
     */
    private function normalizeSpecTemplates(array|string|null $templates): array
    {
        if ($templates === null) {
            return [];
        }

        $items = is_string($templates)
            ? preg_split('/[\r\n,]+/', $templates) ?: []
            : $templates;

        return collect($items)
            ->map(fn (mixed $item): string => trim((string) $item))
            ->filter(fn (string $item): bool => $item !== '')
            ->unique()
            ->values()
            ->all();
    }
}
