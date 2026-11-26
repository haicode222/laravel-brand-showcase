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
}
