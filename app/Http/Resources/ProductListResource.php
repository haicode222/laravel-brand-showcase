<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Route;

/**
 * @mixin Product
 */
class ProductListResource extends JsonResource
{
    /**
     * Transform a product into a concise catalog/wishlist JSON payload.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'reference_code' => $this->reference_code,
            'price' => (float) $this->price,
            'price_formatted' => $this->formattedPrice(),
            'thumbnail_url' => url($this->thumbnailUrl()),
            'detail_url' => Route::has('client.products.show')
                ? route('client.products.show', $this->slug)
                : url('/products/'.$this->slug),
            'is_featured' => (bool) $this->is_featured,
            'category' => $this->whenLoaded('category', fn (): array => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
        ];
    }
}
