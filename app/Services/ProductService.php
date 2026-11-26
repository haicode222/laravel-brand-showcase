<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\SlugGenerator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProductService
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {}

    /**
     * Compute aggregate KPI statistics and recent products for the admin dashboard.
     *
     * @return array{
     *     total_products: int,
     *     products_this_week: int,
     *     total_categories: int,
     *     hidden_categories: int,
     *     featured_products: int,
     *     recent_products: Collection<int, Product>
     * }
     */
    public function getDashboardStats(): array
    {
        return [
            'total_products' => Product::query()->count(),
            'products_this_week' => Product::query()
                ->where('created_at', '>=', now()->startOfWeek())
                ->count(),
            'total_categories' => Category::query()->count(),
            'hidden_categories' => Category::query()->where('is_visible', false)->count(),
            'featured_products' => Product::query()->featured()->count(),
            'recent_products' => Product::query()
                ->with('category:id,name')
                ->latest('created_at')
                ->latest('id')
                ->take(5)
                ->get(),
        ];
    }

    /**
     * Retrieve a paginated list of products filtered by search query and category.
     *
     * @return LengthAwarePaginator<int, Product>
     */
    public function getAdminProducts(?string $search = null, ?int $categoryId = null, int $perPage = 10): LengthAwarePaginator
    {
        return Product::query()
            ->with('category:id,name')
            ->search($search)
            ->when(
                $categoryId !== null && $categoryId > 0,
                fn (Builder $query) => $query->where('category_id', $categoryId),
            )
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Create a new product with thumbnail, gallery images, and specifications inside a transaction.
     *
     * @param  array{
     *     category_id: int|string,
     *     name: string,
     *     slug?: ?string,
     *     reference_code?: ?string,
     *     price: numeric-string|int|float,
     *     summary?: ?string,
     *     description?: ?string,
     *     is_featured?: bool,
     *     specifications?: array<int, array{spec_key?: ?string, spec_value?: ?string}>
     * }  $data
     * @param  list<UploadedFile>  $galleryImages
     */
    public function createProduct(
        array $data,
        UploadedFile $thumbnail,
        array $galleryImages = [],
        ?int $userId = null,
    ): Product {
        $uploadedPaths = [];

        try {
            $thumbnailPath = $this->mediaService->uploadImage($thumbnail, 'products');
            $uploadedPaths[] = $thumbnailPath;

            foreach ($galleryImages as $file) {
                if ($file instanceof UploadedFile) {
                    $uploadedPaths[] = $this->mediaService->uploadImage($file, 'products/gallery');
                }
            }

            $galleryPaths = array_slice($uploadedPaths, 1);

            return DB::transaction(function () use ($data, $thumbnailPath, $galleryPaths, $userId): Product {
                $slugSource = trim((string) ($data['slug'] ?? '')) !== ''
                    ? (string) $data['slug']
                    : $data['name'];

                $product = Product::create([
                    'category_id' => (int) $data['category_id'],
                    'user_id' => $userId,
                    'name' => trim($data['name']),
                    'slug' => SlugGenerator::uniqueFor(Product::class, $slugSource, 'product'),
                    'reference_code' => $this->nullableTrim($data['reference_code'] ?? null),
                    'price' => $data['price'],
                    'thumbnail' => $thumbnailPath,
                    'summary' => $this->nullableTrim($data['summary'] ?? null),
                    'description' => $this->nullableTrim($data['description'] ?? null),
                    'is_featured' => (bool) ($data['is_featured'] ?? false),
                ]);

                foreach ($galleryPaths as $index => $path) {
                    $product->images()->create([
                        'image_path' => $path,
                        'display_order' => $index + 1,
                    ]);
                }

                $this->syncSpecifications($product, $data['specifications'] ?? []);

                return $product->load(['category', 'images', 'specifications']);
            });
        } catch (Throwable $exception) {
            foreach ($uploadedPaths as $path) {
                $this->mediaService->deleteImage($path);
            }

            throw $exception;
        }
    }

    /**
     * Update an existing product, optionally replacing thumbnail, reordering/removing gallery images, and syncing specs.
     *
     * @param  array{
     *     category_id: int|string,
     *     name: string,
     *     slug?: ?string,
     *     reference_code?: ?string,
     *     price: numeric-string|int|float,
     *     summary?: ?string,
     *     description?: ?string,
     *     is_featured?: bool,
     *     sync_gallery?: bool,
     *     existing_image_ids?: array<int, int|string>,
     *     deleted_image_ids?: array<int, int|string>,
     *     sync_specifications?: bool,
     *     specifications?: array<int, array{spec_key?: ?string, spec_value?: ?string}>
     * }  $data
     * @param  list<UploadedFile>  $newGalleryImages
     */
    public function updateProduct(
        Product $product,
        array $data,
        ?UploadedFile $thumbnail = null,
        array $newGalleryImages = [],
    ): Product {
        $newlyUploaded = [];
        $pathsToDeleteAfterCommit = [];

        try {
            $newThumbnailPath = null;

            if ($thumbnail !== null) {
                $newThumbnailPath = $this->mediaService->uploadImage($thumbnail, 'products');
                $newlyUploaded[] = $newThumbnailPath;
                $pathsToDeleteAfterCommit[] = $product->thumbnail;
            }

            $newGalleryPaths = [];

            foreach ($newGalleryImages as $file) {
                if ($file instanceof UploadedFile) {
                    $path = $this->mediaService->uploadImage($file, 'products/gallery');
                    $newlyUploaded[] = $path;
                    $newGalleryPaths[] = $path;
                }
            }

            $updated = DB::transaction(function () use (
                $product,
                $data,
                $newThumbnailPath,
                $newGalleryPaths,
                &$pathsToDeleteAfterCommit,
            ): Product {
                $slugSource = trim((string) ($data['slug'] ?? '')) !== ''
                    ? (string) $data['slug']
                    : $data['name'];

                $product->update([
                    'category_id' => (int) $data['category_id'],
                    'name' => trim($data['name']),
                    'slug' => SlugGenerator::uniqueFor(Product::class, $slugSource, 'product', $product->id),
                    'reference_code' => $this->nullableTrim($data['reference_code'] ?? null),
                    'price' => $data['price'],
                    'thumbnail' => $newThumbnailPath ?? $product->thumbnail,
                    'summary' => $this->nullableTrim($data['summary'] ?? null),
                    'description' => $this->nullableTrim($data['description'] ?? null),
                    'is_featured' => (bool) ($data['is_featured'] ?? false),
                ]);

                $removedGalleryPaths = $this->syncGalleryImages($product, $data, $newGalleryPaths);
                $pathsToDeleteAfterCommit = array_merge($pathsToDeleteAfterCommit, $removedGalleryPaths);

                if (array_key_exists('specifications', $data) || (bool) ($data['sync_specifications'] ?? false)) {
                    $this->syncSpecifications($product, $data['specifications'] ?? []);
                }

                return $product->refresh()->load(['category', 'images', 'specifications']);
            });

            foreach ($pathsToDeleteAfterCommit as $obsoletePath) {
                $this->mediaService->deleteImage($obsoletePath);
            }

            return $updated;
        } catch (Throwable $exception) {
            foreach ($newlyUploaded as $path) {
                $this->mediaService->deleteImage($path);
            }

            throw $exception;
        }
    }

    /**
     * Delete a product and clean up its thumbnail and gallery files.
     */
    public function deleteProduct(Product $product): void
    {
        $product->loadMissing('images');

        $pathsToDelete = array_merge(
            [$product->thumbnail],
            $product->images->pluck('image_path')->all(),
        );

        DB::transaction(function () use ($product): void {
            $product->delete();
        });

        foreach ($pathsToDelete as $path) {
            $this->mediaService->deleteImage($path);
        }
    }

    /**
     * Toggle the featured status of a product for homepage pinning.
     */
    public function toggleFeaturedStatus(Product $product): Product
    {
        $product->forceFill([
            'is_featured' => ! $product->is_featured,
        ])->save();

        return $product->refresh();
    }

    /**
     * Synchronize existing gallery deletions, display order, and newly uploaded gallery images.
     *
     * @param  array<string, mixed>  $data
     * @param  list<string>  $newGalleryPaths
     * @return list<string> Paths of deleted images to remove from disk after commit
     */
    private function syncGalleryImages(Product $product, array $data, array $newGalleryPaths): array
    {
        $deletedPaths = [];
        $existingImages = $product->images()->get()->keyBy('id');

        $explicitDeletes = collect($data['deleted_image_ids'] ?? [])
            ->map(fn (mixed $id): int => (int) $id)
            ->filter(fn (int $id): bool => $id > 0)
            ->all();

        if ((bool) ($data['sync_gallery'] ?? false)) {
            $keptOrderedIds = collect($data['existing_image_ids'] ?? [])
                ->map(fn (mixed $id): int => (int) $id)
                ->filter(fn (int $id): bool => $id > 0 && ! in_array($id, $explicitDeletes, true) && $existingImages->has($id))
                ->unique()
                ->values()
                ->all();

            foreach ($existingImages as $imageId => $image) {
                if (! in_array($imageId, $keptOrderedIds, true)) {
                    $deletedPaths[] = $image->image_path;
                    $image->delete();
                }
            }

            $order = 1;

            foreach ($keptOrderedIds as $imageId) {
                /** @var ProductImage $image */
                $image = $existingImages->get($imageId);
                $image->update(['display_order' => $order]);
                $order++;
            }

            foreach ($newGalleryPaths as $path) {
                $product->images()->create([
                    'image_path' => $path,
                    'display_order' => $order,
                ]);
                $order++;
            }

            return $deletedPaths;
        }

        // Fallback mode for partial/API-style updates without full DOM gallery sync.
        foreach ($explicitDeletes as $imageId) {
            $image = $existingImages->get($imageId);

            if ($image !== null) {
                $deletedPaths[] = $image->image_path;
                $image->delete();
                $existingImages->forget($imageId);
            }
        }

        $nextOrder = ($existingImages->max('display_order') ?? 0) + 1;

        foreach ($newGalleryPaths as $path) {
            $product->images()->create([
                'image_path' => $path,
                'display_order' => $nextOrder,
            ]);
            $nextOrder++;
        }

        return $deletedPaths;
    }

    /**
     * Replace product specifications with sanitized non-empty key/value pairs.
     *
     * @param  array<int, array{spec_key?: ?string, spec_value?: ?string}>  $specifications
     */
    private function syncSpecifications(Product $product, array $specifications): void
    {
        $product->specifications()->delete();

        $rows = collect($specifications)
            ->map(fn (array $row): array => [
                'spec_key' => trim((string) ($row['spec_key'] ?? '')),
                'spec_value' => trim((string) ($row['spec_value'] ?? '')),
            ])
            ->filter(fn (array $row): bool => $row['spec_key'] !== '' && $row['spec_value'] !== '')
            ->values()
            ->all();

        if ($rows !== []) {
            $product->specifications()->createMany($rows);
        }
    }

    private function nullableTrim(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }
}
