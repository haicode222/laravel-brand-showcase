<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'user_id',
    'name',
    'slug',
    'reference_code',
    'price',
    'thumbnail',
    'summary',
    'description',
    'is_featured',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Category this product belongs to.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Admin user who created or owns this product record.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Gallery images for this product, sorted by display order.
     *
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('display_order')
            ->orderBy('id');
    }

    /**
     * Technical specifications for this product.
     *
     * @return HasMany<ProductSpecification, $this>
     */
    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('id');
    }

    /**
     * Filter to featured products pinned to the homepage.
     */
    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Search products by name or reference code.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        $keyword = trim((string) $term);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($keyword): void {
            $subQuery->where('name', 'like', "%{$keyword}%")
                ->orWhere('reference_code', 'like', "%{$keyword}%");
        });
    }

    /**
     * Get the public URL for the product thumbnail.
     */
    public function thumbnailUrl(): string
    {
        if (Str::startsWith($this->thumbnail, ['http://', 'https://', '/'])) {
            return $this->thumbnail;
        }

        if (Str::startsWith($this->thumbnail, 'image/')) {
            return '/'.$this->thumbnail;
        }

        return '/storage/'.ltrim($this->thumbnail, '/');
    }

    /**
     * Format price in Vietnamese Dong for display.
     */
    public function formattedPrice(): string
    {
        return number_format((float) $this->price, 0, ',', '.').' ₫';
    }

    /**
     * Order specifications by the product's category template order, followed by extra specs.
     *
     * @return list<array{spec_key: string, spec_value: string}>
     */
    public function orderedSpecifications(): array
    {
        if (! $this->relationLoaded('category') || ! $this->relationLoaded('specifications')) {
            $this->loadMissing(['category', 'specifications']);
        }

        /** @var list<string> $templates */
        $templates = $this->category?->spec_templates ?? [];
        $specs = $this->specifications;

        if ($specs->isEmpty()) {
            return collect($templates)
                ->map(fn (string $key): array => [
                    'spec_key' => $key,
                    'spec_value' => 'Đang cập nhật',
                ])
                ->values()
                ->all();
        }

        if ($templates === []) {
            return $specs->map(fn (ProductSpecification $spec): array => [
                'spec_key' => $spec->spec_key,
                'spec_value' => $spec->spec_value,
            ])->values()->all();
        }

        $specsByNormalizedKey = $specs->keyBy(
            fn (ProductSpecification $spec): string => Str::lower(trim($spec->spec_key))
        );
        $consumedKeys = [];
        $ordered = [];

        foreach ($templates as $templateKey) {
            $normalized = Str::lower(trim($templateKey));
            $matched = $specsByNormalizedKey->get($normalized);

            if ($matched !== null) {
                $ordered[] = [
                    'spec_key' => $matched->spec_key,
                    'spec_value' => $matched->spec_value,
                ];
                $consumedKeys[$normalized] = true;
            }
        }

        foreach ($specs as $spec) {
            $normalized = Str::lower(trim($spec->spec_key));

            if (! isset($consumedKeys[$normalized])) {
                $ordered[] = [
                    'spec_key' => $spec->spec_key,
                    'spec_value' => $spec->spec_value,
                ];
            }
        }

        return $ordered;
    }
}
